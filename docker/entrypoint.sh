#!/bin/sh
set -e

# Wait for MySQL to accept connections (compose healthcheck already does, but keep for `docker run` without compose)
if [ "$DB_CONNECTION" = "mysql" ] || [ "$DB_CONNECTION" = "mariadb" ]; then
  echo "Waiting for MySQL at ${DB_HOST:-mysql}:${DB_PORT:-3306} ..."
  for i in $(seq 1 30); do
    if php -r "
      try {
        \$pdo = new PDO('mysql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));
        exit(0);
      } catch (Throwable \$e) { exit(1); }
    " 2>/dev/null; then
      echo "MySQL reachable."
      break
    fi
    echo "  retry $i/30 ..."
    sleep 2
  done
fi

# Storage link & perms (idempotent)
php artisan storage:link 2>/dev/null || true
mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache 2>/dev/null || true
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

# Migrations — --force required when APP_ENV=production
if [ "${SKIP_MIGRATIONS:-false}" != "true" ]; then
  echo "Running migrations ..."
  php artisan migrate --force
fi

# Cache (only in production; skip if APP_ENV != production to keep dev fast)
if [ "${APP_ENV}" = "production" ]; then
  php artisan config:cache 2>/dev/null || true
  php artisan route:cache 2>/dev/null || true
  php artisan view:cache 2>/dev/null || true
fi

# Hand off to CMD (php artisan serve ... by default)
exec "$@"
