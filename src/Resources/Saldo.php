<?php

namespace CarlosBelchior\Escavador\Resources;

class Saldo extends ApiResource
{
    /**
     * Retorna a quantidade de créditos (saldo) atual da conta.
     *
     * @return array
     */
    public function consultar(): array
    {
        return $this->client->get("/quantidade-creditos")->json() ?? [];
    }
}
