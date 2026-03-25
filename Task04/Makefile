\
    .PHONY: install

    install:
    	composer install
    	@if [ ! -f .env ]; then cp .env.example .env; fi
    	@touch database/database.sqlite
    	@php -r '$env = file_get_contents(".env"); $db = getcwd() . "/database/database.sqlite"; \
    	$replacements = [ \
    		"/^APP_ENV=.*/m" => "APP_ENV=local", \
    		"/^APP_URL=.*/m" => "APP_URL=http://localhost:8000", \
    		"/^DB_CONNECTION=.*/m" => "DB_CONNECTION=sqlite", \
    		"/^DB_DATABASE=.*/m" => "DB_DATABASE=" . $db, \
    		"/^DB_HOST=.*/m" => "DB_HOST=127.0.0.1", \
    		"/^DB_PORT=.*/m" => "DB_PORT=3306", \
    		"/^DB_USERNAME=.*/m" => "DB_USERNAME=null", \
    		"/^DB_PASSWORD=.*/m" => "DB_PASSWORD=null" \
    	]; \
    	foreach ($replacements as $pattern => $replacement) { $env = preg_replace($pattern, $replacement, $env); } \
    	file_put_contents(".env", $env);'
    	@php artisan key:generate
    	@php artisan migrate --force
