# Passer à la version 2

Tes produits, clients, ventes et dettes sont conservés. Compte environ 10 minutes.

## 1. Faire une sauvegarde (obligatoire)

1. Démarre MySQL dans XAMPP et ouvre http://localhost/phpmyadmin
2. Clique sur ta base `boutique`, puis **Exporter**, puis **Exporter** : garde le fichier `.sql`.
3. Copie tout le dossier du projet ailleurs, par exemple sur le Bureau.

## 2. Copier les nouveaux fichiers

1. Sur GitHub, ouvre le dépôt `boutique-quartier` : bouton vert **Code**, puis **Download ZIP**.
2. Décompresse le ZIP.
3. Copie **le contenu** du dossier décompressé dans ton dossier du projet et accepte de remplacer les fichiers.

Ne supprime ni `.env` ni `vendor` : ils ne sont pas dans le ZIP, et l'application en a besoin.

## 3. Mettre la base à jour

Ouvre un terminal dans le dossier du projet :

```
composer install
php artisan optimize:clear
php artisan migrate
```

`composer install` a besoin d'Internet : il télécharge Sanctum, le module qui protège l'application mobile.
Ne saute pas cette ligne, sinon le site affiche une erreur.

`migrate` ajoute les nouvelles colonnes et les nouvelles tables. **N'utilise jamais `migrate:fresh`** : cette commande efface tout.

Puis lance l'application : `php artisan serve`. Si l'ancien design reste affiché, appuie sur **Ctrl + F5**.

Connecte-toi comme gérant, ouvre **Ma boutique** et remplis le nom, l'adresse, le téléphone et les horaires.
Ils s'affichent sur les tickets et sur la page d'accueil.

## 4. Remplir les prix d'achat

Dans **Produits**, clique sur **Modifier** et remplis **Prix d'achat**. Coche
« Compléter aussi les anciennes ventes » pour que le bénéfice des ventes passées soit calculé.
Tant qu'un prix manque, le rapport affiche « Calcul incomplet ».

## Ce qui a changé

| Avant | Maintenant |
|---|---|
| Pas de bénéfice | Bénéfice du mois, par période, par produit et par vente |
| Stock modifié à la main, sans trace | Bouton **Stock** : réapprovisionnement, perte ou inventaire, avec historique |
| Icônes absentes sans Internet | Icônes enregistrées dans le projet |
| Aucun test | 41 tests automatiques : `php artisan test`, et 9 pour l'application mobile |
| Couleurs de Bootstrap mélangées | Palette propre à la boutique, dans `public/css/palette.css` |
| Menu fixe | Menu qui se replie et se déroule ; barre de navigation en bas sur téléphone |
| Vente avec des listes déroulantes | On touche les photos des produits, le panier se remplit |
| Pas de ticket | Ticket à imprimer après chaque vente (papier 80 mm ou A4) |
| Pas d'application mobile | Application Android faite avec Flutter, reliée à la même base |
| Vente impossible sans réseau | Vente gardée sur l'appareil, puis envoyée toute seule |
| Une erreur de vente restait pour toujours | Le gérant annule la vente avec un motif : le stock revient et les chiffres se corrigent |
| Aucun contrôle de l'argent | **Caisse** : espèces attendues, argent compté, écart, dépenses |
| Deux comptes fixes, mots de passe dans `.env` | **Équipe** : un compte par personne ; **Mon compte** : chacun change son mot de passe |
| Informations du ticket dans `.env` | **Ma boutique** : nom, adresse, téléphone, horaires, message |
| Rappeler une dette de tête | Bouton WhatsApp sur la fiche du client, avec le message déjà écrit |
| Rapport à imprimer seulement | Ventes de la période dans un fichier pour Excel |
| Accueil simple | Vraie page d'accueil : aperçu, application du téléphone, questions, contact |

### Bugs corrigés

