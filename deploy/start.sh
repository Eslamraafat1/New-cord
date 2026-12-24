#!/bin/sh
# Container entrypoint for the Vercel deployment.
#
# When no external database is configured (DB_HOST unset), the app runs in
# demo mode on a bundled SQLite copy of the public site content (no contact
# submissions, leads, users or CVs are included). Writes go to /tmp and are
# discarded with the container, and mail is written to the log instead of
# being sent. Setting DB_HOST (plus the other DB_* variables) in Vercel
# switches the app back to the real MySQL database automatically.
set -e

if [ -z "${DB_HOST:-}" ]; then
    cp /app/database/cord-demo.sqlite /tmp/cord-demo.sqlite
    export DB_CONNECTION=sqlite
    export DB_DATABASE=/tmp/cord-demo.sqlite
    export MAIL_MAILER="${MAIL_MAILER:-log}"
fi

# A missing APP_KEY would make every request fail; generate one per container.
if [ -z "${APP_KEY:-}" ]; then
    APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
    export APP_KEY
fi

# The container is only reachable through Vercel's edge, which terminates TLS:
# trust its forwarded headers so generated URLs use https.
export TRUSTED_PROXIES="${TRUSTED_PROXIES:-*}"

exec frankenphp run --config /etc/frankenphp/Caddyfile
