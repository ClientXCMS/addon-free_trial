<?php

use App\Addons\Freetrial\FreetrialServiceProvider;
use App\Extensions\ExtensionManager;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Schema;

trait LoadsFreetrial
{
    use RefreshDatabase;

    // Loaded before the database is refreshed, so that the table of the addon is migrated with the others.
    public function createApplication(): Application
    {
        $app = parent::createApplication();
        ExtensionManager::writeExtensionJson([
            'addons' => [[
                'uuid' => 'free_trial',
                'version' => '1.4',
                'type' => 'addon',
                'installed' => true,
                'enabled' => true,
                'api' => ['providers' => [['provider' => FreetrialServiceProvider::class]]],
            ]],
        ]);
        $app['extension']->autoload($app);
        // Routes registered once the application has booted are not indexed by name.
        $app['router']->getRoutes()->refreshNameLookups();

        return $app;
    }

    // An earlier class of the same run may have refreshed the database without the table of the addon: migrate again.
    protected function beforeRefreshingDatabase(): void
    {
        RefreshDatabaseState::$migrated = RefreshDatabaseState::$migrated && Schema::hasTable('freetrial_config');
    }

    protected function setUpLoadsFreetrial(): void
    {
        $this->assertArrayHasKey(FreetrialServiceProvider::class, app()->getLoadedProviders());
        $this->assertTrue(Schema::hasTable('freetrial_config'));
    }
}
