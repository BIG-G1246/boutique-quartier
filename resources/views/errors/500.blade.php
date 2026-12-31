@include('errors.panne', ['titre' => 'La boutique a un problème', 'textes' => [
    'Vos données sont gardées. Réessayez dans un instant.',
    config('boutique.pc')
        ? 'Si cela continue, arrêtez la boutique avec sa petite fenêtre, puis rouvrez-la.'
        : 'Si vous venez de copier une nouvelle version, la base n\'est peut-être pas à jour : lancez « php artisan migrate ».',
]])
