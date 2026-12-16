#!/bin/sh
sed -i "s/80/${PORT:-80}/g" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground