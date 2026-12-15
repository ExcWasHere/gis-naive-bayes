#!/bin/sh
set -e

cd /var/www/html

php artisan package:discover --ansi
php artisan migrate --force
php artisan db:seed --force

exec apache2-foreground
