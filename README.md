php artisan migrate --path=database/migrations/control

php artisan migrate --database=tenant --path=database/migrations/tenant

# Migrate control DB
php artisan migrate --path=database/migrations/control

# Rollback control DB
php artisan migrate:rollback --path=database/migrations/control

# Refresh control DB
php artisan migrate:refresh --path=database/migrations/control