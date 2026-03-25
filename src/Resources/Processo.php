<?php

namespace CarlosBelchior\Escavador\Resources;

class Processo extends ApiResource
{
    /**
     * Buscar processos dos Diários Oficiais por número.
     *
     * @param string $numero
     * @param array $queryParams
     * @return array
     */
    public function porNumero(string $numero, array $queryParams = []): array
    {
        return $this->client->get("/processos/numero/{$numero}", $queryParams)->json() ?? [];
    }

    /**
     * Buscar processos dos Diários Oficiais por OAB.
     *
     * @param string $estado
     * @param string $oab
     * @param array $queryParams Parâmetros opcionais (limit, page)
     * @return array
     */
    public function porOab(string $estado, string $oab, array $queryParams = []): array
    {
        return $this->client->get("/processos/oab/{$estado}/{$oab}", $queryParams)->json() ?? [];
    }
}
