#!/usr/bin/env bash
# L7 B1: test odtworzenia kopii na CZYSTEJ instancji (nowa baza + nowy katalog), z pomiarem czasu (RTO).
# Użycie lokalne: KOPIA=backup/db-YYYYMMDD-HHMM.sql.gz PLIKI=backup/pliki-YYYYMMDD-HHMM.tar.gz \
#                 CEL=/var/www/odtworzony DB=sklep_odtworzony URL_STARY=https://localhost URL_NOWY=https://localhost:8443 \
#                 bash hardening/odtworzenie.sh
# W Codespaces: drugi projekt compose (inna nazwa, inny port), import SQL do jego bazy, rozpakowanie plików.
set -euo pipefail
START=$(date +%s.%N)
( cd "$(dirname "$KOPIA")" && sha256sum -c --quiet "sumy-$(basename "$KOPIA" .sql.gz | sed 's/^db-//').sha256" ) && echo "sumy kontrolne OK"
# 1) czyste pliki WordPressa w tej samej wersji (z oficjalnego źródła), 2) wp-content + wp-config z kopii
rm -rf "$CEL" && mkdir -p "$CEL"
wp core download --path="$CEL" --version="${WP_VERSION:-7.2}" --allow-root --quiet 2>/dev/null || cp -a "${WP_SRC:?brak WP_SRC}"/. "$CEL"/
rm -rf "$CEL/wp-content" "$CEL/.git"
tar xzf "$PLIKI" -C "$CEL"
# 3) nowa baza i import
mariadb -e "DROP DATABASE IF EXISTS \`$DB\`; CREATE DATABASE \`$DB\`; GRANT ALL ON \`$DB\`.* TO 'sklep'@'localhost';"
gunzip -c "$KOPIA" | mariadb "$DB"
wp --path="$CEL" --allow-root config set DB_NAME "$DB" --quiet
# 4) nowy adres instancji testowej
wp --path="$CEL" --allow-root search-replace "$URL_STARY" "$URL_NOWY" --all-tables --skip-columns=guid --quiet
chown -R www-data:www-data "$CEL"
END=$(date +%s.%N)
printf 'Odtworzenie zakończone w %.1f s (bez czasu pobrania kopii)\n' "$(echo "$END - $START" | bc)"
