<?php

use Illuminate\Foundation\Application;
use Tests\TestCase;

require_once __DIR__.'/Fixtures/LoadsFreetrial.php';

class FreetrialAdminPrefixTest extends TestCase
{
    use LoadsFreetrial {
        createApplication as createApplicationWithFreetrial;
    }

    private array $previous = [];

    public function createApplication(): Application
    {
        $this->previous = [$_SERVER['ADMIN_PREFIX'] ?? null, $_ENV['ADMIN_PREFIX'] ?? null];
        $_SERVER['ADMIN_PREFIX'] = $_ENV['ADMIN_PREFIX'] = 'staff';

        return $this->createApplicationWithFreetrial();
    }

    protected function tearDown(): void
    {
        [$_SERVER['ADMIN_PREFIX'], $_ENV['ADMIN_PREFIX']] = $this->previous;
        if ($this->previous[0] === null) {
            unset($_SERVER['ADMIN_PREFIX']);
        }
        if ($this->previous[1] === null) {
            unset($_ENV['ADMIN_PREFIX']);
        }
        parent::tearDown();
    }

    public function test_the_pages_of_the_staff_follow_the_prefix_of_the_administration(): void
    {
        $this->assertSame('/staff/free_trial', route('admin.free_trial.index', absolute: false));

        $this->performAdminAction('GET', '/staff/free_trial', [], ['admin.manage_free_trial'])->assertOk();
    }
}
