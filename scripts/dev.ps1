$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $PSScriptRoot
$projectPath = (& wsl.exe -d Ubuntu --exec /usr/bin/wslpath -a $projectRoot | Out-String).Trim()

if ($LASTEXITCODE -ne 0 -or [string]::IsNullOrWhiteSpace($projectPath)) {
    throw 'Nao foi possivel localizar o projeto na distribuicao Ubuntu do WSL.'
}

$envFile = Join-Path $projectRoot '.env'
$envTemplate = Join-Path $projectRoot '.env.example'

if (-not (Test-Path $envFile)) {
    if (-not (Test-Path $envTemplate)) {
        throw 'Arquivo .env.example nao encontrado; nao foi possivel preparar o ambiente local.'
    }

    Copy-Item $envTemplate $envFile
}

$hasAppKey = Select-String -Path $envFile -Pattern '^APP_KEY=.+$' -Quiet

if (-not $hasAppKey) {
    & wsl.exe -d Ubuntu --cd $projectPath --exec /usr/bin/php artisan key:generate --force --no-interaction

    if ($LASTEXITCODE -ne 0) {
        throw 'Nao foi possivel gerar a chave de aplicacao do Laravel.'
    }
}

Write-Host 'Tech Services disponivel em http://127.0.0.1:8000'
Write-Host 'Pressione Ctrl+C para encerrar o servidor.'

& wsl.exe -d Ubuntu --cd $projectPath --exec /usr/bin/php artisan serve --host=0.0.0.0 --no-reload

if ($LASTEXITCODE -ne 0) {
    throw "O servidor Laravel encerrou com codigo $LASTEXITCODE."
}
