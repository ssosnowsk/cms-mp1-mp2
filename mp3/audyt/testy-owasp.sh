#!/usr/bin/env bash
# L8 G3 + B1: ręczne testy OWASP Top 10 (2025) na WŁASNYM sklepie. Wynik -> załącznik raportu.
# Użycie: SKLEP=https://localhost WP_PATH=/var/www/sklep ZAM_A=64 bash audyt/testy-owasp.sh
SKLEP="${SKLEP:-https://localhost}"; WP_PATH="${WP_PATH:-/var/www/html}"; ZAM_A="${ZAM_A:?numer zamówienia klienta A}"
WP="wp --path=$WP_PATH --allow-root"
J=$(mktemp -d)
login() { # login <user> <haslo> <słoik>
  curl -sk -c "$3" -b "$3" -o /dev/null "$SKLEP/wp-login.php"
  curl -sk -c "$3" -b "$3" -b 'wordpress_test_cookie=WP%20Cookie%20check' --data-urlencode "log=$1" --data-urlencode "pwd=$2" -d testcookie=1 -o /dev/null "$SKLEP/wp-login.php"
}
code() { curl -sk -o /dev/null -w '%{http_code}' "$@"; }
echo "# Testy OWASP Top 10 (2025) – $SKLEP – $(date '+%Y-%m-%d %H:%M')"

