#!/bin/sh
set -e

# Wait for MySQL to accept connections (compose healthcheck already does, but keep for `docker run` without compose)
if [ "$DB_CONNECTION" = "mysql" ] || [ "$DB_CONNECTION" = "mariadb" ]; then
  DB_HOST="${DB_HOST:-mysql}"
  DB_PORT="${DB_PORT:-3306}"
  DB_USERNAME="${DB_USERNAME:-laravel}"
  DB_PASSWORD="${DB_PASSWORD:-laravel}"
  echo "Waiting for MySQL at ${DB_HOST}:${DB_PORT} ..."
  DB_CONNECTED=0
  for i in $(seq 1 30); do
    if php -r "
      \$host = getenv('DB_HOST') ?: '${DB_HOST}';
      \$port = getenv('DB_PORT') ?: '${DB_PORT}';
      \$user = getenv('DB_USERNAME') ?: '${DB_USERNAME}';
      \$pass = getenv('DB_PASSWORD') ?: '${DB_PASSWORD}';
      try {
        \$pdo = new PDO(\"mysql:host={\$host};port={\$port}\", \$user, \$pass);
        exit(0);
      } catch (Throwable \$e) { exit(1); }
    " 2>/dev/null; then
      echo "MySQL reachable."
      DB_CONNECTED=1
      break
    fi
    echo "  retry $i/30 ..."
    sleep 2
  done
  if [ "$DB_CONNECTED" -ne 1 ]; then
    echo "Error: MySQL unreachable at ${DB_HOST}:${DB_PORT} after 60 seconds." >&2
    exit 1
  fi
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
