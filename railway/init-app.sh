#!/usr/bin/env bash

set -e

cd "$(dirname "$0")/.."

php artisan migrate --force
php artisan db:seed --force
php artisan optimize
