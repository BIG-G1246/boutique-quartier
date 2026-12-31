# Essaie le Setup comme une vraie personne : installer, créer la boutique, vendre, fermer, mettre à jour, désinstaller.
# Les dossiers ont un espace et un accent, comme sur beaucoup de PC.
$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'
$programme = 'C:\Essai é\Boutique de quartier'
$env:LOCALAPPDATA = 'C:\Données de Gédéon'
$donnees = "$env:LOCALAPPDATA\BoutiqueDeQuartier"
# Une fausse annonce de nouvelle version, lue par Boutique.exe en mode essai
Set-Content C:\version-essai.txt '99.0.1'
$env:BOUTIQUE_ESSAI_VERSION = 'file:///C:/version-essai.txt'
New-Item $env:LOCALAPPDATA -ItemType Directory -Force | Out-Null

function Verifier($condition, $texte) {
    if (-not $condition) { throw "ÉCHEC : $texte" }
    Write-Host "OK : $texte"
}
function Installer($essai = 'non') {
    # Avec « oui », le Setup ouvre lui-même la boutique à la fin, comme quand on laisse la case cochée
    $p = Start-Process .\Boutique-de-quartier-Setup.exe -ArgumentList '/VERYSILENT', '/SUPPRESSMSGBOXES', '/NORESTART', "/essai=$essai", "/DIR=`"$programme`"" -PassThru
    $null = $p.Handle   # sans cela, le code de sortie n'est pas gardé
    $p.WaitForExit()
    Verifier ($p.ExitCode -eq 0) 'le Setup installe la boutique'
}
function Ouvrir {
    $script:p = Get-Process Boutique -ErrorAction SilentlyContinue | Select-Object -First 1
    if (-not $script:p) { $script:p = Start-Process "$programme\Boutique.exe" -ArgumentList '--test' -PassThru }
    for ($i = 0; $i -lt 120 -and -not (Test-Path "$donnees\port.txt"); $i++) {
        if ($script:p.HasExited) { break }
        Start-Sleep 1
    }
    Verifier (Test-Path "$donnees\port.txt") "la boutique s'ouvre en $i s"
    Start-Sleep 1
    $script:site = 'http://127.0.0.1:' + (Get-Content "$donnees\port.txt")
}
function Fermer {
    Stop-Process $script:p -Force
    Remove-Item "$donnees\port.txt"   # le programme a été tué : il n'a pas pu le faire
    Start-Sleep 3
    Verifier (-not (Get-Process php -ErrorAction SilentlyContinue | Where-Object Path -like "$programme*")) "PHP s'arrête avec le programme"
}
function Page($chemin) { Invoke-WebRequest "$site$chemin" -TimeoutSec 60 -WebSession $script:session }
function Envoyer($depuis, $vers, $champs) {
    $champs['_token'] = [regex]::Match((Page $depuis).Content, 'name="_token" value="([^"]+)"').Groups[1].Value
    Invoke-WebRequest "$site$vers" -Method Post -TimeoutSec 60 -Body $champs -WebSession $script:session -Headers @{ Referer = "$site$depuis" }
}

try {
    Installer
    Ouvrir
    $session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
    Verifier ((Page '/').Content -match 'Bienvenue dans votre boutique') 'le premier démarrage est proposé'

    $r = Envoyer '/demarrage' '/demarrage' @{ depart = 'xampp'; base = 'boutique' }
    Verifier ($r.Content -match 'MySQL ne répond pas') 'sans XAMPP, la reprise explique quoi faire'

    $r = Envoyer '/demarrage' '/demarrage' @{ depart = 'exemple'; boutique = 'Chez Gédéon'; name = 'Gédéon'; email = 'gerant@essai.cg'; password = 'motdepasse1'; password_confirmation = 'motdepasse1' }
    Verifier ($r.Content -match 'Chez Gédéon' -and $r.BaseResponse.RequestMessage.RequestUri.AbsolutePath -eq '/tableau-de-bord') 'le compte du gérant est créé'

    $photo = [regex]::Match((Page '/produits').Content, '/photos/produits/\w+\.jpg').Value
    Verifier ($photo -and (Page $photo).Headers['Content-Type'] -match 'image/jpeg') "les photos s'affichent"

    $r = Envoyer '/ventes/creer' '/ventes' @{ type_paiement = 'comptant'; mode_paiement = 'especes'; 'lignes[0][produit_id]' = 1; 'lignes[0][quantite]' = 2 }
    Verifier ((Page '/ventes/1/ticket').Content -match 'Chez Gédéon') 'une vente donne un ticket'

    # Boutique.exe note dans son journal chaque notification Windows qu'il montre
    Envoyer '/produits/1/stock' '/produits/1/stock' @{ type = 'inventaire'; quantite = 0 } | Out-Null
    for ($i = 0; $i -lt 20 -and (Get-Content "$donnees\journal.txt" -Raw) -notmatch 'épuisé'; $i++) { Start-Sleep 1 }
    $journal = Get-Content "$donnees\journal.txt" -Raw
    Verifier ($journal -match 'Notification : .*à refaire.*épuisé') 'un produit épuisé donne une notification'
    Verifier ($journal -match 'Nouvelle version disponible') 'une nouvelle version donne une notification'
    Verifier ((Page '/tableau-de-bord').Content -match '99\.0\.1') 'la cloche propose la nouvelle version'
    Fermer

    # La première version rangeait les photos derrière un lien : la mise à jour doit le retirer sans toucher aux photos
    New-Item "$programme\app\public\photos" -ItemType Junction -Target "$donnees\photos" | Out-Null
    # La base redevient celle d'une version plus ancienne, sans la caisse : la nouvelle version doit la compléter
    $ancienne = 'DROP TABLE clotures; DROP TABLE depenses; DELETE FROM migrations WHERE migration LIKE "%depenses_et_clotures%"'
    & "$programme\php\php.exe" -d "extension_dir=$programme\php\ext" -r '(new PDO("sqlite:" . $argv[1]))->exec($argv[2]);' "$donnees\database.sqlite" $ancienne
    Installer   # par-dessus : c'est une mise à jour
    Verifier (-not (Test-Path "$programme\app\public\photos")) "l'ancien lien des photos est retiré"
    Ouvrir
    Verifier (@(Get-ChildItem "$donnees\sauvegardes\boutique-*.sqlite").Count -eq 1) 'une sauvegarde est faite'
    $session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
    Envoyer '/connexion' '/connexion' @{ email = 'Gerant@essai.cg'; password = 'motdepasse1' } | Out-Null
    Verifier ((Page '/ventes/1/ticket').Content -match 'Chez Gédéon') 'la vente est toujours là après une mise à jour'
    Verifier ((Page $photo).StatusCode -eq 200) 'les photos aussi'
    Verifier ((Page '/caisse').StatusCode -eq 200) "la base d'une ancienne version est mise à jour"
    Verifier (-not (Test-Path "$donnees\database.sqlite.nouvelle")) 'la copie de travail a pris la place de la base'
    Fermer

    Start-Process "$programme\unins000.exe" -ArgumentList '/VERYSILENT', '/SUPPRESSMSGBOXES' -Wait
    Start-Sleep 5
    Verifier (-not (Test-Path "$programme\Boutique.exe")) 'la désinstallation retire le programme'
    Verifier (Test-Path "$donnees\database.sqlite") 'elle garde les ventes'
    Verifier (@(Get-ChildItem "$donnees\photos\produits").Count -gt 0) 'elle garde les photos'

    # Reprise d'une ancienne boutique, avec un vrai MySQL et l'ancien projet dans C:\dev, que la reprise ne connaît pas
    Remove-Item $donnees -Recurse -Force
    New-Item "C:\dev\boutique é\public" -ItemType Directory -Force | Out-Null
    Copy-Item public\photos "C:\dev\boutique é\public" -Recurse
    $mysql = (Get-ChildItem 'C:\Program Files\MySQL', 'C:\Program Files\MariaDB*' -Recurse -Filter mysqld.exe -ErrorAction SilentlyContinue | Select-Object -First 1).DirectoryName
    if (-not $mysql) { throw 'MySQL est absent de ce Windows' }
    $journal = 'C:\mysql-essai.txt'
    Start-Process "$mysql\mysqld.exe" -ArgumentList '--no-defaults', '--initialize-insecure', '--datadir=C:\mysql-essai', "--log-error=$journal" -Wait
    $m = Start-Process "$mysql\mysqld.exe" -ArgumentList '--no-defaults', '--datadir=C:\mysql-essai', '--port=3306', '--mysqlx=OFF', "--log-error=$journal" -PassThru
    $client = '--no-defaults', '-uroot', '-h127.0.0.1', '--protocol=TCP', '--connect-timeout=5', '--default-character-set=utf8mb4'
    for ($i = 0; $i -lt 30; $i++) {
        Start-Sleep 1
        & "$mysql\mysql.exe" @client -e 'CREATE DATABASE IF NOT EXISTS boutique CHARACTER SET utf8mb4' 2>$null
        if ($LASTEXITCODE -eq 0) { break }
    }
    Write-Host "MySQL prêt après $i s"
    & "$mysql\mysql.exe" @client boutique -e 'source sql/boutique.sql'
    Verifier ($LASTEXITCODE -eq 0) "l'ancienne base est prête"
    # Des noms à soi : les photos d'exemple du projet ne peuvent pas les remplacer
    & "$mysql\mysql.exe" @client boutique -e "UPDATE produits SET nom = CONCAT(nom, ' maison')"

    Installer 'oui'
    Ouvrir
    $session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
    $r = Envoyer '/demarrage' '/demarrage' @{ depart = 'xampp'; base = 'boutique' }
    Verifier ($r.Content -match 'Votre boutique est reprise') 'la boutique de XAMPP est reprise'
    Verifier ($r.Content -match 'de photo') 'la reprise signale les photos introuvables'

    # Comme le gérant : Ma boutique, puis « Chercher les photos »
    $m2 = 'UPDATE users SET password = "' + (& "$programme\php\php.exe" -r 'echo password_hash("motdepasse1", PASSWORD_BCRYPT);') + '"'
    Write-Host 'Boutique ouverte par le Setup'
    & "$programme\php\php.exe" -d "extension_dir=$programme\php\ext" -r '(new PDO("sqlite:" . $argv[1]))->exec($argv[2]);' "$donnees\database.sqlite" $m2
    Envoyer '/connexion' '/connexion' @{ email = 'gerant@boutique.cg'; password = 'motdepasse1' } | Out-Null
    $r = Envoyer '/ma-boutique' '/ma-boutique/photos' @{ dossier = 'C:\dev\boutique é'; base = 'boutique' }
    Write-Host ([regex]::Match($r.Content, '(?s)alert-(success|danger).*?</div>').Value -replace '<[^>]+>|\s+', ' ')
    # Seules les photos utilisées par un produit de la base sont attendues
    $sql = Get-Content sql\boutique.sql -Raw
    $anciennes = @((Get-ChildItem public\photos\produits -Filter *.jpg).Name | Where-Object { $sql.Contains($_) })
    $reprises = @($anciennes | Where-Object { Test-Path "$donnees\photos\produits\$_" }).Count
    Verifier ($reprises -eq $anciennes.Count) "les photos de l'ancien projet sont retrouvées ($reprises)"
    Fermer
    Stop-Process $m -Force
}
catch {
    Get-Content "$donnees\journal.txt", 'C:\mysql-essai.txt', "$donnees\storage\logs\*.log" -ErrorAction SilentlyContinue | Select-Object -First 80
    $extrait = (Get-Content "$donnees\journal.txt", "$donnees\storage\logs\*.log" -ErrorAction SilentlyContinue | Select-Object -First 25) -join '%0A'
    Write-Host "::error::$_ %0A$extrait"
    exit 1
}
