<?php

namespace CarlosBelchior\Escavador\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use CarlosBelchior\Escavador\EscavadorServiceProvider;

class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            EscavadorServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app): void
    {
        config()->set('escavador.api_key', 'testing-key');
    }
}
