<?php

return [
    // Mots de passe des deux comptes de départ (lus par db:seed et comptes:motdepasse)
    'gerant_password'  => env('GERANT_PASSWORD'),
    'vendeur_password' => env('VENDEUR_PASSWORD'),

    // Imprimés sur le ticket de vente (laisser vide pour ne pas les afficher)
    'adresse'   => env('BOUTIQUE_ADRESSE'),
    'telephone' => env('BOUTIQUE_TELEPHONE'),
];
