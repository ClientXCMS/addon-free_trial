<?php

use App\Models\Admin\Setting;
use App\Models\Billing\Gateway;
use App\Services\Core\PaymentTypeService;
use Tests\Fixtures\Gateway\CurrencyBoundGatewayType;
use Tests\TestCase;

require_once __DIR__.'/Fixtures/LoadsFreetrial.php';

class FreetrialServiceCardTest extends TestCase
{
    use LoadsFreetrial;

    public function test_a_trial_service_is_paid_with_a_gateway_that_takes_its_currency(): void
    {
        CurrencyBoundGatewayType::$payments = [];
        app(PaymentTypeService::class)->add(CurrencyBoundGatewayType::UUID, CurrencyBoundGatewayType::class);
        foreach (['balance', CurrencyBoundGatewayType::UUID] as $uuid) {
            Gateway::forceCreate(['uuid' => $uuid, 'name' => $uuid, 'status' => 'active', 'minimal_amount' => 0]);
        }
        $customer = $this->createCustomerModel();
        $service = $this->createServiceModel($customer->id, prices: ['monthly' => 10, 'quarterly' => 30]);
        $this->createPriceModel($service->id, 'EUR', ['monthly' => 9, 'quarterly' => 27], 'service');
        $service->update(['trial_ends_at' => now()->addWeek()]);
        $service->attachMetadata('free_trial_type', 'free');
        $this->assertSame('USD', $service->currency);

        // The balance is held in the store currency.
        foreach (['USD' => ['balance', CurrencyBoundGatewayType::UUID], 'EUR' => [CurrencyBoundGatewayType::UUID]] as $storeCurrency => $expected) {
            Setting::updateSettings(['store_currency' => $storeCurrency]);
            $page = $this->actingAs($customer)->get(route('front.services.show', ['service' => $service->uuid]))->assertOk()->getContent();
            preg_match_all('/<input type="radio"[^>]*name="gateway" value="([^"]+)"/', $page, $offered);
            $this->assertSame($expected, $offered[1], "store in {$storeCurrency}");
        }

        $this->actingAs($customer)->post(route('front.services.billing', ['service' => $service->uuid]), ['billing' => 'monthly', 'gateway' => $offered[1][0], 'pay' => ''])
            ->assertSessionHasNoErrors()->assertRedirect('/paid');
        $this->assertSame(['USD'], CurrencyBoundGatewayType::$payments);
    }
}
