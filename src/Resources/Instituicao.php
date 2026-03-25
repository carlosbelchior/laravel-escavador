<?php

namespace CarlosBelchior\Escavador\Resources;

class Instituicao extends ApiResource
{
    /**
     * Obter detalhes de uma Instituição.
     *
     * @param int $id
     * @return array
     */
    public function obter(int $id): array
    {
        return $this->client->get("/instituicoes/{$id}")->json() ?? [];
    }

    /**
     * Retorna a lista de processos de uma Instituição.
     *
     * @param int $id
     * @param array $queryParams Parâmetros opcionais (limit, page)
     * @return array
     */
    public function processos(int $id, array $queryParams = []): array
    {
        return $this->client->get("/instituicoes/{$id}/processos", $queryParams)->json() ?? [];
    }

    /**
     * Retorna a lista de pessoas associadas a uma Instituição.
     *
     * @param int $id
     * @param array $queryParams Parâmetros opcionais (limit, page)
     * @return array
     */
    public function pessoas(int $id, array $queryParams = []): array
    {
        return $this->client->get("/instituicoes/{$id}/pessoas", $queryParams)->json() ?? [];
    }
}
