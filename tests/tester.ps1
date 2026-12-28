$ErrorActionPreference='Stop'
$project=Split-Path $PSScriptRoot -Parent
$saved=@{}
foreach($name in @('METEO_INSTALL_DB','DB_DSN','QUIET_STORM_BASE_URL','METEO_TEST_DB','METEO_TEST_URL')){$saved[$name]=[Environment]::GetEnvironmentVariable($name)}
$server=$null
try {
    $env:METEO_INSTALL_DB='meteo_autonome_test_'+[Guid]::NewGuid().ToString('N')
    & C:\xampp\php\php.exe "$project/install.php"
    if($LASTEXITCODE -ne 0){throw 'Installation echouee'}
    & C:\xampp\php\php.exe "$project/install.php"
    if($LASTEXITCODE -ne 0){throw 'Seconde installation echouee'}
    & C:\xampp\php\php.exe "$PSScriptRoot/prepare.php"
    if($LASTEXITCODE -ne 0){throw 'Preparation echouee'}
    $listener=[Net.Sockets.TcpListener]::new([Net.IPAddress]::Loopback,0)
    $listener.Start();$port=$listener.LocalEndpoint.Port;$listener.Stop()
    $env:METEO_TEST_DB=$env:METEO_INSTALL_DB
    $env:DB_DSN="mysql:host=127.0.0.1;dbname=$($env:METEO_TEST_DB);charset=utf8mb4"
    $env:QUIET_STORM_BASE_URL="http://127.0.0.1:$port"
    $env:METEO_TEST_URL=$env:QUIET_STORM_BASE_URL
    $server=Start-Process C:\xampp\php\php.exe -ArgumentList @('-S',"127.0.0.1:$port",'-t',('"'+$project+'"'),('"'+$project+'\router.php"')) -WindowStyle Hidden -PassThru -RedirectStandardOutput "$project/storage/test.out.log" -RedirectStandardError "$project/storage/test.err.log"
    Start-Sleep -Seconds 1
    & C:\xampp\php\php.exe "$PSScriptRoot/metiers.php"
    if($LASTEXITCODE -ne 0){throw 'Echec des tests metiers'}
    node "$PSScriptRoot/meteo.cjs"
    if($LASTEXITCODE -ne 0){throw 'Un test a echoue'}
    node "$PSScriptRoot/composes.cjs"
    if($LASTEXITCODE -ne 0){throw 'Echec des tests composes'}
    node "$PSScriptRoot/avances.cjs"
    if($LASTEXITCODE -ne 0){throw 'Echec des nouveaux metiers'}
    node "$PSScriptRoot/front.cjs"
    if($LASTEXITCODE -ne 0){throw 'Echec des tests Front'}
    Write-Host "Base de test conservee : $($env:METEO_TEST_DB)"
} finally {
    if($server -and !$server.HasExited){Stop-Process -Id $server.Id}
    foreach($name in $saved.Keys){[Environment]::SetEnvironmentVariable($name,$saved[$name])}
}
