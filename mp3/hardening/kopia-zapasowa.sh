#!/usr/bin/env bash
# L7 B1: kopia zapasowa sklepu (baza + pliki) – kopia nr 1 w katalogu backup/ obok projektu.
# Docker:   bash hardening/kopia-zapasowa.sh            (używa docker compose exec, jak w karcie L7)
# Lokalnie: TRYB=lokalnie WP_PATH=/var/www/sklep DB=sklep bash hardening/kopia-zapasowa.sh
set -euo pipefail
STAMP=$(date +%Y%m%d-%H%M)
OUT="${OUT:-backup}"; mkdir -p "$OUT"
if [[ "${TRYB:-docker}" == "docker" ]]; then
  docker compose exec -T db sh -c 'mariadb-dump --single-transaction -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"' > "$OUT/db-$STAMP.sql"
  docker compose exec -T wordpress tar czf - -C /var/www/html wp-content wp-config.php .htaccess > "$OUT/pliki-$STAMP.tar.gz"
else
  mariadb-dump --single-transaction "${DB:-sklep}" > "$OUT/db-$STAMP.sql"
  tar czf "$OUT/pliki-$STAMP.tar.gz" -C "${WP_PATH:-/var/www/html}" wp-content wp-config.php .htaccess
fi
gzip -f "$OUT/db-$STAMP.sql"
( cd "$OUT" && sha256sum "db-$STAMP.sql.gz" "pliki-$STAMP.tar.gz" > "sumy-$STAMP.sha256" )
ls -lh "$OUT"/*"$STAMP"*
# Kopia nr 2: inny nośnik (dysk lokalny autora) – pobranie plików z Codespaces / skopiowanie na dysk zewnętrzny.
# Kopia nr 3: offsite – zaszyfrowane archiwum (np. gpg -c / 7z AES-256) w prywatnym magazynie w chmurze.
