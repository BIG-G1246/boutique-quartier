# Les notifications de la boutique

| Où | La cloche | La notification à l'écran |
|---|---|---|
| PC avec le Setup | En haut à droite | Notification Windows, tant que la petite fenêtre « Boutique de quartier » est ouverte |
| Application Android | En haut à droite | Tout de suite si l'application est ouverte, sinon environ toutes les 15 minutes |
| Navigateur, boutique en ligne | En haut à droite | Après un clic sur **Activer les notifications**, tant que la page est ouverte |

Un produit est signalé quand son stock atteint le **seuil d'alerte** de sa fiche, puis une deuxième fois quand il est épuisé.
Il n'est pas répété. S'il est réapprovisionné puis baisse encore, il est signalé de nouveau.

Le téléphone doit pouvoir joindre la boutique : même Wi-Fi que le PC et PC allumé, ou boutique en ligne.
Certains téléphones (Tecno, Infinix, Xiaomi...) endorment les applications : dans les réglages de la batterie,
autorise « Boutique » à fonctionner en arrière-plan.

## Nouvelle version

Le programme du PC et l'application comparent leur numéro à celui publié sur GitHub (Internet nécessaire).
S'il y a plus récent, une notification s'affiche et la cloche montre **Télécharger**.
Sur le PC : télécharge, arrête la boutique, ouvre le fichier. Les données restent.

La première fois, il faut installer soi-même cette version : les anciennes ne savent pas encore chercher les mises à jour.

## La clé de signature Android (à faire une seule fois)

Android accepte une mise à jour seulement si elle est signée avec la même clé que l'application installée.
Cette clé est secrète : elle n'est pas dans le code, mais dans un « secret » de GitHub.

1. Ouvre https://github.com/BIG-G1246/boutique-quartier/settings/secrets/actions/new
2. **Name** : `CLE_ANDROID`
3. **Secret** : colle tout le contenu du fichier de la clé, puis clique sur **Add secret**.

Garde une copie de la clé. Si elle est perdue, chaque téléphone devra désinstaller puis réinstaller l'application.
Sans ce secret, l'application est fabriquée avec une clé de test et n'annonce pas de nouvelle version.

**Au premier passage à la vraie clé**, il faut désinstaller l'ancienne application du téléphone, puis installer la nouvelle.
Avant, vérifie qu'aucune vente n'est en attente d'envoi : elles seraient perdues.

## Comprendre (utile devant un jury)

- **Interroger régulièrement (polling) :** la page, le programme du PC et le téléphone demandent « quels produits sont bas ? »
  à intervalles réguliers. C'est plus simple qu'un service d'envoi comme Firebase, et cela marche sans Internet dans la boutique.
- **Service worker :** le petit programme que le navigateur garde pour le hors ligne sait aussi afficher une notification.
- **NotifyIcon :** l'outil de Windows utilisé par `Boutique.exe` pour montrer une notification.
- **WorkManager :** l'outil d'Android qui réveille une application fermée, au plus toutes les 15 minutes.
- **Adresse signée :** la page interroge une adresse que Laravel a signée et qui expire. Elle ne prolonge pas la connexion.

Fichiers : `app/Services/Alertes.php`, `public/js/app.js` (Cloche), `windows/Boutique.cs` (Surveillant), `mobile/lib/alertes.dart`.
