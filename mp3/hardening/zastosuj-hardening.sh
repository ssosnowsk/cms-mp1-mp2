#!/usr/bin/env bash
# Hardening sklepu MP3 (L7 G1–G4, B2). Każdy krok = pozycja listy kontrolnej (LISTA-KONTROLNA-HARDENINGU.md).
# Docker:   docker compose run --rm --user 0 -e WEB_OWNER=33:33 wpcli sh -c "apk add -q bash openssl && bash /mp3/hardening/zastosuj-hardening.sh"
# Lokalnie: WP_PATH=/var/www/sklep bash hardening/zastosuj-hardening.sh
# CSP_MODE=report-only (domyślnie, L8 G2) albo enforce (L8 B2); HTTPS=nie – serwer bez TLS (bez przekierowania i HSTS)
set -euo pipefail
H="$(cd "$(dirname "$0")" && pwd)"
WP_PATH="${WP_PATH:-/var/www/html}"
CSP_MODE="${CSP_MODE:-report-only}"
WEB_OWNER="${WEB_OWNER:-www-data:www-data}"   # w Dockerze (obraz wordpress:cli): WEB_OWNER=33:33
LAB_SECRETS="${LAB_SECRETS:-/root/lab-secrets}"
WP="wp --path=$WP_PATH --allow-root"

echo "== G1: inwentaryzacja, usunięcie nieużywanych komponentów, auto-aktualizacje"
$WP plugin delete hello akismet 2>/dev/null || true                       # nieużywane wtyczki – usuwamy, nie tylko wyłączamy
for t in $($WP theme list --field=name); do                               # zostaje aktywny motyw + jeden zapasowy
  [[ "$t" == "mojafirma" || "$t" == "twentytwentyfive" ]] || $WP theme delete "$t"
done
$WP plugin update --all || true
$WP plugin auto-updates enable --all 2>/dev/null || true   # przy ponownym uruchomieniu: już włączone
$WP theme auto-updates enable twentytwentyfive 2>/dev/null || true
# mojafirma – własny motyw spoza katalogu wordpress.org: aktualizacje z repozytorium Git (brak źródła auto-update)

echo "== G2: konta i role, 2FA, limit logowań"
$WP user get redaktor >/dev/null 2>&1 || $WP user create redaktor redaktor@ruchizdrowie.example --role=editor --display_name="Redaktor bloga" --user_pass="$(openssl rand -base64 18)"
$WP user get kierownik-sklepu >/dev/null 2>&1 || $WP user create kierownik-sklepu sklep@ruchizdrowie.example --role=shop_manager --display_name="Kierownik sklepu" --user_pass="$(openssl rand -base64 18)"
$WP plugin activate two-factor
# Pełna wtyczka do limitu logowań z wordpress.org (gdy jest internet); offline działa limit z mu-pluginu mf-hardening
$WP plugin install limit-login-attempts-reloaded --activate 2>/dev/null && $WP plugin auto-updates enable limit-login-attempts-reloaded || echo "   (offline) limit logowań: mu-plugin mf-hardening (5 prób / 15 min -> blokada 20 min)"
# 2FA (TOTP) dla administratora i kierownika sklepu: sekret zapisany poza repozytorium
mkdir -p "$LAB_SECRETS" && chmod 700 "$LAB_SECRETS"
for u in $($WP user list --role=administrator --field=user_login) kierownik-sklepu; do
  $WP eval "
    \$u = get_user_by( 'login', '$u' );
    \$key = get_user_meta( \$u->ID, '_two_factor_totp_key', true ) ?: Two_Factor_Totp::generate_key();
    update_user_meta( \$u->ID, '_two_factor_totp_key', \$key );
    update_user_meta( \$u->ID, '_two_factor_enabled_providers', array( 'Two_Factor_Totp', 'Two_Factor_Backup_Codes' ) );
    update_user_meta( \$u->ID, '_two_factor_provider', 'Two_Factor_Totp' );
    echo \$key;" > "$LAB_SECRETS/totp-$u.txt"
  echo "   2FA TOTP włączone: $u – sekret do aplikacji uwierzytelniającej: $(cat "$LAB_SECRETS/totp-$u.txt") (zapisany w $LAB_SECRETS, poza repozytorium)"
