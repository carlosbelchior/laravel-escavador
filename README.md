# Laravel Escavador

Uma biblioteca (SDK) de terceiros para integração facilitada da [API v1 do Escavador](https://api.escavador.com/v1/docs/) com o framework Laravel 11/12.

## Requisitos

- PHP 8.2 ou superior
- Laravel 11.0 ou superior

## Instalação

Você pode instalar o pacote via composer:

```bash
composer require carlosbelchior/laravel-escavador
```

Após instalar o pacote, publique o arquivo de configuração rodando o seguinte comando artisan:

```bash
php artisan vendor:publish --tag="escavador-config"
```

Isso irá criar o arquivo referenciado em `config/escavador.php`.

## Configuração

No arquivo `.env` da sua aplicação Laravel raiz, adicione o seu token de autenticação cedido pela plataforma do Escavador:

```dotenv
ESCAVADOR_API_KEY="seu_token_de_acesso_aqui"
```

*(Opcional)* Você pode configurar a URL base da API (caso use um proxy ou ambiente sandbox) através da variável `ESCAVADOR_BASE_URL`.

## Como Usar

O pacote disponibiliza uma Facade `Escavador` sob o namespace `CarlosBelchior\Escavador\Facades\Escavador`. Todos os retornos dos métodos desta biblioteca são arrays associativos em PHP gerados pela extração JSON do response.

Para as funcionalidades, importe a classe usando \`use\`:

```php
use CarlosBelchior\Escavador\Facades\Escavador;
```

### Consultando o Saldo e Créditos da API

```php
$saldo = Escavador::saldo()->consultar();
```

### Consultando Pessoas 

```php
// Obter dados de uma pessoa pelo ID interno do Escavador
$pessoa = Escavador::pessoas()->obter(123456);

// Listar processos relacionados a uma pessoa (Paginação e filtros suportados)
$processos = Escavador::pessoas()->processos(123456, ['limit' => 10, 'page' => 1]);
```

### Consultando Processos

```php
// Consulta direta pelo Número do processo em formato CNJ
$processo = Escavador::processos()->porNumero('0000000-00.0000.0.00.0000');

// Busca de processos associados a uma OAB (Requer UF)
$processosAdv = Escavador::processos()->porOab('SP', '123456');
```

### Consultando Instituições

```php
// Obter detalhes de uma instituição/empresa
$instituicao = Escavador::instituicoes()->obter(123);

// Listar processos envolvendo a instituição
$processosInstituicao = Escavador::instituicoes()->processos(123);

// Listar pessoas compondo o quadro associativo da instituição
$pessoasDaInstituicao = Escavador::instituicoes()->pessoas(123);
```

## Arquitetura

O pacote é composto por uma central formadora baseada no padrão Factory / Facade que interage de maneira nativa com o **Laravel HTTP Client**.

Todo roteamento de recursos pode ser encontrado na pasta `src/Resources`.  

## Testes

Os testes são escritos com suporte ao `orchestra/testbench` validando a chamada HTTP interceptada através de mocks (`Http::fake()`). Para testar este projeto:

```bash
vendor/bin/phpunit
```

## Licença

Licença **MIT**. Leia o arquivo LICENSE para mais detalhes.
