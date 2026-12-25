<?php

namespace App\Addons\Freetrial;

use App\Addons\Freetrial\Models\FreetrialConfig;
use App\DTO\Store\ConfigOptionDTO;
use App\Models\Billing\Invoice;
use App\Models\Store\Product;
use Illuminate\Support\Facades\DB;

class FreetrialService
{
    public static function createInvoice(string $billing, Product $product, FreetrialConfig $config, array $data, array $options): ?Invoice
    {
        $invoice = DB::transaction(fn () => self::pendingInvoice($billing, $product, $config, $data, $options));
        $invoice?->complete();

        return $invoice;
    }

    private static function pendingInvoice(string $billing, Product $product, FreetrialConfig $config, array $data, array $options): ?Invoice
    {
        // Held until the lines are written: the next order counts this one, and a deletion cancels its lines too.
        $config = FreetrialConfig::whereKey($config->id)->lockForUpdate()->first();
        if (! $config || $config->isFull() || $config->isUsedUpBy(auth('web')->user())) {
            return null;
        }
        $days = setting('remove_pending_invoice', 0) != 0 ? setting('remove_pending_invoice') : 7;
        $invoice = Invoice::create([
            'customer_id' => auth('web')->id(),
            'due_date' => now()->addDays($days),
            'total' => 0,
            'subtotal' => 0,
            'tax' => 0,
            'setupfees' => 0,
            'currency' => currency(),
            'status' => 'pending',
            'notes' => 'Free trial',
            'paymethod' => 'none',
            'invoice_number' => Invoice::generateInvoiceNumber(),
        ]);
        $invoiceItem = $invoice->items()->create([
            'invoice_id' => $invoice->id,
            'quantity' => 1,
            'name' => __('free_trial::lang.invoice.name'),
            'description' => __('free_trial::lang.invoice.description', ['product' => $product->name, 'start' => $config->startDate()->format('d/m/y'), 'end' => $config->endDate()->format('d/m/y')]),
            'unit_price_ht' => 0,
            'unit_price_ttc' => 0,
            'unit_setup_ht' => 0,
            'unit_setup_ttc' => 0,
            'tax' => 0,
            'related_id' => $config->id,
            'type' => 'free_trial',
            // A service paid once never expires: its trial keeps the default period, to end on time.
            'data' => $billing === 'onetime' ? $data : ['billing' => $billing] + $data,
        ]);
        $optionDtos = [];
        $currency = currency();
        $configoptions = $product->configoptions;
        foreach ($options as $key => $value) {
            $option = $configoptions->where('key', $key)->first();
            if ($option) {
                $optionDtos[] = new ConfigOptionDTO($option, $value, $config->endDate());
            }
        }
        foreach ($optionDtos as $option) {
            $invoiceItem->invoice->items()->create([
                'invoice_id' => $invoice->id,
                'name' => $option->getBillingName($currency, $billing, $config->endDate()->toDate()),
                'description' => $option->getBillingDescription(),
                'quantity' => $option->quantity(),
                'unit_price_ht' => 0,
                'unit_price_ttc' => 0,
                'unit_setup_ht' => 0,
                'unit_setup_ttc' => 0,
                'total' => 0,
                'tax' => 0,
                'type' => 'config_option',
                'related_id' => $option->option->id,
                'data' => $option->data($currency, $billing, $config->endDate()),
                'parent_id' => $invoiceItem->id,
            ]);
        }
        $config->increment('current_allowed_services');
        $config->increment('trials');

        return $invoice;
    }
}
