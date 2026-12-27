<?php

namespace App\Addons\Freetrial;

use App\Addons\Freetrial\Commands\RecountTrialsCommand;
use App\Events\Core\Service\ServiceCancelled;
use App\Events\Core\Service\ServiceExpired;
use App\Events\Core\Service\ServiceRenewed;
use App\Events\Core\Service\ServiceUpgraded;
use App\Extensions\BaseAddonServiceProvider;
use App\Models\Billing\InvoiceItem;
use Illuminate\Support\Facades\Event;

class FreetrialServiceProvider extends BaseAddonServiceProvider
{
    protected string $uuid = 'free_trial';

    protected function adminPermission(): string
    {
        return 'admin.manage_free_trial';
    }

    public function boot()
    {
        $this->loadTranslations();
        $this->loadViews();
        $this->loadMigrations();
        $this->commands([RecountTrialsCommand::class]);

        \Route::middleware('web')
            ->name($this->uuid.'.')
            ->group(function () {
                require addon_path($this->uuid, 'routes/web.php');
            });
        \Route::middleware(['web', 'admin'])
            ->prefix(admin_prefix())
            ->name('admin.')
            ->group(function () {
                require addon_path($this->uuid, 'routes/admin.php');
            });
        $settings = $this->app->make('settings');
        $settings->addCardItem('extensions', $this->uuid, $this->uuid.'::lang.admin.config.title', 'free_trial::lang.admin.config.subheading', 'bi bi-universal-access', action([\App\Addons\Freetrial\Controllers\Admin\FreetrialController::class, 'index']), 'admin.manage_free_trial');
        InvoiceItem::updated(fn (InvoiceItem $line) => FreetrialService::followLine($line));
        Event::listen(ServiceExpired::class, fn (ServiceExpired $event) => FreetrialService::endTrial($event->service));
        Event::listen(ServiceCancelled::class, fn (ServiceCancelled $event) => FreetrialService::endTrial($event->service, false));
        Event::listen(ServiceRenewed::class, fn (ServiceRenewed $event) => FreetrialService::endTrial($event->service, true));
        Event::listen(ServiceUpgraded::class, fn (ServiceUpgraded $event) => FreetrialService::endTrial($event->service, true));
    }
}
