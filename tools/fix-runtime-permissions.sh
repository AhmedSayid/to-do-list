#!/bin/bash
# Run as root after deployment. Never apply blanket permissions to the app.
set -euo pipefail
app=/home/elhawy/web/to-do.motogate-eg.com/public_html
test -f "$app/artisan"
test -f "$app/database/database.sqlite"
# SQLite needs its directory writable too, to create transaction journals.
chown elhawy:elhawy "$app/database" "$app/database/database.sqlite"
chmod 750 "$app/database"
chmod 600 "$app/database/database.sqlite"
# Nginx must traverse storage to serve public attachments through the symlink.
chown elhawy:elhawy "$app/storage"
chmod 751 "$app/storage"
