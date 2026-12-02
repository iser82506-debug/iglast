#!/bin/sh
set -eu

# Render injects PORT at runtime; fall back to 10000 locally.
PORT="${PORT:-10000}"

case "$PORT" in
  ''|*[!0-9]*) echo "PORT must be numeric" >&2; exit 1 ;;
esac

# Bind to all interfaces on the requested port.
printf 'Listen 0.0.0.0:%s\n' "$PORT" > /etc/apache2/ports.conf
sed -i "s|<VirtualHost \*:80>|<VirtualHost *:${PORT}>|" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
