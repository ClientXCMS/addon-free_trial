<?php

use App\Addons\Freetrial\Models\FreetrialConfig;
use App\Models\Account\Customer;
use App\Models\Billing\Invoice;
use App\Models\Billing\InvoiceItem;
use App\Models\Provisioning\Service;
use App\Models\Store\Product;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

require_once __DIR__.'/Fixtures/LoadsFreetrial.php';

class FreetrialOrderTest extends TestCase
{
    use LoadsFreetrial;

    private Customer $customer;

    private Product $product;

    private FreetrialConfig $config;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setTime(14, 5));
        $this->customer = $this->createCustomerModel();
        $this->product = $this->createProductModel('active', 5, ['monthly' => 10, 'quarterly' => 27, 'annually' => 100, 'onetime' => 300]);
        $this->createOptionModel('text', 'key', ['monthly' => 2, 'quarterly' => 5, 'annually' => 20])->products()->save($this->product);
        $this->config = FreetrialConfig::create(['product_id' => $this->product->id]);
    }

    public function test_a_trial_with_an_option_keeps_the_period_that_was_ordered(): void
    {
        foreach (['monthly' => 1, 'quarterly' => 3, 'annually' => 12] as $billing => $months) {
            $line = $this->orderedLine($billing);

            $this->assertSame($months, $line->childrens()->sole()->data['months'], $billing);
            $this->assertSame('x', $line->childrens()->sole()->data['value']);
            $this->assertStringContainsString(now()->addDays(7)->format('d/m/y'), $line->childrens()->sole()->name);
            $this->assertSame(Invoice::STATUS_PAID, $line->invoice->status);
            $this->assertEqualsWithDelta(0, (float) $line->invoice->total, 0.001);

            $service = $this->delivered($line);
            $this->assertSame($billing, $service->billing);
            $this->assertSame(now()->addDays(7)->toDateTimeString(), $service->expires_at->toDateTimeString());
            $this->assertSame($service->expires_at->toDateTimeString(), $service->configoptions()->sole()->expires_at->toDateTimeString());
        }
        $this->assertSame([3, 3], $this->counters());
    }

    public function test_a_trial_of_a_product_paid_once_ends_with_its_trial_period(): void
    {
        $service = $this->delivered($this->orderedLine('onetime'));

        $this->assertSame(now()->addDays(7)->toDateTimeString(), $service->expires_at?->toDateTimeString());
        $this->assertSame('x', $service->configoptions()->sole()->value);
    }

    public function test_an_order_that_fails_leaves_no_invoice_and_counts_no_trial(): void
    {
        InvoiceItem::creating(function (InvoiceItem $line) {
            throw_if($line->type === 'config_option', new RuntimeException('The option is refused.'));
        });

        $this->order('quarterly')->assertServerError();

        $this->assertSame([0, 0], [Invoice::count(), InvoiceItem::count()]);
        $this->assertSame([0, 0], $this->counters());
    }

    public function test_an_order_placed_while_its_configuration_is_deleted_is_refused(): void
    {
        $asked = false;
        FreetrialConfig::retrieved(function (FreetrialConfig $config) use (&$asked) {
            if (! $asked) {
                $asked = true;
                DB::table('freetrial_config')->where('id', $config->id)->delete();
            }
        });

        $this->order('monthly')->assertSessionHas('error', __('free_trial::errors.unavailable'));

        $this->assertTrue($asked);
        $this->assertSame([0, 0], [Invoice::count(), InvoiceItem::count()]);
    }

    public function test_an_order_holds_its_configuration_until_its_lines_are_written(): void
    {
        DB::enableQueryLog();

        $this->orderedLine('monthly');

        $queries = collect(DB::getQueryLog())->pluck('query');
        $held = $queries->search(fn (string $query) => str_contains($query, 'freetrial_config') && str_ends_with($query, 'for update'));
        $this->assertNotFalse($held);
        $this->assertLessThan($queries->search(fn (string $query) => str_starts_with($query, 'insert into `invoice_items`')), $held);
    }

    public function test_an_order_is_refused_once_the_number_of_trials_in_progress_is_reached(): void
    {
        foreach ([2, 3] as $inProgress) {
            $this->config->update(['max_allowed_services' => 2, 'current_allowed_services' => $inProgress]);

            $this->actingAs($this->customer)->get(route('free_trial.config', $this->product))
                ->assertOk()->assertSee(__('free_trial::lang.errors.max_allowed_services'));
            $this->order('monthly')->assertSessionHas('error', __('free_trial::errors.max_allowed_services'));

            $this->assertSame([0, 0], [Invoice::count(), InvoiceItem::count()]);
            $this->assertSame([0, $inProgress], $this->counters());
        }
    }

    public function test_the_last_trial_available_is_ordered_once(): void
    {
        $this->config->update(['max_allowed_services' => 1]);
        $read = false;
        // Another customer takes it between the reading of the configuration and the writing of the order.
        FreetrialConfig::retrieved(function (FreetrialConfig $config) use (&$read) {
            if (! $read) {
                $read = true;
                DB::table('freetrial_config')->where('id', $config->id)->update(['current_allowed_services' => 1, 'trials' => 1]);
            }
        });

        $this->order('monthly')->assertSessionHas('error', __('free_trial::errors.max_allowed_services'));

        $this->assertTrue($read);
        $this->assertSame([0, 0], [Invoice::count(), InvoiceItem::count()]);
        $this->assertSame([1, 1], $this->counters());
    }

    public function test_a_configuration_without_a_maximum_takes_every_order(): void
    {
        $this->config->update(['max_allowed_services' => 0, 'current_allowed_services' => 5]);

        $this->orderedLine('monthly');

        $this->assertSame([1, 6], $this->counters());
    }

    private function order(string $billing)
    {
        return $this->actingAs($this->customer)->post(route('free_trial.config', $this->product), [
            'billing' => $billing,
            'currency' => 'USD',
            'options' => ['key' => 'x'],
        ] + $this->customer->only(['firstname', 'lastname', 'address', 'address2', 'city', 'zipcode', 'country', 'region', 'phone', 'email']));
    }

    private function orderedLine(string $billing): InvoiceItem
    {
        $this->config->update(['max_services' => 0]);
        $response = $this->order($billing)->assertSessionHasNoErrors();
        $line = InvoiceItem::where('type', 'free_trial')->latest('id')->firstOrFail();
        $response->assertRedirect(route('front.invoices.show', $line->invoice));

        return $line;
    }

    private function delivered(InvoiceItem $line): Service
    {
        $this->artisan('invoices:delivery')->assertSuccessful();
        $this->assertNotNull($line->fresh()->delivered_at);

        return Service::findOrFail($line->fresh()->getMetadata('services'));
    }

    private function counters(): array
    {
        $config = $this->config->fresh();

        return [$config->trials, $config->current_allowed_services];
    }
}
