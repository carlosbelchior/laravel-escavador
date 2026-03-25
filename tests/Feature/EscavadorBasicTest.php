<?php

namespace CarlosBelchior\Escavador\Tests\Feature;

use CarlosBelchior\Escavador\Facades\Escavador;
use CarlosBelchior\Escavador\Tests\TestCase;
use Illuminate\Support\Facades\Http;

class EscavadorBasicTest extends TestCase
{
    public function test_facade_can_be_resolved()
    {
        $this->assertNotNull(app('escavador'));
    }
}
