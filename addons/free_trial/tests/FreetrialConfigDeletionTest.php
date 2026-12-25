<?php

use App\Addons\Freetrial\Models\FreetrialConfig;
use App\Models\Account\Customer;
use App\Models\Billing\Invoice;
use App\Models\Billing\InvoiceItem;
use App\Models\Provisioning\Service;
use App\Models\Store\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

require_once __DIR__.'/Fixtures/LoadsFreetrial.php';

class FreetrialConfigDeletionTest extends TestCase
{
    use LoadsFreetrial;

    private const EARLIER = '2026-01-10 08:00:00';

    private const DELETED_AT = '2026-06-01 10:00:00';

    private FreetrialConfig $deleted;

    private FreetrialConfig $kept;

    private Invoice $paid;

    protected function setUp(): void
    {
        parent::setUp();
        Customer::factory()->create();
        $this->deleted = FreetrialConfig::create(['product_id' => Product::factory()->create()->id]);
        $this->kept = FreetrialConfig::create(['product_id' => Product::factory()->create()->id]);
        $this->paid = Invoice::factory()->create(['status' => Invoice::STATUS_PAID]);
    }

    public function test_deleting_a_configuration_cancels_its_trial_lines_awaiting_delivery(): void
    {
        $paid = $this->line($this->paid, 'free_trial', $this->deleted->id);
        $unpaid = $this->line(Invoice::factory()->create(['status' => Invoice::STATUS_PENDING]), 'free_trial', $this->deleted->id);

        $response = $this->deleteConfiguration();

        $response->assertRedirect(route('admin.free_trial.index'));
        $this->assertNull(FreetrialConfig::find($this->deleted->id));
        foreach ([$paid, $unpaid] as $line) {
            $this->assertSame([null, self::DELETED_AT, null], $this->dates($line));
        }
        $this->assertNotContains($paid->id, InvoiceItem::findItemsMustDeliver()->pluck('id')->all());
    }

    public function test_trial_lines_already_delivered_cancelled_or_refunded_keep_their_dates(): void
    {
        $lines = [
            'delivered' => $this->line($this->paid, 'free_trial', $this->deleted->id, ['delivered_at' => self::EARLIER]),
            'cancelled' => $this->line($this->paid, 'free_trial', $this->deleted->id, ['cancelled_at' => self::EARLIER]),
            'refunded' => $this->line($this->paid, 'free_trial', $this->deleted->id, ['refunded_at' => self::EARLIER]),
        ];
        $before = $this->snapshot($lines);

        $this->deleteConfiguration();

        $this->assertSame($before, $this->snapshot($lines));
    }

    public function test_lines_of_other_products_and_other_configurations_are_left_untouched(): void
    {
        $unpaid = Invoice::factory()->create(['status' => Invoice::STATUS_PENDING]);
        $lines = [
            'trial of another configuration' => $this->line($this->paid, 'free_trial', $this->kept->id),
            'paid service awaiting delivery' => $this->line($this->paid, 'service', $this->deleted->product_id),
            'service sharing the identifier of the configuration' => $this->line($this->paid, 'service', $this->deleted->id),
            'delivered service' => $this->line($this->paid, 'service', $this->kept->product_id, ['delivered_at' => self::EARLIER]),
            'service on an unpaid invoice' => $this->line($unpaid, 'service', $this->kept->product_id),
            'renewal on an unpaid invoice' => $this->line($unpaid, 'renewal', $this->deleted->id),
        ];
        $before = $this->snapshot($lines);
        $awaitingDelivery = InvoiceItem::findItemsMustDeliver()->pluck('id')->all();

        $this->deleteConfiguration();

        $this->assertSame($before, $this->snapshot($lines));
        $this->assertCount(3, $awaitingDelivery);
        $this->assertSame($awaitingDelivery, InvoiceItem::findItemsMustDeliver()->pluck('id')->all());
        $this->assertNotNull(FreetrialConfig::find($this->kept->id));
    }

    public function test_the_configuration_is_held_before_its_lines_are_cancelled(): void
    {
        $this->line($this->paid, 'free_trial', $this->deleted->id);
        DB::enableQueryLog();

        $this->deleteConfiguration();

        $steps = collect(DB::getQueryLog())->pluck('query')->map(fn (string $query) => match (true) {
            str_contains($query, 'freetrial_config') && str_ends_with($query, 'for update') => 'held',
            str_starts_with($query, 'update `invoice_items`') => 'cancelled',
            str_starts_with($query, 'delete from `freetrial_config`') => 'deleted',
            default => null,
        })->filter()->values()->all();
        $this->assertSame(['held', 'cancelled', 'deleted'], $steps);
    }

    public function test_a_deletion_that_fails_cancels_no_line(): void
    {
        $line = $this->line($this->paid, 'free_trial', $this->deleted->id);
        FreetrialConfig::deleting(fn () => throw new RuntimeException('The deletion is refused.'));

        $this->deleteConfiguration()->assertServerError();

        $this->assertSame([null, null, null], $this->dates($line));
    }

    public function test_a_trial_line_without_configuration_is_refused_and_keeps_its_invoice_readable(): void
    {
        $line = $this->line($this->paid, 'free_trial', $this->deleted->id);
        $draft = $this->line(Invoice::factory()->create(['status' => Invoice::STATUS_DRAFT]), 'free_trial', $this->deleted->id);
        FreetrialConfig::whereKey($this->deleted->id)->delete();

        $this->performAdminAction('GET', route('admin.invoices.show', $draft->invoice))->assertOk();
        $this->assertThrows(
            fn () => $line->fresh()->tryDeliver(),
            Exception::class,
            __('free_trial::errors.missing_configuration'),
        );

        $this->assertSame([null, null, null], $this->dates($line));
        $this->assertSame(0, Service::count());
    }

    private function deleteConfiguration()
    {
        $this->travelTo(Carbon::parse(self::DELETED_AT));

        return $this->performAdminAction('DELETE', route('admin.free_trial.destroy', $this->deleted));
    }

    private function line(Invoice $invoice, string $type, int $relatedId, array $dates = []): InvoiceItem
    {
        $this->travelTo(Carbon::parse(self::EARLIER));

        return $invoice->items()->create($dates + [
            'name' => 'Line',
            'description' => 'Line',
            'quantity' => 1,
            'unit_price_ht' => 0,
            'unit_price_ttc' => 0,
            'unit_setup_ht' => 0,
            'unit_setup_ttc' => 0,
            'type' => $type,
            'related_id' => $relatedId,
            'data' => [],
        ]);
    }

    private function snapshot(array $lines): array
    {
        return array_map(fn (InvoiceItem $line) => [...$this->dates($line), (string) $line->fresh()->updated_at], $lines);
    }

    private function dates(InvoiceItem $line): array
    {
        $line = $line->fresh();

        return array_map(fn ($date) => $date?->format('Y-m-d H:i:s'), [$line->delivered_at, $line->cancelled_at, $line->refunded_at]);
    }
}
