<?php

// Le petit serveur de PHP passe ici à chaque visite : une image ou un style est envoyé tel quel,
// tout le reste est confié à Laravel.
$chemin = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

// Les photos sont rangées avec les données de la personne, hors du dossier du programme :
// une mise à jour ou une désinstallation ne les efface pas.
if (preg_match('#^/photos/(produits|clients)/([^/\\\\:]+\.(jpe?g|png|webp))$#i', $chemin, $p)) {
    $photo = getenv('BOUTIQUE_PHOTOS') . "/{$p[1]}/{$p[2]}";
    if (is_file($photo)) {
        $type = ['png' => 'png', 'webp' => 'webp'][strtolower($p[3])] ?? 'jpeg';
        header("Content-Type: image/{$type}");
        header('Content-Length: ' . filesize($photo));
        header('Cache-Control: private, max-age=31536000');   // chaque photo a un nom unique
        readfile($photo);
    } else {
        http_response_code(404);
    }

    return true;
}

if ($chemin !== '/' && is_file(getcwd() . $chemin)) {
    return false;
}

require_once getcwd() . '/index.php';