- Après une erreur, la vente en cours pouvait se vider si une ligne avait été retirée.
- Deux personnes qui modifiaient le stock en même temps pouvaient s'écraser l'une l'autre.
- Certains messages d'erreur (horaires des fournisseurs) ne s'affichaient pas dans la bonne langue.
- Une adresse mal écrite, comme `/produits?q[]=a`, faisait planter la page.
- `.env.example` ne correspondait pas au guide : une installation neuve ne marchait pas avec MySQL.
- Des fichiers temporaires et des sessions de connexion étaient publiés sur GitHub.

## La caisse, le soir

1. Ouvre **Caisse**. Écris le fond de caisse : l'argent déjà là le matin.
2. Ajoute les dépenses payées dans la journée.
3. Compte l'argent et écris le montant, puis **Clôturer la caisse**. L'application affiche l'écart.

Espèces attendues = fond + ventes en espèces + dettes payées en espèces - remboursements - dépenses en espèces.
Les ventes à crédit et le Mobile Money ne passent pas par la caisse : ils n'y sont pas comptés.

Deux dépenses sortent de la caisse sans baisser le résultat : **Achat de marchandises**, déjà compté par le prix d'achat,
et **Retrait du gérant**, qui n'est pas une charge de la boutique.

## Hors ligne : ce qui marche vraiment

| Situation | Ce qui marche |
|---|---|
| Sur le PC avec XAMPP | **Tout**, sans Internet : l'application, la base et les images sont sur le PC. |
| Téléphone sur le même Wi-Fi que le PC | **Tout**, sans Internet, tant que le PC est allumé. Si le Wi-Fi coupe pendant que la page de vente est ouverte, la vente est gardée puis envoyée. |
| Application mise en ligne en **https** | L'application s'installe sur le téléphone. Sans réseau, on peut ouvrir la page de vente, vendre et imprimer un ticket provisoire. |

Hors ligne, on ne peut pas ajouter un produit, encaisser une dette ni voir des chiffres à jour.
Si le stock a été vendu ailleurs entre-temps, la vente reste dans « Ventes en attente » avec l'explication.

**Ouvrir la boutique sur ton téléphone :**
1. Le PC et le téléphone doivent être sur le même Wi-Fi.
2. Sur le PC, tape `ipconfig` et note l'« Adresse IPv4 », par exemple `192.168.1.20`.
3. Lance `php artisan serve --host=0.0.0.0` et accepte la demande du pare-feu Windows.
4. Sur le téléphone, ouvre `http://192.168.1.20:8000` avec ton adresse.

**Installer l'application** (seulement en https, ou sur le PC) : dans Chrome, ouvre le menu de la boutique,
puis **Installer l'application**. Sur iPhone : bouton Partager, puis **Sur l'écran d'accueil**.

## L'application Android (Flutter)

Elle permet de vendre avec un panier, d'imprimer ou de partager le ticket (par WhatsApp par exemple), de voir les ventes,
d'ajouter un client et d'encaisser une dette. Le gérant voit aussi les chiffres du jour et du mois.

**Installer :**
1. Attends environ 10 minutes après la fusion de la pull request : GitHub fabrique le fichier. Puis, sur ton téléphone Android, ouvre
   https://github.com/BIG-G1246/boutique-quartier/releases/download/application-mobile/Boutique-de-quartier.apk
   et ouvre le fichier téléchargé.
2. Android demande d'autoriser l'installation depuis cette source : accepte. C'est normal pour une application
   qui ne vient pas du Play Store.

**Se connecter :**
1. Mets le PC et le téléphone sur le même Wi-Fi.
2. Sur le PC, lance `php artisan serve --host=0.0.0.0` et accepte la demande du pare-feu Windows.
3. Tape `ipconfig` et note l'« Adresse IPv4 ».
4. Dans l'application, écris cette adresse suivie de `:8000`, par exemple `192.168.1.20:8000`,
   puis l'e-mail et le mot de passe du site.

