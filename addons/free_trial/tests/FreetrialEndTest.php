<?php

use App\Addons\Freetrial\Models\FreetrialConfig;
use App\Events\Core\Service\ServiceUpgraded;
use App\Models\Billing\Upgrade;
use App\Models\Provisioning\Service;
use App\Services\Provisioning\ServiceService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

require_once __DIR__.'/Fixtures/LoadsFreetrial.php';

class FreetrialEndTest extends TestCase
{
    use LoadsFreetrial;

    private FreetrialConfig $config;

    private Service $service;

    private Service $second;

    private Service $third;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $product = $this->createProductModel();
        $this->config = FreetrialConfig::create(['product_id' => $product->id, 'current_allowed_services' => 3, 'trials' => 3]);
        [$this->service, $this->second, $this->third] = [$this->trial(), $this->trial(), $this->trial()];
    }

    public function test_a_trial_cancelled_for_its_end_date_then_expired_ends_once(): void
    {
        $this->service->update(['cancelled_at' => $this->service->expires_at, 'cancelled_reason' => 'No longer needed']);
        Service::whereKey([$this->second->id, $this->third->id])->update(['expires_at' => now()->addYear()]);

        $statuses = [];
        foreach ([7, 7, 8, 15] as $days) {
            $this->travelTo($this->service->created_at->addDays($days)->addHour());
            $this->artisan('services:expire')->assertSuccessful();
            $statuses[] = $this->service->fresh()->status;
        }

        $this->assertTrue((bool) $this->service->fresh()->is_cancelled);
        $this->assertSame(Service::STATUS_EXPIRED, end($statuses));
        $this->assertInProgress(2);
        $this->assertSame('false', $this->service->fresh()->getMetadata('free_trial_paid'));
    }

    public static function ends(): array
    {
        $expired = fn (Service $service) => $service->expire(true);
        $cancelled = fn (Service $service) => $service->markAsCancelled();
        $renewed = fn (Service $service) => $service->renew();
        $reopened = fn (Service $service) => $service->update(['status' => Service::STATUS_ACTIVE]);
        $upgraded = fn (Service $service) => event(new ServiceUpgraded((new Upgrade)->setRelations([
            'service' => $service, 'oldProduct' => $service->product, 'newProduct' => $service->product,
        ])));

        return [
            'expired' => [[$expired], null],
            'cancelled' => [[$cancelled], 'false'],
            'renewed' => [[$renewed], 'true'],
            'upgraded' => [[$upgraded], 'true'],
            'expired twice' => [[$expired, $expired], null],
            'expired then reopened' => [[$expired, $reopened], null],
            'expired then renewed' => [[$expired, $renewed], 'true'],
            'renewed then expired' => [[$renewed, $expired], 'true'],
        ];
    }

    #[DataProvider('ends')]
    public function test_a_trial_leaves_the_trials_in_progress_once(array $ends, ?string $paid): void
    {
        foreach ($ends as $end) {
            $end($this->service->fresh());
        }

        $this->assertInProgress(2);
        $this->assertSame(2, $this->config->fresh()->countInProgress());
        $this->assertSame($paid, $this->service->fresh()->getMetadata('free_trial_paid'));
        $this->assertSame($paid !== 'true', $this->service->fresh()->trial_ends_at !== null);
    }

    public function test_a_trial_already_recorded_as_not_kept_does_not_end_again(): void
    {
        $this->service->attachMetadata('free_trial_paid', 'false');
        $this->config->update(['current_allowed_services' => 2]);

        $this->service->fresh()->expire(true);

        $this->assertInProgress(2);
    }

    public function test_a_service_that_is_not_a_trial_leaves_the_trials_in_progress_as_they_are(): void
    {
        $this->service->update(['trial_ends_at' => null]);

        $this->service->fresh()->expire(true);

        $this->assertInProgress(3);
    }

    public static function recordedNumbers(): array
    {
        return [
            'right number' => [2, 2],
            'no trial in progress' => [0, 0],
            'number above the trials in progress' => [2, 9],
            'number below zero' => [0, -4],
        ];
    }

    #[DataProvider('recordedNumbers')]
    public function test_deleting_a_trial_that_ended_long_ago_records_the_trials_in_progress(int $inProgress, int $recorded): void
    {
        // Expired before the trials were marked as ended.
        $this->service->update(['status' => Service::STATUS_EXPIRED, 'trial_ends_at' => now()->subYear(), 'expires_at' => now()->subYear()]);
        if ($inProgress === 0) {
            Service::whereKey([$this->second->id, $this->third->id])->update(['status' => Service::STATUS_EXPIRED]);
        }
        $this->config->update(['current_allowed_services' => $recorded]);

        $result = ServiceService::terminateAndDelete($this->service->fresh());

        $this->assertTrue($result->success, $result->message);
        $this->assertNull(Service::find($this->service->id));
        $this->assertInProgress($inProgress);
    }

    public function test_the_trials_in_progress_are_counted_once_the_end_is_recorded(): void
    {
        DB::transaction(function () {
            $this->service->fresh()->expire(true);
            $this->assertInProgress(3);
        });

        $this->assertInProgress(2);
    }

    private function trial(): Service
    {
        $service = $this->createServiceModel($this->createCustomerModel()->id);
        $service->update(['product_id' => $this->config->product_id, 'trial_ends_at' => now()->addWeek(), 'expires_at' => now()->addWeek()]);
        $service->attachMetadata('free_trial_config', $this->config->id);

        return $service;
    }

    private function assertInProgress(int $expected): void
    {
        $this->assertSame([3, $expected], [$this->config->fresh()->trials, $this->config->fresh()->current_allowed_services]);
    }
}
