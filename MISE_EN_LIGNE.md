# Mettre la boutique en ligne

Une fois en ligne, le site et l'application du téléphone marchent partout, même quand ton PC est éteint.
Compte environ 30 minutes.

## Pourquoi alwaysdata et pas InfinityFree ?

InfinityFree demande à chaque visiteur de prouver qu'il est un navigateur, avec un petit calcul en JavaScript.
Une application Flutter n'est pas un navigateur : elle serait bloquée. alwaysdata n'a pas ce contrôle,
fournit le https, et donne un vrai terminal, utile pour Laravel.

L'offre gratuite d'alwaysdata suffit pour une démonstration ou une soutenance, avec deux règles à respecter :
- **pas d'usage commercial** : pour une vraie boutique ou pour vendre le projet, il faut une offre payante ;
- **se connecter à l'administration au moins une fois tous les 120 jours**, sinon le site est suspendu
  (il revient dès que tu te connectes).

## 1. Créer le compte

1. Ouvre https://www.alwaysdata.com et crée un compte **gratuit**.
2. Choisis bien le nom du compte : ton site s'appellera `https://NOM.alwaysdata.net`.

Dans la suite, remplace `NOM` par ce nom.

## 2. Créer la base de données

1. Dans l'administration, ouvre **Bases de données > MySQL**.
2. Crée une base `NOM_boutique`.
3. Vérifie que l'utilisateur a tous les droits sur cette base, et note son mot de passe.

## 3. Envoyer tes données (si tu veux garder tes produits, clients et ventes)

1. Sur ton PC, dans http://localhost/phpmyadmin : clique sur ta base `boutique`, puis **Exporter**.
2. Ouvre https://phpmyadmin.alwaysdata.com, connecte-toi avec l'utilisateur de la base,
   clique sur `NOM_boutique`, puis **Importer**, et choisis ton fichier `.sql`.

Tu veux repartir de zéro ? Saute cette étape : le script peut ajouter des produits d'exemple.

## 4. Installer

1. Dans **Environnement > PHP**, choisis PHP 8.3 ou plus récent.
2. Dans **Accès distant > SSH**, vérifie que la connexion par mot de passe est autorisée.
3. Ouvre https://ssh-NOM.alwaysdata.net : c'est le terminal du serveur, dans ton navigateur.
4. Tape ces deux lignes :

```
git clone https://github.com/BIG-G1246/boutique-quartier.git boutique
bash boutique/deploiement/en-ligne.sh
```

Le script pose quelques questions. Appuie sur Entrée pour garder la réponse proposée.
Les mots de passe ne s'affichent pas quand tu les tapes : c'est normal.

Il te demande de **nouveaux mots de passe** pour le gérant et le vendeur. C'est obligatoire : les anciens
ont été visibles, sous forme chiffrée, dans l'historique public de GitHub.

En cas d'erreur, corrige et relance la deuxième ligne. Rien n'est perdu.

## 5. Brancher l'adresse

Dans **Web > Sites**, modifie le site `NOM.alwaysdata.net` :
- type : **PHP** ;
- répertoire racine : `boutique/public` (surtout pas `boutique` seul : le fichier `.env` serait exposé) ;
- onglet SSL : coche **Forcer le HTTPS**.

Ouvre `https://NOM.alwaysdata.net`. Vérifie aussi que `https://NOM.alwaysdata.net/.env` affiche « page introuvable ».

Le site renvoie aussi tout seul les visites `http` vers `https`. Relis enfin les liens **Confidentialité** et
**Conditions générales**, en bas de l'accueil : ils reprennent l'adresse et le téléphone écrits dans **Ma boutique**.

Pour que Google trouve le site plus vite, tu peux donner `https://NOM.alwaysdata.net/sitemap.xml` à Google Search Console.

## 6. Le téléphone

Dans l'application, écris `NOM.alwaysdata.net` comme adresse, puis l'e-mail et le nouveau mot de passe.
Le PC et le Wi-Fi de la boutique ne sont plus nécessaires.

## Les photos

Les photos fournies avec le projet arrivent toutes seules. Si tu en as ajouté d'autres sur ton PC, copie avec FileZilla
les dossiers `public/photos/produits` et `public/photos/clients` au même endroit sur le serveur
(hôte `ftp-NOM.alwaysdata.net`).

## Mettre à jour plus tard

Après chaque pull request fusionnée, ouvre le terminal du serveur et tape :

```
bash boutique/deploiement/en-ligne.sh
```

Le script voit que la boutique est déjà installée. Il fait les choses dans cet ordre :

1. il met le site en pause et copie la base dans `~/sauvegardes-boutique` (les 10 dernières copies sont gardées) ;
2. il prend la nouvelle version et complète la base ;
3. il vérifie que le site répond.

Si une étape échoue, il remet tout seul l'ancienne version et l'ancienne base. Le site remarche comme avant.

## Attention : le PC et le site sont deux boutiques séparées

Une vente faite sur le PC n'apparaît pas en ligne, et l'inverse non plus : chacun a sa base.
Une fois en ligne, travaille toujours sur `https://NOM.alwaysdata.net`, aussi depuis le PC.
Garde la version du PC pour essayer des changements. Fais un export de la base en ligne de temps en temps.

## Comprendre (utile devant un jury)

**Hébergeur.** Un ordinateur allumé jour et nuit, relié à Internet, qui remplace ton PC avec XAMPP.

**`public` comme racine.** Seul ce dossier est visible depuis Internet. Le code, les mots de passe du fichier `.env`
et les journaux sont un niveau au-dessus, donc inaccessibles.

**HTTPS.** Tout ce qui circule entre le téléphone et le serveur est chiffré, y compris les mots de passe.

**`APP_DEBUG=false`.** En cas d'erreur, le visiteur voit une page simple, sans détails sur le code ou la base.

**Essais limités.** Cinq essais de connexion par minute depuis un appareil, et trente par heure pour un même compte.
Deviner un mot de passe devient trop long.

**Proxy.** Chez l'hébergeur, un premier serveur reçoit le visiteur en https, puis parle à Laravel en http.
`DERRIERE_PROXY=true` dit à Laravel de lui faire confiance pour connaître le https et la vraie adresse du visiteur.
