<?php

// Le petit serveur de PHP passe ici à chaque visite : une image ou un style est envoyé tel quel,
// tout le reste est confié à Laravel.
$chemin = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

if ($chemin !== '/' && is_file(getcwd() . $chemin)) {
    return false;
}

require_once getcwd() . '/index.php';
