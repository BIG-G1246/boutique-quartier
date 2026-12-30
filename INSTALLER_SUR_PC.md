# Installer la boutique sur un PC avec le Setup

Un seul fichier à ouvrir : la boutique s'installe avec tout ce qu'il lui faut.
XAMPP, Composer et le terminal ne servent plus.

Il faut Windows 10 ou 11, en 64 bits.

## 1. Installer

1. Télécharge [Boutique-de-quartier-Setup.exe](https://github.com/BIG-G1246/boutique-quartier/releases/download/application-pc/Boutique-de-quartier-Setup.exe).
2. Ouvre le fichier. Windows peut afficher « Windows a protégé votre ordinateur », car le Setup
   n'a pas de signature payante. Clique sur **Informations complémentaires**, puis sur **Exécuter quand même**.
3. Clique sur **Suivant**, puis **Installer**. L'icône **Boutique de quartier** apparaît sur le bureau.

## 2. Premier démarrage

La boutique s'ouvre et te demande comment commencer :

| Choix | Ce qui se passe |
|---|---|
| Commencer une nouvelle boutique | Tu crées le compte du gérant, puis tu ajoutes tes produits. |
| Essayer avec des produits d'exemple | Pareil, avec 23 produits et 4 clients pour essayer. |
| Reprendre ma boutique de XAMPP | Tes produits, clients, ventes, dettes et comptes sont copiés. |

**Pour reprendre ta boutique de XAMPP**, démarre d'abord **MySQL** dans XAMPP. Garde `boutique` comme nom de base
et laisse le mot de passe MySQL vide, sauf si tu en as mis un. Les photos sont cherchées
dans XAMPP, le Bureau, Documents et Téléchargements. Si l'ancien projet est ailleurs, écris son dossier. Tu te connectes ensuite avec ton e-mail et ton mot de passe habituels.
L'ancienne base est seulement lue : elle ne change pas, et une base d'une version plus ancienne est acceptée.

Après la reprise, utilise seulement la nouvelle boutique. Les deux ne se parlent pas.

## 3. Tous les jours

- Double-clique sur l'icône du bureau. Une petite fenêtre s'ouvre, puis la boutique.
- Garde la petite fenêtre ouverte pendant que tu travailles. **Arrêter la boutique** ferme tout.
- **Connecter un téléphone** affiche l'adresse à écrire dans l'application Android, par exemple `192.168.1.20:8321`.
  Le téléphone doit être sur le même Wi-Fi. Si Windows demande une autorisation pour PHP, choisis **Autoriser**.

## 4. Sauvegardes et mises à jour

- Une copie de la base est faite chaque jour, à l'ouverture. Les 14 dernières sont gardées.
  Le bouton **Voir les sauvegardes** ouvre le dossier. Copie de temps en temps la dernière sur une clé USB.
- **Revenir à une copie :** arrête la boutique, ouvre `%LOCALAPPDATA%\BoutiqueDeQuartier` dans l'Explorateur,
  garde l'ancien `database.sqlite` sous un autre nom, copie la sauvegarde à cet endroit et nomme-la `database.sqlite`.
- **Notifications et nouvelle version :** voir [NOTIFICATIONS.md](NOTIFICATIONS.md).
- **Mettre à jour :** arrête la boutique, télécharge le nouveau Setup et ouvre-le. Tes données restent.
  La base est d'abord mise à jour sur une copie. Si la mise à jour échoue, ta base n'est pas touchée.
- **Remettre la version d'avant :** télécharge `Boutique-de-quartier-Setup-precedent.exe` sur
  [cette page](https://github.com/BIG-G1246/boutique-quartier/releases/tag/application-pc) et ouvre-le.
- **Données abîmées** (coupure de courant) : la boutique reprend seule la dernière bonne sauvegarde et te prévient sur
  le tableau de bord. Le fichier abîmé est gardé sous le nom `database-abimee-...`.
- **Désinstaller :** Paramètres de Windows, puis Applications. Le programme part, tes données et tes photos restent.

## PC, XAMPP et boutique en ligne

La boutique du PC, celle de XAMPP et celle en ligne ont chacune leur base. Une vente faite dans l'une
n'apparaît pas dans les autres. Choisis-en une seule pour le vrai travail : le PC si tout se passe dans la boutique,
[la version en ligne](MISE_EN_LIGNE.md) si tu veux y accéder de partout.

## Comprendre (utile devant un jury)

- **Setup (installeur) :** un fichier qui copie le programme au bon endroit et crée les icônes. Il est fabriqué
  avec Inno Setup, un outil gratuit.
- **Pourquoi plus besoin de XAMPP ?** XAMPP apporte trois choses : PHP, un serveur web et MySQL. Le Setup contient
  PHP et son petit serveur web, et remplace MySQL par SQLite.
- **SQLite :** une base de données dans un seul fichier, `database.sqlite`. Elle convient à un PC de boutique
  et se sauvegarde en copiant ce fichier. Laravel parle aussi bien à MySQL qu'à SQLite : le code de l'application
  est le même, seul un réglage change.
- **Boutique.exe :** un petit programme en C# qui démarre PHP, ouvre la boutique dans une fenêtre et arrête tout à la fin.
- **Comment c'est vérifié ?** À chaque modification, GitHub fabrique le Setup sur un Windows neuf, l'installe,
  crée une boutique, fait une vente, met à jour, puis désinstalle (`windows/essayer.ps1`).

## En cas de problème

- **Un message d'erreur à l'ouverture :** ferme, rouvre, et si ça continue envoie une capture d'écran avec
  le fichier `%LOCALAPPDATA%\BoutiqueDeQuartier\journal.txt`.
- **La reprise dit que MySQL ne répond pas :** dans XAMPP, clique sur **Start** à côté de MySQL, puis réessaie.
- **Les photos des produits manquent après la reprise :** installe le dernier Setup par-dessus, démarre MySQL dans XAMPP,
  puis ouvre **Ma boutique** et clique sur **Chercher les photos**. Rien d'autre ne change.
- **Le téléphone ne se connecte pas :** vérifie le Wi-Fi, puis l'autorisation de PHP dans le pare-feu de Windows.
- **Mot de passe du vendeur oublié :** le gérant en donne un nouveau dans **Équipe**.
  Celui du gérant ne se retrouve pas depuis l'application : note-le bien.
