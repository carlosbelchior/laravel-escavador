<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Escavador API Key
    |--------------------------------------------------------------------------
    |
    | Define here the base API key used to authenticate with Escavador API.
    | You can get it from the Escavador platform dashboard.
    |
    */
    'api_key' => env('ESCAVADOR_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | Escavador Base URL
    |--------------------------------------------------------------------------
    |
    | This is the base URL for the Escavador API. The default is set to the
    | production v1 endpoint.
    |
    */
    'base_url' => env('ESCAVADOR_BASE_URL', 'https://api.escavador.com/api/v1'),

];
