# Tech Services

Aplicacao Laravel 12 para gestao multi-tenant de servicos tecnologicos.

## Requisitos

- PHP 8.2 ou superior e Composer (PHP no WSL precisa das extensoes DOM, SQLite,
  cURL, Mbstring, OpenSSL e XML).
- Node.js 20 ou superior e npm para compilar os assets.
- Windows com a distribuicao Ubuntu do WSL, ou um ambiente PHP/Composer equivalente.

## Configuracao inicial (Windows + WSL)

No PowerShell, partindo da pasta do workspace (`C:\projetos\nano`), entre na
pasta do projeto antes de executar os comandos:

```powershell
Set-Location .\tech-services
wsl -d Ubuntu --cd /mnt/c/projetos/nano/tech-services --exec composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
wsl -d Ubuntu --cd /mnt/c/projetos/nano/tech-services --exec php artisan key:generate
wsl -d Ubuntu --cd /mnt/c/projetos/nano/tech-services --exec php artisan migrate --force
npm install
npm run build
```

Copie `.env.example` para `.env` antes de gerar a chave. O banco SQLite local e
os drivers de sessao, cache e fila funcionam sem servicos externos. Os comandos
`npm` devem ser executados dentro de `tech-services`, onde esta o `package.json`;
na pasta pai do workspace eles terminam com erro `ENOENT`.

## Banco de dados e integração futura

Durante a implementação dos módulos, o ambiente local deve permanecer no SQLite
(`DB_CONNECTION=sqlite`). A integração com Supabase/PostgreSQL será feita somente
depois que os processos de todos os módulos do menu estiverem concluídos e
validados. Até lá, não configure credenciais do Supabase nem execute
`scripts\migrate-supabase.ps1`.

As migrations Laravel continuam sendo a fonte do schema e são aplicadas no banco
local durante o desenvolvimento. A integração futura revisará e aplicará as
migrations no Supabase em uma etapa separada; nunca use `migrate:fresh` em um
banco com dados.

## Iniciar a aplicacao

No PowerShell, a partir de `C:\projetos\nano`:

```powershell
.\tech-services\scripts\dev.ps1
```

O script usa o PHP instalado no WSL; por isso, `php artisan serve` diretamente no
PowerShell nao funciona se o PHP nao estiver instalado no Windows. Abra
[http://127.0.0.1:8000](http://127.0.0.1:8000). O servidor pode ser encerrado com
`Ctrl+C`.

Para executar o Vite em modo de desenvolvimento (por exemplo, apos alterar CSS
ou JavaScript), abra outro terminal PowerShell e execute:

```powershell
Set-Location .\tech-services
npm run dev
```

O Vite e o servidor Laravel sao processos separados. Para uma compilacao de
producao, execute `npm run build` no mesmo diretorio do projeto.

## Validacao

```powershell
Set-Location .\tech-services
wsl -d Ubuntu --cd /mnt/c/projetos/nano/tech-services --exec php artisan test
```
