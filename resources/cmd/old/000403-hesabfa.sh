

composer update
php artisan hesabfa:publish

#goto config/hesabfa.php and config auth

#execute sql changes ...

php artisan hesabfa:sync
php artisan hesabfa:sethook

php artisan hesabfa:upgrade
