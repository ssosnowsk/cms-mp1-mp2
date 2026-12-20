#!/usr/bin/env bash
# Instaluje sklep MP3 na zainstalowanym WordPressie (Codespaces/Docker albo lokalny serwer).
# Użycie (Docker, z katalogu MP3):  docker compose run --rm wpcli bash /mp3/tools/zainstaluj-sklep.sh
# Użycie (lokalnie):                WP_PATH=/var/www/sklep PLUGINS_DIR=/sciezka/do/zipow bash tools/zainstaluj-sklep.sh
#   PLUGINS_DIR – opcjonalny katalog z woocommerce.zip, two-factor.zip, contact-form-7.zip
#                 (gdy brak, wtyczki są pobierane z wordpress.org).
set -euo pipefail
MP3="$(cd "$(dirname "$0")/.." && pwd)"
WP_PATH="${WP_PATH:-/var/www/html}"
WP="wp --path=$WP_PATH --allow-root"
WPC="$WP_PATH/wp-content"

plugin() { # plugin <slug>
  if [[ -n "${PLUGINS_DIR:-}" && -f "$PLUGINS_DIR/$1.zip" ]]; then $WP plugin install "$PLUGINS_DIR/$1.zip" --force; else $WP plugin install "$1" --force; fi
}

$WP language core install pl_PL --activate 2>/dev/null || echo "Uwaga: brak pakietu pl_PL (offline) – interfejs po angielsku."
plugin woocommerce;    $WP plugin activate woocommerce
plugin contact-form-7; $WP plugin activate contact-form-7
plugin two-factor      # aktywowana w kroku hardeningu (L7 G2)
$WP language plugin install woocommerce contact-form-7 two-factor pl_PL 2>/dev/null || true

# Motyw mojafirma 1.2.0 (z MP2, rozszerzony o nagłówek i stopkę sklepu)
rm -rf "$WPC/themes/mojafirma" && cp -a "$MP3/motyw/mojafirma" "$WPC/themes/"
$WP theme activate mojafirma

# Treści strony z MP1 i dane sklepu
mkdir -p "$WPC/mf-seed" "$WPC/mf-seed-sklep" "$WPC/mu-plugins"
cp "$MP3"/tools/mp1/tresci/* "$MP3/tools/mp1/seed.php" "$WPC/mf-seed/"
cp -a "$MP3"/sklep/strony/. "$MP3/sklep/obrazy" "$MP3/sklep/seed-sklep.php" "$WPC/mf-seed-sklep/"
cp "$MP3/sklep/mu-plugins/mf-sklep.php" "$WPC/mu-plugins/"
# seed z MP1 był pisany dla Playground (/wordpress); przy wp eval-file WordPress jest już załadowany
sed -e "s#^require_once '/wordpress/wp-load.php';#defined( 'ABSPATH' ) || require_once '$WP_PATH/wp-load.php';#" \
    -e "s#'/wordpress/wp-content/mf-seed/'#WP_CONTENT_DIR . '/mf-seed/'#" "$MP3/tools/mp1/seed.php" > "$WPC/mf-seed/seed.php"
$WP option update blogname "Ruch i Zdrowie"
$WP option update blogdescription "Gabinet fizjoterapii i sklep"
$WP eval-file "$WPC/mf-seed/seed.php"
$WP eval-file "$WPC/mf-seed-sklep/seed-sklep.php"
$WP rewrite structure '/%postname%/' --hard
$WP rewrite flush --hard
echo "Gotowe. Sklep: $($WP option get home)/sklep/"
