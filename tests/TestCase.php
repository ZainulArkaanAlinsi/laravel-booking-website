<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        // A developer's .env may hold a real provider key. Tests only ever use fake ones.
        if (config('services.liteapi.key') !== 'sandbox_test') {
            config(['services.liteapi.key' => null]);
        }
    }
}
