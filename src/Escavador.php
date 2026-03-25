<?php

namespace CarlosBelchior\Escavador;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\PendingRequest;
use CarlosBelchior\Escavador\Resources\Pessoa;
use CarlosBelchior\Escavador\Resources\Processo;
use CarlosBelchior\Escavador\Resources\Saldo;
use CarlosBelchior\Escavador\Resources\Instituicao;

class Escavador
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    /**
     * Configures the base HTTP client for Escavador API.
     */
    protected function client(): PendingRequest
    {
        return Http::withToken($this->config['api_key'] ?? '')
                   ->baseUrl($this->config['base_url'] ?? 'https://api.escavador.com/api/v1')
                   ->acceptJson()
                   ->asJson();
    }

    /**
     * Accessor for Pessoa resources.
     */
    public function pessoas(): Pessoa
    {
        return new Pessoa($this->client());
    }

    /**
     * Accessor for Processo resources.
     */
    public function processos(): Processo
    {
        return new Processo($this->client());
    }

    /**
     * Accessor for Saldo resources.
     */
    public function saldo(): Saldo
    {
        return new Saldo($this->client());
    }

    /**
     * Accessor for Instituicao resources.
     */
    public function instituicoes(): Instituicao
    {
        return new Instituicao($this->client());
    }
}
