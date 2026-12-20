#!/usr/bin/env bash
# Sprawdzenie hardeningu (L7) i ekspozycji (L8) WŁASNEGO sklepu. Wynik: tekst do porównania "przed" / "po".
# Użycie: SKLEP=https://localhost WP_PATH=/var/www/sklep bash hardening/sprawdz.sh > wynik.txt
SKLEP="${SKLEP:-https://localhost}"
WP_PATH="${WP_PATH:-/var/www/html}"
C="curl -sk -o /dev/null -w %{http_code}"
echo "# Sprawdzenie: $SKLEP  ($(date '+%Y-%m-%d %H:%M'))"

echo; echo "## 1. Dostęp do plików wrażliwych (oczekiwane po hardeningu: 403/404)"
for u in /wp-config.php /xmlrpc.php /readme.html /license.txt /wp-content/debug.log /wp-content/uploads/ /wp-includes/ /.htaccess /wp-config.php.bak; do
  printf '%-28s HTTP %s\n' "$u" "$($C "$SKLEP$u")"
done
printf '%-28s HTTP %s\n' "POST /xmlrpc.php" "$(curl -sk -o /dev/null -w %{http_code} -d '<methodCall><methodName>system.listMethods</methodName></methodCall>' "$SKLEP/xmlrpc.php")"

echo; echo "## 2. Wykonanie PHP w uploads (plik testowy wypisuje 'PHP-DZIALA')"
echo '<?php echo "PHP-DZIALA";' > "$WP_PATH/wp-content/uploads/test-lab.php"
printf 'GET /wp-content/uploads/test-lab.php -> HTTP %s, treść: "%s"\n' "$($C "$SKLEP/wp-content/uploads/test-lab.php")" "$(curl -sk "$SKLEP/wp-content/uploads/test-lab.php" | head -c 40)"
rm -f "$WP_PATH/wp-content/uploads/test-lab.php"

echo; echo "## 3. Ujawnianie wersji i użytkowników"
printf 'meta generator na stronie głównej: %s\n' "$(curl -sk "$SKLEP/" | grep -io '<meta name="generator"[^>]*>' | tr '\n' ' ' | head -c 300)"
printf 'generator w RSS: %s\n' "$(curl -sk "$SKLEP/feed/" | grep -o '<generator>[^<]*' | head -1)"
printf 'ver= w adresach skryptów (przykład): %s\n' "$(curl -sk "$SKLEP/" | grep -o 'wp-includes/[^"]*ver=[0-9.]*' | head -1)"
printf 'REST /wp-json/wp/v2/users (bez logowania): HTTP %s, loginy: %s\n' "$($C "$SKLEP/wp-json/wp/v2/users")" "$(curl -sk "$SKLEP/wp-json/wp/v2/users" | grep -o '"slug":"[^"]*"' | tr '\n' ' ')"
printf '?author=1 przekierowuje na: %s\n' "$(curl -sk -o /dev/null -w '%{redirect_url}' "$SKLEP/?author=1")"
printf 'oEmbed ujawnia autora: %s\n' "$(curl -sk "$SKLEP/wp-json/oembed/1.0/embed?url=$SKLEP/" | grep -o '"author_name":"[^"]*"')"

echo; echo "## 4. Komunikat błędu logowania"
for u in rz-admin nie-ma-takiego; do
  msg=$(curl -sk -b 'wordpress_test_cookie=WP%20Cookie%20check' --data-urlencode "log=$u" --data-urlencode "pwd=zle-haslo-123" -d "testcookie=1" "$SKLEP/wp-login.php" | tr '\n' ' ' | grep -o 'id="login_error".\{0,600\}' | sed -e 's#</div>.*##' -e 's/id="login_error"[^>]*>//' -e 's/<[^>]*>//g' -e 's/[[:space:]][[:space:]]*/ /g' | cut -c1-170)
  echo "login=$u -> $msg"
done

echo; echo "## 5. Konfiguracja (wp-config.php, WP-CLI)"
WP="wp --path=$WP_PATH --allow-root"
for k in DISALLOW_FILE_EDIT DISALLOW_FILE_MODS WP_AUTO_UPDATE_CORE FORCE_SSL_ADMIN WP_DEBUG WP_DEBUG_DISPLAY; do
  printf '%-22s %s\n' "$k" "$($WP config get "$k" 2>/dev/null || echo '(brak)')"
done
printf 'prefiks tabel: %s\n' "$($WP config get table_prefix)"
printf 'plugin-editor.php (admin): HTTP %s\n' "$(cd /tmp && $WP eval 'wp_set_current_user(1); echo current_user_can("edit_plugins") ? "edytor DOSTĘPNY" : "edytor WYŁĄCZONY";')"

echo; echo "## 6. Uprawnienia plików"
stat -c '%a %U:%G %n' "$WP_PATH/wp-config.php" "$WP_PATH/.htaccess" "$WP_PATH/wp-content/uploads" 2>/dev/null
printf 'katalogi inne niż 755: %s\n' "$(find "$WP_PATH" -type d ! -perm 755 | wc -l)"
printf 'pliki inne niż 644 (bez wp-config.php): %s\n' "$(find "$WP_PATH" -type f ! -perm 644 ! -name wp-config.php | wc -l)"

echo; echo "## 7. Komponenty i automatyczne aktualizacje"
printf 'WordPress %s\n' "$($WP core version)"
$WP plugin list --fields=name,status,version,auto_update --format=table
$WP theme list --fields=name,status,version,auto_update --format=table
echo "Użytkownicy i role:"; $WP user list --fields=user_login,roles --format=table

echo; echo "## 8. Nagłówki HTTP strony głównej"
curl -skI "$SKLEP/" | grep -iE '^(HTTP|server|x-powered-by|strict-transport|content-security|x-content-type|referrer-policy|x-frame|permissions-policy|link)' | tr -d '\r'
