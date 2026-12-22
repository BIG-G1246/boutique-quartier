<?php

return [
    // Mots de passe des deux comptes de départ (lus par db:seed et comptes:motdepasse)
    'gerant_password'  => env('GERANT_PASSWORD'),
    'vendeur_password' => env('VENDEUR_PASSWORD'),

    // Vrai chez un hébergeur qui reçoit les visites en https, puis les transmet à Laravel en http
    'derriere_proxy' => (bool) env('DERRIERE_PROXY', false),

    // Imprimés sur le ticket de vente (laisser vide pour ne pas les afficher)
    'adresse'   => env('BOUTIQUE_ADRESSE'),
    'telephone' => env('BOUTIQUE_TELEPHONE'),
];
