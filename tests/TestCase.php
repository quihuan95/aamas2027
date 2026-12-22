<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['aamas.payments_enabled' => true]);
        \Illuminate\Support\Facades\Http::fake([\App\Support\VietcombankRate::URL => \Illuminate\Support\Facades\Http::response('<ExrateList><Exrate CurrencyCode="USD" Sell="25,000.00"/></ExrateList>')]);
        foreach (['mail', 'registration'] as $channel) {
            config(["logging.channels.$channel" => config('logging.channels.null')]);
        }
    }
}
