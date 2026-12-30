$ErrorActionPreference='Stop'
Set-Location -LiteralPath $PSScriptRoot
$php='C:\xampp\php\php.exe'
if(!(Test-Path $php)){throw 'Installer XAMPP dans C:\xampp avant de continuer.'}
if(!(Get-Process mysqld -ErrorAction SilentlyContinue)){
 Start-Process 'C:\xampp\mysql\bin\mysqld.exe' -ArgumentList @('--defaults-file=C:\xampp\mysql\bin\my.ini','--standalone') -WorkingDirectory 'C:\xampp' -WindowStyle Hidden
 Start-Sleep -Seconds 3
}
& $php install.php
if($LASTEXITCODE -ne 0){throw 'Installation impossible. Verifier MySQL dans XAMPP.'}
Write-Host 'Module Sponsor : http://localhost:8003'
Write-Host 'Laisser cette fenetre ouverte. Ctrl+C pour arreter.'
& $php -S localhost:8003 -t . router.php
