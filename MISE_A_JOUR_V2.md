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

Puis lance l'application : `php artisan serve`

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
| Aucun test | 20 tests automatiques : `php artisan test` |

### Bugs corrigés

- Après une erreur, la vente en cours pouvait se vider si une ligne avait été retirée.
- Deux personnes qui modifiaient le stock en même temps pouvaient s'écraser l'une l'autre.
- Certains messages d'erreur (horaires des fournisseurs) ne s'affichaient pas dans la bonne langue.
- Une adresse mal écrite, comme `/produits?q[]=a`, faisait planter la page.
- `.env.example` ne correspondait pas au guide : une installation neuve ne marchait pas avec MySQL.
- Des fichiers temporaires et des sessions de connexion étaient publiés sur GitHub.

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

## En cas de problème

Remets le dossier copié à l'étape 1, puis réimporte ta sauvegarde `.sql` dans une base vide.
