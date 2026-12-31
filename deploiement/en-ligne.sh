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
    AVANT=$(git rev-parse HEAD)
    COPIE=""
    php artisan down --retry=60 --render="errors::503" || true
    trap revenir EXIT   # si une étape échoue, tout redevient comme avant

    echo "Sauvegarde de la base..."
    sauvegarder_base
    git pull --ff-only
    composer install --no-dev --optimize-autoloader --no-interaction --no-progress --quiet
    php artisan optimize:clear --quiet
    BASE_TOUCHEE=oui
    php artisan migrate --force
    php artisan optimize
    php artisan up
    verifier_site
    trap - EXIT
    rm -f "$ACCES"
    titre "La boutique est à jour."
    echo "Sauvegarde gardée : $COPIE"
}

# Une valeur du fichier .env, lue par Laravel lui-même
reglage() { php -r 'require "vendor/autoload.php"; echo Dotenv\Dotenv::createArrayBacked(getcwd())->load()[$argv[1]] ?? "";' "$1"; }

# Écrit le mot de passe dans un fichier privé : il n'apparaît pas dans la liste des programmes
acces_mysql() {
    ACCES=$(mktemp)
    chmod 600 "$ACCES"
    local passe
    passe=$(reglage DB_PASSWORD)
    passe=${passe//\\/\\\\}; passe=${passe//\"/\\\"}
    printf '[client]\nhost="%s"\nuser="%s"\npassword="%s"\n' "$(reglage DB_HOST)" "$(reglage DB_USERNAME)" "$passe" > "$ACCES"
    BASE_NOM=$(reglage DB_DATABASE)
}

sauvegarder_base() {
    local dossier=$HOME/sauvegardes-boutique
    mkdir -p "$dossier"
    chmod 700 "$dossier"
    acces_mysql
    local fichier
    fichier=$dossier/boutique-$(date +%Y-%m-%d-%H%M%S).sql
    mysqldump --defaults-extra-file="$ACCES" --single-transaction --no-tablespaces "$BASE_NOM" > "$fichier"
    # Dernière ligne écrite par mysqldump : sans elle, la copie est incomplète
    tail -n 1 "$fichier" | grep -q "Dump completed" || erreur "La sauvegarde est incomplète : mise à jour arrêtée."
    COPIE=$fichier
    # Les dix dernières suffisent
    find "$dossier" -name 'boutique-*.sql' | sort -r | tail -n +11 | while read -r vieux; do rm -f "$vieux"; done
}

verifier_site() {
    local adresse
    adresse=$(reglage APP_URL)
    curl -fsS --max-time 30 -o /dev/null "$adresse/up" && curl -fsS --max-time 30 -o /dev/null "$adresse/connexion" \
        || { echo "Le site ne répond pas bien après la mise à jour."; return 1; }
}

# Remet l'ancien code et l'ancienne base
revenir() {
    trap - EXIT
    set +e
    printf '\n\033[1;31mLa mise à jour a échoué : retour à la version précédente.\033[0m\n' >&2
    php artisan down --retry=60 --render="errors::503" 2> /dev/null
    local bon=oui
    if [ "$(git rev-parse HEAD)" != "$AVANT" ]; then
        # --keep refuse d'effacer un fichier modifié à la main
        git reset --quiet --keep "$AVANT" || bon=non
        composer install --no-dev --optimize-autoloader --no-interaction --no-progress --quiet || bon=non
    fi
    if [ -n "${BASE_TOUCHEE:-}" ]; then
        # Vide la base avant, sinon les tables ajoutées par la nouvelle version resteraient
        php artisan db:wipe --force --quiet && mysql --defaults-extra-file="$ACCES" "$BASE_NOM" < "$COPIE" || bon=non
    fi
    php artisan optimize:clear --quiet
    php artisan optimize --quiet || bon=non
    if [ "$bon" = oui ]; then
        php artisan up
        echo "La boutique marche comme avant, sans perte. Garde le message d'erreur ci-dessus pour le montrer." >&2
    else
        echo "Le retour n'est pas complet : le site reste en pause." >&2
        if [ -n "$COPIE" ]; then echo "Ta base est gardée dans $COPIE" >&2; fi
    fi
    rm -f "${ACCES:-}"
    exit 1
}

# Tout est dans une fonction : bash la lit en entier avant que « git pull » remplace ce fichier
principal() {
    cd "$(dirname "${BASH_SOURCE[0]}")/.."
    TEMOIN=storage/app/installation-terminee
    for outil in php composer git curl mysql mysqldump; do
        command -v "$outil" > /dev/null || erreur "« $outil » est introuvable sur ce serveur."
    done
    php -r 'exit(PHP_VERSION_ID >= 80200 ? 0 : 1);' || erreur "Il faut PHP 8.2 ou plus : change-le dans Environnement > PHP."
    if [ -f "$TEMOIN" ]; then mettre_a_jour; else installer; fi
    exit
}

principal "$@"
