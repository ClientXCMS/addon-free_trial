<?php

namespace App\Addons\Freetrial;

use App\Addons\Freetrial\Models\FreetrialConfig;
use App\DTO\Store\ConfigOptionDTO;
use App\Models\Billing\Invoice;
use App\Models\Billing\InvoiceItem;
use App\Models\Provisioning\Service;
use App\Models\Store\Product;
use Illuminate\Support\Facades\DB;

class FreetrialService
{
    /** Metadata of a service whose trial has left the trials in progress. */
    public const ENDED_KEYS = ['free_trial_ended', 'free_trial_paid'];

    public static function createInvoice(string $billing, Product $product, FreetrialConfig $config, array $data, array $options): ?Invoice
    {
        $invoice = DB::transaction(fn () => self::pendingInvoice($billing, $product, $config, $data, $options));
        $invoice?->complete();

        return $invoice;
    }

    /** @param  bool|null  $paid  whether the customer kept the service, null while nothing says so */
    public static function endTrial(Service $service, ?bool $paid = null): void
    {
        if ($service->trial_ends_at == null) {
            return;
        }
        $configId = $service->getMetadata('free_trial_config');
        DB::transaction(function () use ($service, $paid, $configId) {
            $config = FreetrialConfig::whereKey($configId)->lockForUpdate()->first();
            if ($paid) {
                $service->update(['trial_ends_at' => null]);
            }
            if (! $config) {
                return;
            }
            $service->attachMetadata('free_trial_ended', 'true');
            if ($paid !== null) {
                $service->attachMetadata('free_trial_paid', $paid ? 'true' : 'false');
            }
        });
        self::recordInProgress($configId);
    }

    /** A line cancelled or refunded before its delivery leaves the trials in progress, and comes back with a new payment. */
    public static function followLine(InvoiceItem $line): void
    {
        if ($line->type === 'free_trial' && $line->wasChanged(['cancelled_at', 'refunded_at'])) {
            self::recordInProgress($line->related_id);
        }
    }

    /** Counted and never added to: an event received twice, or a number recorded wrong, gives the right one. */
    public static function recordInProgress(int|string|null $configId): void
    {
        // Once everything is committed: a count made in an older transaction would miss the trials ended meanwhile.
        DB::afterCommit(fn () => DB::transaction(function () use ($configId) {
            $config = FreetrialConfig::whereKey($configId)->lockForUpdate()->first();
            $config?->update(['current_allowed_services' => $config->countInProgress()]);
        }));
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
        $config->update(['current_allowed_services' => $config->countInProgress(), 'trials' => $config->trials + 1]);

        return $invoice;
    }
}
