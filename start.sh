#!/bin/sh
set -e

# The posts live in one SQLite file on the volume, created on the first start.
touch "$DB_DATABASE"
php artisan migrate --force
exec php -S 0.0.0.0:8000 -t public
