# Boutique de quartier : gestion commerciale, stocks et crédits clients

Application web (Laravel, architecture MVC) destinée aux boutiques de quartier
du Congo-Brazzaville : suivi du stock, ventes au comptant et à crédit,
dettes des clients, fournisseurs et rapports. Disponible en français et en lingala.

Auteur : BAZIMBAKANA NDOUNDOU Gervely Dieuveil · Projet de soutenance · IBanT, 2026

## Fonctionnalités

- Connexion sécurisée, deux profils : **gérant** (tout) et **vendeur** (ventes, paiements, consultation)
- Produits : catégories, prix en FCFA, stock, seuil d'alerte, photos, archivage et restauration
- Ventes au comptant ou à crédit, stock mis à jour automatiquement, historique filtrable
- Clients : fiche, achats du mois, dette, paiements partiels (espèces, MTN MoMo, Airtel Money)
- Fournisseurs : contacts, horaires d'ouverture, produits fournis, produits à réapprovisionner
- Tableau de bord et rapports imprimables par période
- Interface Bootstrap, utilisable sur téléphone, menu à gauche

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
   puis renseigner `GERANT_PASSWORD` et `VENDEUR_PASSWORD`.
4. Créer les tables et les données de base :
   ```
   php artisan migrate --seed
   php artisan db:seed --class=DemoSeeder
   php artisan produits:photos
   ```
5. Lancer : `php artisan serve`, puis ouvrir http://127.0.0.1:8000

Variante : importer `sql/boutique.sql` dans phpMyAdmin à la place de l'étape 4.

## Comptes de test

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Gérant | gerant@boutique.cg | valeur de `GERANT_PASSWORD` dans `.env` |
| Vendeur | vendeur@boutique.cg | valeur de `VENDEUR_PASSWORD` dans `.env` |

## Sécurité

Requêtes protégées contre l'injection SQL (Eloquent), échappement automatique des
sorties (Blade), jetons CSRF, mots de passe hachés, accès contrôlé par rôle,
essais de connexion limités, fichiers envoyés vérifiés (type réel, taille, nom aléatoire),
transactions pour les ventes et les paiements.

## Limites et améliorations prévues

Une seule boutique par compte, une unité de vente par produit, pas de paiement
Mobile Money automatique, pas de calcul du bénéfice (prix d'achat non enregistré).

## Répartition du travail

BAZIMBAKANA NDOUNDOU Gervely Dieuveil : Conception et développement de l'application