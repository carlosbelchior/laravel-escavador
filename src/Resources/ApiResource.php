<?php

namespace CarlosBelchior\Escavador\Resources;

use Illuminate\Http\Client\PendingRequest;

abstract class ApiResource
{
    protected PendingRequest $client;

    public function __construct(PendingRequest $client)
    {
        $this->client = $client;
    }
}
