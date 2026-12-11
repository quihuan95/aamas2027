<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        foreach (['mail', 'registration'] as $channel) {
            config(["logging.channels.$channel" => config('logging.channels.null')]);
        }
    }
}
