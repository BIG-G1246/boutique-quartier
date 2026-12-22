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
php artisan optimize:clear
php artisan migrate
```

`migrate` ajoute les nouvelles colonnes et la nouvelle table. **N'utilise jamais `migrate:fresh`** : cette commande efface tout.

Puis lance l'application : `php artisan serve`. Si l'ancien design reste affiché, appuie sur **Ctrl + F5**.

Ajoute ces deux lignes à la fin de ton fichier `.env`, avec tes informations. Elles s'impriment sur les tickets :

```
BOUTIQUE_ADRESSE="Avenue de la Paix, Brazzaville"
BOUTIQUE_TELEPHONE="06 000 00 00"
```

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
| Aucun test | 24 tests automatiques : `php artisan test` |
| Couleurs de Bootstrap mélangées | Palette propre à la boutique, dans `public/css/palette.css` |
| Menu fixe | Menu qui se replie et se déroule ; barre de navigation en bas sur téléphone |
| Vente avec des listes déroulantes | On touche les photos des produits, le panier se remplit |
| Pas de ticket | Ticket à imprimer après chaque vente (papier 80 mm ou A4) |
| Vente impossible sans réseau | Vente gardée sur l'appareil, puis envoyée toute seule |

### Bugs corrigés

- Après une erreur, la vente en cours pouvait se vider si une ligne avait été retirée.
- Deux personnes qui modifiaient le stock en même temps pouvaient s'écraser l'une l'autre.
- Certains messages d'erreur (horaires des fournisseurs) ne s'affichaient pas dans la bonne langue.
- Une adresse mal écrite, comme `/produits?q[]=a`, faisait planter la page.
- `.env.example` ne correspondait pas au guide : une installation neuve ne marchait pas avec MySQL.
- Des fichiers temporaires et des sessions de connexion étaient publiés sur GitHub.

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

## Comprendre les nouveautés (utile devant un jury)

**Migration.** Un fichier PHP qui décrit un changement de la base. Laravel note celles déjà
exécutées dans la table `migrations` et ne lance que les nouvelles. C'est pour cela que tes données restent.

**Prix figé.** À chaque vente, on copie le prix d'achat et le prix de vente du jour dans `ligne_ventes`.
Si le prix change demain, les anciens bénéfices ne bougent pas.
Bénéfice = (prix de vente - prix d'achat) x quantité.

**Transaction et verrou.** La vente, la baisse du stock et la ligne d'historique réussissent ensemble
ou sont toutes annulées. Le verrou (`lockForUpdate`) fait attendre une deuxième vente du même produit.

**Test automatique.** Un petit programme qui utilise l'application et vérifie le résultat, par exemple :
« stock de 10, vente de 4, il doit rester 6 ». Les tests travaillent dans une base SQLite en mémoire,
jamais dans ta vraie base. Sur GitHub, ils se lancent tout seuls à chaque modification (dossier `.github/workflows`).
Si `php artisan test` affiche « could not find driver », ouvre `C:\xampp\php\php.ini`,
enlève le `;` devant `extension=pdo_sqlite` et recommence.

**Palette et variables CSS.** Chaque couleur a un nom et un rôle, par exemple `--mangue` pour vendre.
Toutes les pages utilisent ces noms : on change une ligne dans `palette.css` et toute l'application suit.
Le bleu nuit et le jaune mangue viennent du logo.

**PWA (application web installable).** Un site qui s'installe comme une application grâce à deux fichiers :
`manifest.json` (nom, icône) et `sw.js`, le *service worker*, qui garde des pages sur l'appareil.
Les navigateurs exigent https pour cela, par sécurité.

**Référence unique.** Chaque vente reçoit un numéro créé par l'appareil. Si elle est envoyée deux fois
à cause d'une coupure, le serveur reconnaît le numéro et ne la compte qu'une fois.

## En cas de problème

Remets le dossier copié à l'étape 1, puis réimporte ta sauvegarde `.sql` dans une base vide.
