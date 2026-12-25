# Essaie le Setup comme une vraie personne : installer, créer la boutique, vendre, fermer, mettre à jour, désinstaller.
# Les dossiers ont un espace et un accent, comme sur beaucoup de PC.
$ErrorActionPreference = 'Stop'
$ProgressPreference = 'SilentlyContinue'
$programme = 'C:\Essai é\Boutique de quartier'
$env:LOCALAPPDATA = 'C:\Données de Gédéon'
$donnees = "$env:LOCALAPPDATA\BoutiqueDeQuartier"
New-Item $env:LOCALAPPDATA -ItemType Directory -Force | Out-Null

function Verifier($condition, $texte) {
    if (-not $condition) { throw "ÉCHEC : $texte" }
    Write-Host "OK : $texte"
}
function Installer {
    $p = Start-Process .\Boutique-de-quartier-Setup.exe -ArgumentList '/VERYSILENT', '/SUPPRESSMSGBOXES', '/NORESTART', "/DIR=`"$programme`"" -Wait -PassThru
    Verifier ($p.ExitCode -eq 0) 'le Setup installe la boutique'
}
function Ouvrir {
    $script:p = Start-Process "$programme\Boutique.exe" -ArgumentList '--test' -PassThru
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
function Page($chemin) { Invoke-WebRequest "$site$chemin" -WebSession $script:session }
function Envoyer($depuis, $vers, $champs) {
    $champs['_token'] = [regex]::Match((Page $depuis).Content, 'name="_token" value="([^"]+)"').Groups[1].Value
    Invoke-WebRequest "$site$vers" -Method Post -Body $champs -WebSession $script:session -Headers @{ Referer = "$site$depuis" }
}

try {
    Installer
    Ouvrir
    $session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
    # PROVISOIRE
    Add-Type -AssemblyName System.Windows.Forms, System.Drawing
    $e = [System.Windows.Forms.Screen]::PrimaryScreen.Bounds; $i = New-Object System.Drawing.Bitmap $e.Width, $e.Height
    [System.Drawing.Graphics]::FromImage($i).CopyFromScreen(0, 0, 0, 0, $i.Size); $m = New-Object System.IO.MemoryStream
    $i.Save($m, [System.Drawing.Imaging.ImageFormat]::Jpeg); $t = [Convert]::ToBase64String($m.ToArray())
    for ($k = 0; $k -lt $t.Length; $k += 4000) { Write-Host ('IMG:' + $t.Substring($k, [Math]::Min(4000, $t.Length - $k))) }
    # FIN PROVISOIRE
    Verifier ((Page '/').Content -match 'Bienvenue dans votre boutique') 'le premier démarrage est proposé'

    $r = Envoyer '/demarrage' '/demarrage' @{ depart = 'xampp'; base = 'boutique' }
    Verifier ($r.Content -match 'MySQL ne répond pas') 'sans XAMPP, la reprise explique quoi faire'

    $r = Envoyer '/demarrage' '/demarrage' @{ depart = 'exemple'; boutique = 'Chez Gédéon'; name = 'Gédéon'; email = 'gerant@essai.cg'; password = 'motdepasse1'; password_confirmation = 'motdepasse1' }
    Verifier ($r.Content -match 'Chez Gédéon' -and $r.BaseResponse.RequestMessage.RequestUri.AbsolutePath -eq '/tableau-de-bord') 'le compte du gérant est créé'

    $photo = [regex]::Match((Page '/produits').Content, '/photos/produits/\w+\.jpg').Value
    Verifier ($photo -and (Page $photo).Headers['Content-Type'] -match 'image/jpeg') "les photos s'affichent"

    $r = Envoyer '/ventes/creer' '/ventes' @{ type_paiement = 'comptant'; mode_paiement = 'especes'; 'lignes[0][produit_id]' = 1; 'lignes[0][quantite]' = 2 }
    Verifier ((Page '/ventes/1/ticket').Content -match 'Chez Gédéon') 'une vente donne un ticket'
    Fermer

    Installer   # par-dessus : c'est une mise à jour
    Ouvrir
    Verifier (@(Get-ChildItem "$donnees\sauvegardes\boutique-*.sqlite").Count -eq 1) 'une sauvegarde est faite'
    $session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
    Envoyer '/connexion' '/connexion' @{ email = 'Gerant@essai.cg'; password = 'motdepasse1' } | Out-Null
    Verifier ((Page '/ventes/1/ticket').Content -match 'Chez Gédéon') 'la vente est toujours là après une mise à jour'
    Verifier ((Page $photo).StatusCode -eq 200) 'les photos aussi'
    Fermer

    Start-Process "$programme\unins000.exe" -ArgumentList '/VERYSILENT', '/SUPPRESSMSGBOXES' -Wait
    Start-Sleep 5
    Verifier (-not (Test-Path "$programme\Boutique.exe")) 'la désinstallation retire le programme'
    Verifier (Test-Path "$donnees\database.sqlite") 'elle garde les ventes'
    Verifier (@(Get-ChildItem "$donnees\photos\produits").Count -gt 0) 'elle garde les photos'
}
catch {
    Get-Content "$donnees\journal.txt", "$donnees\storage\logs\*.log" -ErrorAction SilentlyContinue | Select-Object -First 80
    $extrait = (Get-Content "$donnees\journal.txt", "$donnees\storage\logs\*.log" -ErrorAction SilentlyContinue | Select-Object -First 25) -join '%0A'
    Write-Host "::error::$_ %0A$extrait"
    exit 1
}
