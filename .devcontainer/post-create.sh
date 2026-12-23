#!/usr/bin/env bash
set -euo pipefail

if [[ ! -f .env ]]; then
    cp .env.example .env
fi

git lfs install

if grep -q '^DB_PASSWORD=replace-with-local-database-password$' .env; then
    sed -i 's/^DB_PASSWORD=.*/DB_PASSWORD=local-dev-password/' .env
fi

composer install --no-interaction --prefer-dist
npm ci

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate
fi

php artisan migrate --force
