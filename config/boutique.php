<?php

return [
    // Mots de passe des deux comptes de départ (lus par db:seed et comptes:motdepasse)
    'gerant_password'  => env('GERANT_PASSWORD'),
    'vendeur_password' => env('VENDEUR_PASSWORD'),

    // Vrai chez un hébergeur qui reçoit les visites en https, puis les transmet à Laravel en http
    'derriere_proxy' => (bool) env('DERRIERE_PROXY', false),

    // Imprimés sur le ticket (vide : pas affiché). Le gérant peut les changer dans « Ma boutique ».
    'adresse'   => env('BOUTIQUE_ADRESSE'),
    'telephone' => env('BOUTIQUE_TELEPHONE'),
    'horaires'  => env('BOUTIQUE_HORAIRES'),
    'message'   => env('BOUTIQUE_MESSAGE'),

    // Vrai quand la boutique a été installée avec le Setup Windows (dossier windows/)
    'pc' => (bool) env('BOUTIQUE_PC', false),

    // Dossier des photos. Avec le Setup, elles sont rangées avec les données et servies par windows/routeur.php.
    'photos' => env('BOUTIQUE_PHOTOS') ?: public_path('photos'),

    // Fichier d'installation pour Windows, proposé sur la page d'accueil
    'setup' => env('BOUTIQUE_SETUP', 'https://github.com/BIG-G1246/boutique-quartier/releases/download/application-pc/Boutique-de-quartier-Setup.exe'),

    // Fichier d'installation de l'application Android, proposé sur la page d'accueil
    'apk' => env('BOUTIQUE_APK', 'https://github.com/BIG-G1246/boutique-quartier/releases/download/application-mobile/Boutique-de-quartier.apk'),
];
