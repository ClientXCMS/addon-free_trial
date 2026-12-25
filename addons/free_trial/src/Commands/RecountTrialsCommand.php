<?php

namespace App\Addons\Freetrial\Commands;

use App\Addons\Freetrial\Models\FreetrialConfig;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecountTrialsCommand extends Command
{
    protected $signature = 'free_trial:recount {--apply : Record the numbers counted, only shown otherwise}';

    protected $description = 'Compare the number of trials in progress of each configuration with its orders and services.';

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $rows = [];
        foreach (FreetrialConfig::orderBy('id')->pluck('id') as $id) {
            $rows[] = DB::transaction(fn () => $this->recount($id, $apply));
        }
        $rows = array_filter($rows);
        $this->table(['Configuration', 'Product', 'Recorded', 'Counted'], $rows);

        $wrong = count(array_filter($rows, fn (array $row) => $row[2] !== $row[3]));
        $this->info(match (true) {
            $wrong === 0 => 'Every number is right.',
            $apply => $wrong.' number(s) corrected.',
            default => $wrong.' number(s) to correct. Nothing was changed: run the command again with --apply.',
        });

        return self::SUCCESS;
    }

    private function recount(int $id, bool $apply): ?array
    {
        // Held so that no order is written between the count and its recording.
        $config = FreetrialConfig::whereKey($id)->lockForUpdate()->first();
        if (! $config) {
            return null;
        }
        $recorded = (int) $config->current_allowed_services;
        $counted = $config->countInProgress();
        if ($apply && $recorded !== $counted) {
            $config->update(['current_allowed_services' => $counted]);
        }

        return [$config->id, $config->product_id, $recorded, $counted];
    }
}