done

echo "== G3: wp-config.php"
$WP config set DISALLOW_FILE_EDIT true --raw
$WP config set WP_AUTO_UPDATE_CORE minor
$WP config set FORCE_SSL_ADMIN true --raw
$WP config set WP_DEBUG false --raw
$WP config set WP_DEBUG_DISPLAY false --raw
$WP config set WP_DEBUG_LOG false --raw
# nowe klucze i sole (generowane lokalnie, kryptograficznie bezpieczny generator) – wylogowuje wszystkich
for k in AUTH_KEY SECURE_AUTH_KEY LOGGED_IN_KEY NONCE_KEY AUTH_SALT SECURE_AUTH_SALT LOGGED_IN_SALT NONCE_SALT; do
  $WP config set "$k" "$(php -r 'echo strtr(base64_encode(random_bytes(48)), "+/=", "-_.");')" --quiet
done

echo "== G4: .htaccess, uploads/.htaccess, uprawnienia"
HT="$WP_PATH/.htaccess"
sed -i '/# --- MP3 L7 G4/,/# --- koniec MP3 ---/d' "$HT"                  # idempotentnie: usuń poprzednią wersję bloku
if [[ "$CSP_MODE" == "enforce" ]]; then CSP_HEADER="Content-Security-Policy"; CSP_VALUE="$(cat "$H/csp-egzekwowanie.txt")"; CSP_NOTE="egzekwowana (L8 B2)"
else CSP_HEADER="Content-Security-Policy-Report-Only"; CSP_VALUE="$(cat "$H/csp-report-only.txt")"; CSP_NOTE="tryb Report-Only (L8 G2) – tylko raportuje naruszenia w konsoli"; fi
BLOCK="$(sed -e "s|__CSP_HEADER__|$CSP_HEADER|" -e "s|__CSP_NOTE__|$CSP_NOTE|" -e "s|# CSP – __CSP__|# CSP – $CSP_NOTE|" "$H/htaccess-glowny.txt")"
BLOCK="${BLOCK//__CSP_VALUE__/$CSP_VALUE}"
if [[ "$CSP_MODE" == "enforce" ]]; then   # kokpit: edytor wymaga 'unsafe-eval' i ramek blob: – łagodniejsza polityka tylko dla /wp-admin/
  PANEL="  <If \"%{REQUEST_URI} =~ m#^/wp-admin/#\">
    Header always set Content-Security-Policy \"$(cat "$H/csp-panel.txt")\"
  </If>"
else PANEL=""; fi
BLOCK="${BLOCK//__CSP_PANEL__/$PANEL}"
if [[ "${HTTPS:-tak}" == "nie" ]]; then   # serwer bez TLS (np. lokalny Docker na http://localhost:8080): bez przekierowania i HSTS
  BLOCK="$(printf '%s\n' "$BLOCK" | sed -e '/# Wymuszenie HTTPS/,/<\/IfModule>/d' -e '/Strict-Transport-Security/d' -e 's/; upgrade-insecure-requests//')"
fi
{ printf '%s\n\n' "$BLOCK"; cat "$HT"; } > "$HT.new" && mv "$HT.new" "$HT"
cp "$H/htaccess-uploads.txt" "$WP_PATH/wp-content/uploads/.htaccess"
chown -R "$WEB_OWNER" "$WP_PATH"
find "$WP_PATH" -type d -exec chmod 755 {} \;
find "$WP_PATH" -type f -exec chmod 644 {} \;
chmod 640 "$WP_PATH/wp-config.php"

echo "== B2: mu-plugin mf-hardening (wersja, komunikat logowania, limit, REST users, ?author=)"
mkdir -p "$WP_PATH/wp-content/mu-plugins"
cp "$H/mu-plugins/mf-hardening.php" "$WP_PATH/wp-content/mu-plugins/"
chown "$WEB_OWNER" "$WP_PATH/wp-content/mu-plugins/mf-hardening.php"; chmod 644 "$WP_PATH/wp-content/mu-plugins/mf-hardening.php"
echo "Gotowe. Sprawdzenie: bash hardening/sprawdz.sh"
