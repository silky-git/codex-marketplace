#!/usr/bin/env bash

set -e

role=${CONTAINER_ROLE:-app}
env=${APP_ENV:-production}

# if [ "$env" != "local" ]; then
    echo "Caching configuration..."
    (cd /app && php artisan config:cache && php artisan view:cache && php artisan route:cache && php artisan event:cache)
# fi

if [ "$role" = "app" ]; then

    echo "Running the server..."
    php /app/artisan serve --host=0.0.0.0 --port=80

elif [ "$role" = "queue" ]; then

    echo "Running the queue..."
    php /app/artisan queue:work --verbose --tries=3 --timeout=90

elif [ "$role" = "scheduler" ]; then

    echo "Running the schedule..."
    while [ true ]
    do
      php /app/artisan schedule:run --verbose --no-interaction &
      sleep 60
    done

elif [ "$role" = "websocket" ]; then

    echo "Running the websocket server..."
    php /app/artisan websocket:serve

else
    echo "Could not match the container role \"$role\""
    exit 1
fi
