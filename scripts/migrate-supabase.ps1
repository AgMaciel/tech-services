$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $PSScriptRoot
$envFile = Join-Path $projectRoot '.env'

if (-not (Test-Path $envFile)) {
    throw 'Arquivo .env nao encontrado. Configure a conexao Supabase antes de executar as migrations.'
}

$settings = @{}
foreach ($line in Get-Content $envFile) {
    if ($line -match '^\s*([A-Z_]+)\s*=\s*(.*?)\s*$' -and $Matches[1] -in @(
        'DB_CONNECTION',
        'DB_HOST',
        'DB_DATABASE',
        'DB_USERNAME',
        'DB_PASSWORD',
        'DB_SSLMODE'
    )) {
        $settings[$Matches[1]] = $Matches[2].Trim('"').Trim("'")
    }
}

if ($settings['DB_CONNECTION'] -ne 'pgsql') {
    throw 'DB_CONNECTION precisa ser pgsql para impedir que este script aplique migrations no banco local.'
}

foreach ($key in @('DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD')) {
    if ([string]::IsNullOrWhiteSpace($settings[$key])) {
        throw "Configure $key no arquivo .env antes de executar as migrations."
    }
}

if ($settings['DB_SSLMODE'] -ne 'require') {
    throw 'Configure DB_SSLMODE=require para proteger a conexao com o Supabase.'
}

$projectPath = (& wsl.exe -d Ubuntu --exec /usr/bin/wslpath -a $projectRoot | Out-String).Trim()
if ($LASTEXITCODE -ne 0 -or [string]::IsNullOrWhiteSpace($projectPath)) {
    throw 'Nao foi possivel localizar o projeto na distribuicao Ubuntu do WSL.'
}

Write-Host 'Verificando migrations pendentes no banco PostgreSQL configurado...'
& wsl.exe -d Ubuntu --cd $projectPath --exec /usr/bin/php artisan migrate:status --database=pgsql
if ($LASTEXITCODE -ne 0) {
    throw 'Nao foi possivel verificar o banco Supabase. Confira a conexao sem compartilhar suas credenciais.'
}

$confirmation = Read-Host 'Isso criara/atualizara tabelas no banco Supabase configurado. Digite APLICAR para continuar'
if ($confirmation -cne 'APLICAR') {
    throw 'Aplicacao cancelada; nenhuma migration foi executada.'
}

& wsl.exe -d Ubuntu --cd $projectPath --exec /usr/bin/php artisan migrate --database=pgsql --force
if ($LASTEXITCODE -ne 0) {
    throw "As migrations falharam com codigo $LASTEXITCODE. Consulte o erro acima e preserve o estado do banco."
}

Write-Host 'Migrations aplicadas com sucesso.'
