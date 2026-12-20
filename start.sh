#!/bin/sh
set -e

# Tokens only live for an hour, so a new secret on every start is fine when none is given.
export JWT_SECRET="${JWT_SECRET:-$(head -c 32 /dev/urandom | base64)}"

php artisan migrate --force
exec php -S 0.0.0.0:8000 -t public
