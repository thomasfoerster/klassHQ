fresh-seed:
	php artisan migrate:fresh --seed
	php artisan migrate:fresh --seed --env=testing
