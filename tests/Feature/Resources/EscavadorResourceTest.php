<?php

namespace CarlosBelchior\Escavador\Tests\Feature;

use CarlosBelchior\Escavador\Facades\Escavador;
use CarlosBelchior\Escavador\Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Request;

class EscavadorResourceTest extends TestCase
{
    public function test_pessoa_obter_makes_correct_request()
    {
        Http::fake([
            'api.escavador.com/api/v1/pessoas/123' => Http::response(['id' => 123, 'nome' => 'Teste'], 200),
        ]);

        $response = Escavador::pessoas()->obter(123);

        Http::assertSent(function (Request $request) {
            return $request->url() == 'https://api.escavador.com/api/v1/pessoas/123' &&
                   $request->method() == 'GET' &&
                   $request->hasHeader('Authorization', 'Bearer testing-key');
        });

        $this->assertEquals('Teste', $response['nome']);
    }

    public function test_processo_por_numero_makes_correct_request()
    {
        Http::fake([
            'api.escavador.com/api/v1/processos/numero/0000000-00.0000.0.00.0000' => Http::response(['numero' => 'valido'], 200),
        ]);

        $response = Escavador::processos()->porNumero('0000000-00.0000.0.00.0000');

        Http::assertSent(function (Request $request) {
            return $request->url() == 'https://api.escavador.com/api/v1/processos/numero/0000000-00.0000.0.00.0000' &&
                   $request->method() == 'GET';
        });

        $this->assertEquals('valido', $response['numero']);
    }

    public function test_saldo_consultar()
    {
        Http::fake([
            'api.escavador.com/api/v1/quantidade-creditos' => Http::response(['quantidade_creditos' => 100], 200),
        ]);

        $response = Escavador::saldo()->consultar();

        Http::assertSent(function (Request $request) {
            return $request->url() == 'https://api.escavador.com/api/v1/quantidade-creditos' &&
                   $request->method() == 'GET';
        });

        $this->assertEquals(100, $response['quantidade_creditos']);
    }

    public function test_instituicao_obter()
    {
         Http::fake([
            'api.escavador.com/api/v1/instituicoes/10' => Http::response(['id' => 10, 'nome' => 'Instituicao Teste'], 200),
        ]);

        $response = Escavador::instituicoes()->obter(10);

        Http::assertSent(function (Request $request) {
            return $request->url() == 'https://api.escavador.com/api/v1/instituicoes/10' &&
                   $request->method() == 'GET';
        });

        $this->assertEquals(10, $response['id']);
    }
}
