<?php

namespace Tests;

use Orchestra\Testbench\Concerns\WithWorkbench;

class TestCase extends \Orchestra\Testbench\TestCase
{
    use WithWorkbench;

    protected function defineEnvironment($app)
    {
        if (! defined('ARTISAN_BINARY')) {
            define('ARTISAN_BINARY', __DIR__.'/../vendor/bin/testbench');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();

        config(['cloud-scheduler.service_account' => 'scheduler@project.iam.gserviceaccount.com']);

        $this->resetLog();

        cache()->clear();
    }

    public function assertLogged(string $message): void
    {
        $log = file_get_contents(storage_path('log.txt'));
        $this->assertStringContainsString($message, $log);
    }

    public function assertLoggedLines(int $lines): void
    {
        $log = file_get_contents(storage_path('log.txt'));
        $this->assertCount($lines, array_filter(explode("\n", $log)));
    }

    public function resetLog(): void
    {
        file_put_contents(storage_path('log.txt'), '');
    }
}
