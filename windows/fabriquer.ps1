# Rassemble PHP, la boutique et le programme de lancement, puis fabrique le Setup.
# Lancé par GitHub (.github/workflows/windows.yml), depuis la racine du projet, après « composer install --no-dev ».
param([string]$Version = '2.0')
$ErrorActionPreference = 'Stop'
$PSNativeCommandUseErrorActionPreference = $true

Remove-Item paquet -Recurse -Force -ErrorAction SilentlyContinue
New-Item paquet/app/public, paquet/php -ItemType Directory -Force | Out-Null

# 1. PHP pour Windows, depuis le site officiel, avec vérification du fichier reçu
$site = 'https://windows.php.net/downloads/releases'
$php = (Invoke-RestMethod "$site/releases.json").'8.3'
$zip = $php.'nts-vs16-x64'.zip
Write-Host "PHP $($php.version)"
Invoke-WebRequest "$site/$($zip.path)" -OutFile php.zip
if ((Get-FileHash php.zip -Algorithm SHA256).Hash -ne $zip.sha256) { throw 'Le fichier PHP reçu est abîmé.' }
Expand-Archive php.zip php-complet -Force

foreach ($f in 'php.exe', 'php8.dll', 'license.txt', 'libcrypto-*.dll', 'libssl-*.dll', 'libsqlite3.dll', 'libssh2.dll', 'nghttp2.dll') {
    Copy-Item "php-complet/$f" paquet/php
}
New-Item paquet/php/ext -ItemType Directory | Out-Null
foreach ($e in 'curl', 'fileinfo', 'mbstring', 'openssl', 'pdo_mysql', 'pdo_sqlite', 'opcache') {
    Copy-Item "php-complet/ext/php_$e.dll" paquet/php/ext
}
Copy-Item windows/php.ini paquet/php
# Bibliothèques de Microsoft dont PHP a besoin, absentes de certains PC
Copy-Item "$env:SystemRoot/System32/vcruntime140.dll", "$env:SystemRoot/System32/vcruntime140_1.dll" paquet/php

# 2. La boutique, sans les photos (elles vont avec les données de la personne)
foreach ($d in 'app', 'bootstrap', 'config', 'database', 'lang', 'resources', 'routes', 'vendor') { Copy-Item $d paquet/app -Recurse }
Get-ChildItem public -Force | Where-Object Name -ne 'photos' | Copy-Item -Destination paquet/app/public -Recurse
Copy-Item artisan, composer.json paquet/app
Get-ChildItem paquet/app/bootstrap/cache -Filter *.php | Remove-Item
Copy-Item windows/routeur.php paquet
Set-Content paquet/version.txt $Version -NoNewline   # comparé à la dernière version publiée

# 3. Le programme de lancement, avec le compilateur C# fourni dans Windows
& "$env:SystemRoot/Microsoft.NET/Framework64/v4.0.30319/csc.exe" /nologo /codepage:65001 /target:winexe /platform:x64 `
    /win32icon:windows\boutique.ico /out:paquet\Boutique.exe /r:System.Windows.Forms.dll /r:System.Drawing.dll windows\Boutique.cs

# 4. Le Setup
$iscc = "${env:ProgramFiles(x86)}\Inno Setup 6\ISCC.exe"
if (-not (Test-Path $iscc)) { choco install innosetup --yes --no-progress | Out-Host }
& $iscc /Qp "/DVersion=$Version" windows\boutique.iss
Get-Item Boutique-de-quartier-Setup.exe | ForEach-Object { Write-Host ("{0} : {1:N1} Mo" -f $_.Name, ($_.Length / 1MB)) }
