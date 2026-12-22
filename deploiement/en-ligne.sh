#!/usr/bin/env bash
# Installe la boutique chez alwaysdata, ou la met à jour si elle y est déjà.
# À lancer dans le terminal web de l'hébergeur : bash boutique/deploiement/en-ligne.sh
set -euo pipefail

titre()  { printf '\n\033[1;34m%s\033[0m\n' "$1"; }
erreur() { printf '\n\033[1;31m%s\033[0m\n' "$1" >&2; exit 1; }

# demander VARIABLE "Question" "valeur proposée"
demander() {
    local reponse
    read -r -p "$2${3:+ [$3]} : " reponse
    printf -v "$1" '%s' "${reponse:-${3:-}}"
}

# Un mot de passe à choisir : caché à l'écran, tapé deux fois
nouveau_mot_de_passe() {
    local un deux
    while true; do
        read -r -s -p "$2 (10 caractères minimum) : " un; echo
        if [ "${#un}" -lt 10 ]; then echo "Trop court, recommence."; continue; fi
        read -r -s -p "Encore une fois : " deux; echo
        if [ "$un" = "$deux" ]; then break; fi
        echo "Les deux ne sont pas pareils, recommence."
    done
    printf -v "$1" '%s' "$un"
}

# Une ligne du fichier .env, avec les caractères spéciaux protégés
ligne() {
    local v=$2
    v=${v//\\/\\\\}; v=${v//\"/\\\"}; v=${v//\$/\\\$}
    printf '%s="%s"\n' "$1" "$v"
}

# "oui" si la base contient déjà les tables de la boutique
base() {
    H=$DB_HOST N=$DB_NOM U=$DB_COMPTE P=$DB_PASSE php -r '
        try {
            $b = new PDO("mysql:host=".getenv("H").";dbname=".getenv("N"), getenv("U"), getenv("P"), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            echo $b->query("SHOW TABLES LIKE \"produits\"")->fetch() ? "oui" : "non";
        } catch (Exception $e) { fwrite(STDERR, $e->getMessage()."\n"); exit(1); }'
}

installer() {
    titre "Installation de la boutique en ligne"
    echo "Appuie sur Entrée pour garder la valeur proposée entre crochets."
    demander COMPTE "Nom de ton compte alwaysdata" "${USER:-}"
    demander ADRESSE "Adresse du site" "https://$COMPTE.alwaysdata.net"
    [[ $ADRESSE == https://* ]] || erreur "L'adresse doit commencer par https://"
    ADRESSE=${ADRESSE%/}

    titre "Base de données (page Bases de données > MySQL)"
    demander DB_HOST "Serveur" "mysql-$COMPTE.alwaysdata.net"
    demander DB_NOM "Nom de la base" "${COMPTE}_boutique"
    demander DB_COMPTE "Utilisateur de la base" "$COMPTE"
    read -r -s -p "Mot de passe de cet utilisateur (il ne s'affiche pas) : " DB_PASSE; echo
    REMPLIE=$(base) || erreur "Connexion à la base refusée. Vérifie le nom, l'utilisateur et le mot de passe, puis relance."

    titre "Ta boutique"
    demander BOUTIQUE_ADRESSE "Adresse imprimée sur les tickets" "Brazzaville"
    demander BOUTIQUE_TELEPHONE "Téléphone imprimé sur les tickets" ""

    titre "Nouveaux mots de passe"
    echo "Le site sera visible par tout le monde : choisis des mots de passe jamais utilisés ailleurs."
    nouveau_mot_de_passe GERANT "Mot de passe du gérant"
    nouveau_mot_de_passe VENDEUR "Mot de passe du vendeur"

    EXEMPLES=n
    if [ "$REMPLIE" = non ]; then
        echo "La base est vide."
        demander EXEMPLES "Ajouter des produits d'exemple ? (o/n)" "n"
    fi

    # Seul ton compte peut lire ce fichier
    ( umask 077
      {
        ligne APP_NAME "Boutique de quartier"
        ligne APP_ENV production
        echo  "APP_KEY="
        ligne APP_DEBUG false
        ligne APP_URL "$ADRESSE"
        ligne APP_LOCALE fr
        ligne APP_FALLBACK_LOCALE fr
        ligne LOG_CHANNEL daily
        ligne LOG_LEVEL warning
        ligne DB_CONNECTION mysql
        ligne DB_HOST "$DB_HOST"
        ligne DB_DATABASE "$DB_NOM"
        ligne DB_USERNAME "$DB_COMPTE"
        ligne DB_PASSWORD "$DB_PASSE"
        ligne SESSION_DRIVER file
        ligne SESSION_SECURE_COOKIE true
        ligne CACHE_STORE file
        ligne QUEUE_CONNECTION sync
        ligne MAIL_MAILER log
        ligne DERRIERE_PROXY true
        ligne BOUTIQUE_ADRESSE "$BOUTIQUE_ADRESSE"
        ligne BOUTIQUE_TELEPHONE "$BOUTIQUE_TELEPHONE"
      } > .env )

    titre "Téléchargement des modules (une à deux minutes)"
    rm -f bootstrap/cache/*.php
    composer install --no-dev --optimize-autoloader --no-interaction --no-progress --quiet
    php artisan key:generate --force --quiet

    titre "Création des tables et des comptes"
    php artisan migrate --force
    # Donnés à la commande seulement : ils ne restent pas dans un fichier
    export GERANT_PASSWORD=$GERANT VENDEUR_PASSWORD=$VENDEUR
    if [[ $EXEMPLES == [oO]* ]]; then
        php artisan db:seed --force
        php artisan produits:photos
    else
        php artisan comptes:motdepasse
    fi
    unset GERANT_PASSWORD VENDEUR_PASSWORD

    php artisan optimize
    date > "$TEMOIN"

    titre "C'est installé : $ADRESSE"
    echo "Dernier réglage à vérifier dans Web > Sites : le répertoire racine doit être ${PWD#"$HOME"/}/public"
    echo "Gérant  : gerant@boutique.cg"
    echo "Vendeur : vendeur@boutique.cg"
}

mettre_a_jour() {
    titre "Mise à jour de la boutique"
    php artisan down --retry=60 || true
    trap 'php artisan up || true' EXIT   # le site revient même si une étape échoue
    git pull --ff-only
    composer install --no-dev --optimize-autoloader --no-interaction --no-progress --quiet
    php artisan migrate --force
    php artisan optimize:clear --quiet
    php artisan optimize
    titre "La boutique est à jour."
}

# Tout est dans une fonction : bash la lit en entier avant que « git pull » remplace ce fichier
principal() {
    cd "$(dirname "${BASH_SOURCE[0]}")/.."
    TEMOIN=storage/app/installation-terminee
    for outil in php composer git; do
        command -v "$outil" > /dev/null || erreur "« $outil » est introuvable sur ce serveur."
    done
    php -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' || erreur "Il faut PHP 8.2 ou plus : change-le dans Environnement > PHP."
    if [ -f "$TEMOIN" ]; then mettre_a_jour; else installer; fi
    exit
}

principal "$@"
