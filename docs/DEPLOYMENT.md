# Implantação

## Requisitos
- PHP 8.2 ou superior com extensões DOM, SQLite, cURL, Mbstring, OpenSSL e XML
- Composer 2
- Node.js 20 ou superior e npm para compilar os assets
- Banco de dados relacional suportado
- Servidor web ou container
- Ambiente de filas e jobs quando necessário

## Ambiente local (Windows com WSL Ubuntu)

Na pasta `tech-services`, execute no PowerShell:

```powershell
wsl -d Ubuntu --cd /mnt/c/projetos/nano/tech-services --exec composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
wsl -d Ubuntu --cd /mnt/c/projetos/nano/tech-services --exec php artisan key:generate
wsl -d Ubuntu --cd /mnt/c/projetos/nano/tech-services --exec php artisan migrate --force
npm install
npm run build
.\scripts\dev.ps1
```

A aplicacao fica disponivel em `http://127.0.0.1:8000`. Copie `.env.example`
para `.env` antes de gerar a chave; nao versionar `.env` nem essa chave.

## Ambientes
- Development
- Staging
- Production

## Pipeline sugerido
- CI para execução de testes
- Build de assets
- Migrations automáticas em ambiente controlado
- Deploy com estratégia gradual ou blue-green

## Observações
- Variáveis de ambiente por ambiente
- Backups automáticos do banco
- Monitoramento e logs centralizados
- Health checks para serviços críticos
