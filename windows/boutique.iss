; Fabrique « Boutique-de-quartier-Setup.exe » avec Inno Setup (voir .github/workflows/windows.yml).
; Le dossier « paquet » contient Boutique.exe, routeur.php, php\ et app\.

#ifndef Version
  #define Version "2.0"
#endif

[Setup]
AppId={{6B0E4F0C-3C5B-4B2C-9B6B-5E0E9B7C1A52}
AppName=Boutique de quartier
AppVersion={#Version}
AppPublisher=BIG-G
; Installation pour la personne connectée : pas besoin du mot de passe administrateur
PrivilegesRequired=lowest
DefaultDirName={localappdata}\Programs\Boutique de quartier
DisableDirPage=yes
DisableProgramGroupPage=yes
ArchitecturesAllowed=x64compatible
ArchitecturesInstallIn64BitMode=x64compatible
MinVersion=10.0
AppMutex=BoutiqueDeQuartierOuverte
SetupIconFile=boutique.ico
UninstallDisplayIcon={app}\Boutique.exe
WizardStyle=modern
Compression=lzma2
SolidCompression=yes
OutputDir=..
OutputBaseFilename=Boutique-de-quartier-Setup

[Languages]
Name: "fr"; MessagesFile: "compiler:Languages\French.isl"

[Files]
Source: "..\paquet\*"; DestDir: "{app}"; Flags: recursesubdirs createallsubdirs ignoreversion

; Une mise à jour repart de fichiers neufs. Les données sont ailleurs, dans %LOCALAPPDATA%\BoutiqueDeQuartier.
[InstallDelete]
; Lien créé par la première version, que Windows bloquait parfois. On retire le lien, jamais les photos.
Type: dirifempty; Name: "{app}\app\public\photos"
Type: filesandordirs; Name: "{app}\app\app"
Type: filesandordirs; Name: "{app}\app\bootstrap"
Type: filesandordirs; Name: "{app}\app\config"
Type: filesandordirs; Name: "{app}\app\database"
Type: filesandordirs; Name: "{app}\app\resources"
Type: filesandordirs; Name: "{app}\app\routes"
Type: filesandordirs; Name: "{app}\app\vendor"
Type: filesandordirs; Name: "{app}\php"

[Icons]
Name: "{autoprograms}\Boutique de quartier"; Filename: "{app}\Boutique.exe"
Name: "{autodesktop}\Boutique de quartier"; Filename: "{app}\Boutique.exe"

[Run]
Filename: "{app}\Boutique.exe"; Description: "Ouvrir la boutique"; Flags: nowait postinstall skipifsilent
; Pour l'essai automatique (/essai=oui) : un programme ouvert par le Setup a moins de droits que par l'icône
Filename: "{app}\Boutique.exe"; Parameters: "--test"; Flags: nowait; Check: ModeEssai

[UninstallDelete]
Type: filesandordirs; Name: "{app}\app\bootstrap"
Type: dirifempty; Name: "{app}\app\public"
Type: dirifempty; Name: "{app}\app"
Type: dirifempty; Name: "{app}"

[Code]
function ModeEssai: Boolean;
begin
  Result := ExpandConstant('{param:essai|non}') = 'oui';
end;