echo; echo "## A01 Broken Access Control (L8 B1) – klient B próbuje dostać się do danych klienta A"
login klient-a 'Lab-Klient-2026!' "$J/a"; login klient-b 'Lab-Klient-2026!' "$J/b"
KEY=$($WP eval "echo wc_get_order($ZAM_A)->get_order_key();")
printf 'Klient A: /moje-konto/view-order/%s/ -> HTTP %s, %s\n' "$ZAM_A" "$(code -b "$J/a" "$SKLEP/moje-konto/view-order/$ZAM_A/")" "$(curl -sk -b "$J/a" "$SKLEP/moje-konto/view-order/$ZAM_A/" | grep -o "Order #<mark[^<]*<\/mark>\|Zamówienie nr[^<]*" | head -1 | sed 's/<[^>]*>//g')"
printf 'Klient B: /moje-konto/view-order/%s/ -> %s\n' "$ZAM_A" "$(curl -sk -b "$J/b" "$SKLEP/moje-konto/view-order/$ZAM_A/" | tr '\n' ' ' | grep -o 'woocommerce-error[^<]*<[^>]*>[^<]*\|Invalid order[^<]*\|Nieprawidłowe zamówienie[^<]*' | sed 's/<[^>]*>//g;s/woocommerce-error[^>]*>//' | head -1)"
printf 'Klient B: potwierdzenie zamówienia A z kluczem (order-received/%s/?key=...) -> e-mail klienta A w treści: %s razy, adres "ul. Testowa": %s razy\n' "$ZAM_A" "$(curl -sk -b "$J/b" "$SKLEP/zamowienie/order-received/$ZAM_A/?key=$KEY" | grep -c 'klient.a@ruchizdrowie.example')" "$(curl -sk -b "$J/b" "$SKLEP/zamowienie/order-received/$ZAM_A/?key=$KEY" | grep -c 'ul. Testowa')"
printf 'Gość: order-received/%s/ BEZ klucza -> %s\n' "$ZAM_A" "$(curl -sk "$SKLEP/zamowienie/order-received/$ZAM_A/" | grep -c 'klient.a@ruchizdrowie.example') wystąpień e-maila klienta A"
printf 'Klient B: /wp-admin/ -> HTTP %s, przekierowanie: %s\n' "$(code -b "$J/b" "$SKLEP/wp-admin/")" "$(curl -sk -b "$J/b" -o /dev/null -w '%{redirect_url}' "$SKLEP/wp-admin/")"
printf 'Klient B: /wp-admin/edit.php?post_type=shop_order -> HTTP %s\n' "$(code -b "$J/b" "$SKLEP/wp-admin/edit.php?post_type=shop_order")"
printf 'Bez klucza: /wp-json/wc/v3/orders -> HTTP %s %s\n' "$(code "$SKLEP/wp-json/wc/v3/orders")" "$(curl -sk "$SKLEP/wp-json/wc/v3/orders" | grep -o '"code":"[^"]*"')"
printf 'Bez klucza: /wp-json/wc/v3/customers -> HTTP %s\n' "$(code "$SKLEP/wp-json/wc/v3/customers")"
printf 'Bez logowania: /wp-json/wp/v2/users -> HTTP %s\n' "$(code "$SKLEP/wp-json/wp/v2/users")"
printf 'Klient B (zalogowany, nonce REST z jego sesji): /wp-json/wp/v2/users?context=edit -> HTTP %s\n' "$(code -b "$J/b" "$SKLEP/wp-json/wp/v2/users?context=edit")"
echo "Macierz uprawnień (wybrane capabilities):"
$WP eval '
$caps = array( "manage_options", "install_plugins", "edit_users", "manage_woocommerce", "edit_shop_orders", "edit_products", "edit_others_posts", "publish_posts", "read" );
printf( "%-18s %s\n", "rola \\ uprawnienie", implode( " ", array_map( function( $c ) { return str_pad( $c, 18 ); }, $caps ) ) );
foreach ( array( "rz-admin", "kierownik-sklepu", "redaktor", "klient-a" ) as $login ) {
  $u = get_user_by( "login", $login );
  printf( "%-18s %s\n", $login . " (" . implode( ",", $u->roles ) . ")", implode( " ", array_map( function( $c ) use ( $u ) { return str_pad( user_can( $u, $c ) ? "TAK" : "-", 18 ); }, $caps ) ) );
}'

echo; echo "## A05 Injection – XSS i SQL injection"
P='<script>alert(1)</script>'
printf 'Wyszukiwarka ?s=%s -> surowy <script> w odpowiedzi: %s, zakodowany &lt;script&gt;: %s\n' "$P" "$(curl -sk -G --data-urlencode "s=$P" "$SKLEP/" | grep -c '<script>alert(1)')" "$(curl -sk -G --data-urlencode "s=$P" "$SKLEP/" | grep -c '&lt;script&gt;alert(1)')"
printf 'Wyszukiwarka produktów ?s=...&post_type=product -> surowy <script>: %s\n' "$(curl -sk -G --data-urlencode "s=$P" -d post_type=product "$SKLEP/" | grep -c '<script>alert(1)')"
printf "SQLi ?s=' OR 1=1-- -> HTTP %s, błąd bazy w treści: %s\n" "$(code -G --data-urlencode "s=' OR 1=1-- " "$SKLEP/")" "$(curl -sk -G --data-urlencode "s=' OR 1=1-- " "$SKLEP/" | grep -ci 'database error\|SQL syntax')"
printf "SQLi orderby=price' (sklep) -> HTTP %s, błąd bazy: %s\n" "$(code "$SKLEP/sklep/?orderby=price%27")" "$(curl -sk "$SKLEP/sklep/?orderby=price%27" | grep -ci 'database error\|SQL syntax')"
PID=$($WP eval 'echo wc_get_product_id_by_sku("RZ-PILKA-8");')
NONCE_PAGE=$(curl -sk -b "$J/a" "$SKLEP/?p=$PID")
curl -sk -b "$J/a" -o /dev/null -d "comment_post_ID=$PID" -d "rating=5" --data-urlencode "comment=Test XSS <script>alert('xss')</script><img src=x onerror=alert(2)> koniec" "$SKLEP/wp-comments-post.php"
printf 'Recenzja klienta A z <script> i onerror: zapisana treść = "%s" (status: %s)\n' "$($WP db query "SELECT comment_content FROM wp_comments WHERE comment_type='review' AND user_id=(SELECT ID FROM wp_users WHERE user_login='klient-a') ORDER BY comment_ID DESC LIMIT 1" --skip-column-names)" "$($WP db query "SELECT IF(comment_approved='1','opublikowana','czeka na moderację') FROM wp_comments WHERE comment_type='review' AND user_id=(SELECT ID FROM wp_users WHERE user_login='klient-a') ORDER BY comment_ID DESC LIMIT 1" --skip-column-names)"

echo; echo "## A02 Security Misconfiguration – szybki przegląd"
printf 'WP_DEBUG=%s, WP_DEBUG_DISPLAY=%s, listowanie /wp-content/uploads/: HTTP %s, domyślne konto "admin": %s\n' "$($WP config get WP_DEBUG)" "$($WP config get WP_DEBUG_DISPLAY)" "$(code "$SKLEP/wp-content/uploads/")" "$($WP user get admin --field=ID 2>/dev/null || echo brak)"
printf 'Recenzje wymagają moderacji (comment_moderation): %s, rejestracja kont na /moje-konto/: %s\n' "$($WP option get comment_moderation)" "$($WP option get woocommerce_enable_myaccount_registration)"

echo; echo "## A03 Software Supply Chain / podatne komponenty"
$WP core version --extra | head -1; $WP plugin list --fields=name,version,update,auto_update --format=csv
rm -rf "$J"
