# Boutique de quartier : gestion commerciale, stocks et crédits clients

Application web (Laravel, architecture MVC) destinée aux boutiques de quartier
du Congo-Brazzaville : suivi du stock, ventes au comptant et à crédit,
dettes des clients, fournisseurs et rapports. Disponible en français et en lingala.

Auteur : BAZIMBAKANA NDOUNDOU Gervely Dieuveil · Projet de soutenance · IBanT, 2026

## Fonctionnalités

- Connexion sécurisée, deux profils : **gérant** (tout) et **vendeur** (ventes, paiements, consultation)
- Produits : catégories, prix d'achat et de vente en FCFA, stock, seuil d'alerte, photos, archivage et restauration
- Historique du stock : réapprovisionnements, pertes, inventaires et ventes, avec la date et l'auteur
- Bénéfice du mois, par période et par produit (visible par le gérant seulement)
- Ventes au comptant ou à crédit, stock mis à jour automatiquement, historique filtrable
- Clients : fiche, achats du mois, dette, paiements partiels (espèces, MTN MoMo, Airtel Money)
- Fournisseurs : contacts, horaires d'ouverture, produits fournis, produits à réapprovisionner
- Tableau de bord et rapports imprimables par période
- Ticket de vente à imprimer, avec l'adresse et le téléphone de la boutique (`BOUTIQUE_ADRESSE`, `BOUTIQUE_TELEPHONE` dans `.env`)
- Vente hors ligne : gardée sur l'appareil, envoyée au retour du réseau
- Palette de couleurs propre à la boutique (`public/css/palette.css`), menu repliable, version téléphone installable

## Installation

Prérequis : PHP 8.2, Composer, MySQL (XAMPP convient).

1. Démarrer MySQL, puis créer une base vide `boutique` (utf8mb4_unicode_ci) dans phpMyAdmin.
2. Dans le dossier du projet :
   ```
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
3. Dans `.env`, vérifier `DB_DATABASE=boutique`, `DB_USERNAME=root`, `DB_PASSWORD=`
   puis renseigner `GERANT_PASSWORD` et `VENDEUR_PASSWORD` (8 caractères minimum).
4. Créer les tables et les données de base :
   ```
   php artisan migrate --seed
   php artisan db:seed --class=DemoSeeder
   php artisan produits:photos
   ```
5. Lancer : `php artisan serve`, puis ouvrir http://127.0.0.1:8000

Variante : importer `sql/boutique.sql` dans phpMyAdmin à la place de l'étape 4,
puis lancer `php artisan comptes:motdepasse`.

## Application mobile (dossier `mobile/`)

Application Android écrite avec Flutter, reliée au site par l'API de `routes/api.php` (jetons Laravel Sanctum) :
vente, ticket, ventes hors ligne, clients et dettes, chiffres du gérant.
GitHub Actions fabrique le fichier APK à chaque modification. Installation : voir `MISE_A_JOUR_V2.md`.
Pour la modifier : installer Flutter 3.50, puis `flutter pub get`, `flutter test` et `flutter run` dans `mobile/`.

## Mise en ligne

Voir `MISE_EN_LIGNE.md` : un script installe la boutique chez un hébergeur, puis la met à jour.

## Comptes de test

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Gérant | gerant@boutique.cg | valeur de `GERANT_PASSWORD` dans `.env` |
| Vendeur | vendeur@boutique.cg | valeur de `VENDEUR_PASSWORD` dans `.env` |

Mot de passe oublié : changer les deux valeurs dans `.env`, puis lancer `php artisan comptes:motdepasse`.

## Tests automatiques

`php artisan test` vérifie en quelques secondes les ventes, le stock, le bénéfice, les dettes
et les droits d'accès. Les tests utilisent une base temporaire : les vraies données ne sont pas touchées.

## Sécurité

Requêtes protégées contre l'injection SQL (Eloquent), échappement automatique des
sorties (Blade), jetons CSRF, mots de passe hachés, accès contrôlé par rôle,
essais de connexion limités, fichiers envoyés vérifiés (type réel, taille, nom aléatoire),
transactions pour les ventes et les paiements.

## Limites et améliorations prévues

Une seule boutique par compte, une unité de vente par produit, pas de paiement
Mobile Money automatique, pas d'annulation d'une vente enregistrée. Le bénéfice utilise le
dernier prix d'achat connu au moment de la vente ; les pertes de stock n'en sont pas déduites.

## Répartition du travail

BAZIMBAKANA NDOUNDOU Gervely Dieuveil : Conception et développement de l'application