La première connexion a besoin du PC. Ensuite l'application s'ouvre et vend sans réseau, même fermée puis rouverte.
Les ventes partent quand l'application est ouverte et que le PC répond. Sans réseau, on ne peut pas ajouter un client ni encaisser une dette.

**Avant d'installer une nouvelle version**, vérifie qu'aucune vente n'est « En attente ». Il faut désinstaller
l'ancienne version, ce qui efface les ventes pas encore envoyées.

Sur iPhone, utilise le site dans Safari : fabriquer l'application iPhone demande un Mac et un compte Apple payant.

## Comprendre les nouveautés (utile devant un jury)

**Flutter.** Un outil gratuit de Google pour faire des applications de téléphone avec un seul code, écrit en langage Dart.
L'écran est un assemblage de petits blocs appelés *widgets* : un bouton, une image, une liste. Le code est dans `mobile/lib`.

**API.** Les pages du site renvoient du HTML, fait pour un navigateur. L'API (`routes/api.php`) renvoie les mêmes données
en JSON, un texte simple que l'application sait lire. L'application ne touche jamais la base directement :
elle demande à Laravel, qui vérifie les droits et le stock avec les mêmes contrôleurs que le site.

**Jeton (Sanctum).** À la connexion, le serveur donne au téléphone un code secret valable 90 jours. Le téléphone le montre
à chaque demande, et ne garde jamais le mot de passe. Se déconnecter annule le jeton.

**APK.** Le fichier d'installation d'une application Android. GitHub le fabrique tout seul
(`.github/workflows/mobile.yml`) après avoir passé les tests.

**Migration.** Un fichier PHP qui décrit un changement de la base. Laravel note celles déjà
exécutées dans la table `migrations` et ne lance que les nouvelles. C'est pour cela que tes données restent.

**Prix figé.** À chaque vente, on copie le prix d'achat et le prix de vente du jour dans `ligne_ventes`.
Si le prix change demain, les anciens bénéfices ne bougent pas.
Bénéfice = (prix de vente - prix d'achat) x quantité.

**Annulation sans effacement.** Une vente annulée reste dans la table `ventes`, avec la date, la personne et le motif.
Les calculs l'ignorent. On garde ainsi une preuve : personne ne peut faire disparaître une vente.

**Transaction et verrou.** La vente, la baisse du stock et la ligne d'historique réussissent ensemble
ou sont toutes annulées. Le verrou (`lockForUpdate`) fait attendre une deuxième vente du même produit.

**Test automatique.** Un petit programme qui utilise l'application et vérifie le résultat, par exemple :
« stock de 10, vente de 4, il doit rester 6 ». Les tests travaillent dans une base SQLite en mémoire,
jamais dans ta vraie base. Sur GitHub, ils se lancent tout seuls à chaque modification (dossier `.github/workflows`).
Si `php artisan test` affiche « could not find driver », ouvre `C:\xampp\php\php.ini`,
enlève le `;` devant `extension=pdo_sqlite` et recommence.

**Palette et variables CSS.** Chaque couleur a un nom et un rôle, par exemple `--azur` pour vendre.
Toutes les pages utilisent ces noms : on change une ligne dans `palette.css` et toute l'application suit.
Les trois bleus viennent du logo : le bleu nuit de l'enseigne, le bleu vif du store et l'azur de l'anneau.

**PWA (application web installable).** Un site qui s'installe comme une application grâce à deux fichiers :
`manifest.json` (nom, icône) et `sw.js`, le *service worker*, qui garde des pages sur l'appareil.
Les navigateurs exigent https pour cela, par sécurité.

**Référence unique.** Chaque vente reçoit un numéro créé par l'appareil. Si elle est envoyée deux fois
à cause d'une coupure, le serveur reconnaît le numéro et ne la compte qu'une fois.

## En cas de problème

Remets le dossier copié à l'étape 1, puis réimporte ta sauvegarde `.sql` dans une base vide.
