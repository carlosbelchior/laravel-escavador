<?php

namespace CarlosBelchior\Escavador\Facades;

use Illuminate\Support\Facades\Facade;

class Escavador extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'escavador';
    }
}
