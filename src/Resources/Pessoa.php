<?php

namespace CarlosBelchior\Escavador\Resources;

class Pessoa extends ApiResource
{
    /**
     * Obter detalhes de uma pessoa física no Escavador.
     *
     * @param int $id
     * @return array
     */
    public function obter(int $id): array
    {
        return $this->client->get("/pessoas/{$id}")->json() ?? [];
    }

    /**
     * Retorna a lista de processos de uma pessoa física.
     *
     * @param int $id
     * @param array $queryParams Parâmetros opcionais como 'limit', 'page'
     * @return array
     */
    public function processos(int $id, array $queryParams = []): array
    {
        return $this->client->get("/pessoas/{$id}/processos", $queryParams)->json() ?? [];
    }
}
