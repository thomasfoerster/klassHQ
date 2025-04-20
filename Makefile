fresh-seed:
	php artisan migrate:fresh --seed
	php artisan migrate:fresh --seed --env=testing

cache-clear:
	php artisan cache:clear
	php artisan config:clear
	php artisan route:clear
	php artisan view:clear
