#!/bin/bash

ENVIRONMENT="${1:-dev}"

fixPermissions() {
        echo "== Fix permissions of dirs =="

        chmod -R 750 ./

        chmod o+x ./
        chmod -R o+rX ./public

        find ./storage -type d -exec chmod 775 {} +
        find ./storage -type f -exec chmod 664 {} +
        chmod -R 775 ./bootstrap/cache

        chmod 775 ./database
        chmod -R 664 ./database/database.sqlite
}

update() {
        echo "== Pull the latest changes on the $ENVIRONMENT branch =="
        git reset --hard -q
        git pull -q

        echo "== Get new composer/node packages =="
        composer i -q --no-interaction --prefer-dist --optimize-autoloader
        npm i --quiet

        echo "== Update the node (TailwindCSS) build =="
        npx vp build --logLevel error

        echo "== Run the db migration =="
        php artisan migrate

        fixPermissions
        return 0
}

if [[ "$ENVIRONMENT" == "dev" ]]; then
        cd "/var/www/waterdefender/develop"
        echo "== Dev! =="
        update
        exit 0
elif [[ "$ENVIRONMENT" == "prod" ]]; then
        cd "/var/www/waterdefender/main"
        echo "== Prod! =="
        update
        exit 0
else
        echo "No environment called $ENVIRONMENT"
        exit 1
fi

exit 1