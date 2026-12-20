# L7 – lista kontrolna hardeningu sklepu (MP3)

Wszystkie kroki wykonuje skrypt `hardening/zastosuj-hardening.sh`, a sprawdza je `hardening/sprawdz.sh`. Wynik przed i po: `dowody/L7-sprawdzenie-PRZED.txt` i `dowody/L7-sprawdzenie-PO.txt`. Zrzuty: `screenshots/L7-hardening/`.

## G1 – inwentaryzacja i aktualizacje

| Komponent | Typ | Wersja | Źródło | Ostatnia aktualizacja | Auto-update | Uzasadnienie |
|---|---|---|---|---|---|---|
| WordPress | core | 7.2 | wordpress.org | 19.12.2026 (najnowsze wydanie) | tak – poprawki (`WP_AUTO_UPDATE_CORE = minor`) | wersje główne po teście na kopii |
| WooCommerce | wtyczka | 11.4.1 | wordpress.org / GitHub woocommerce | 19.12.2026 (najnowsze) | tak | – |
| Contact Form 7 | wtyczka | 6.2.6 | wordpress.org / GitHub rocklobster-in | 19.12.2026 (najnowsze) | tak | – |
| Two-Factor | wtyczka | 0.17.0 | wordpress.org / GitHub WordPress | 19.12.2026 (najnowsze) | tak | – |
| mf-sklep (mu-plugin) | własny kod | 1.0.0 | repozytorium projektu | 19.12.2026 | nie | własny kod spoza katalogu wordpress.org – zmiany przez Git |
| mf-hardening (mu-plugin) | własny kod | 1.2.0 | repozytorium projektu | 19.12.2026 | nie | jw. |
| mojafirma | motyw (aktywny) | 1.2.0 | repozytorium projektu (MP2) | 19.12.2026 | nie | własny motyw – brak źródła aktualizacji, zmiany przez Git |
| Twenty Twenty-Five | motyw zapasowy | 1.6 | wordpress.org | 19.12.2026 | tak | zostawiony jako jedyny motyw awaryjny |
| ~~Hello Dolly~~ | wtyczka | 1.7.2 | – | – | – | **usunięta** (nieużywana) |
| ~~14 motywów Twenty… + Ipsum~~ | motywy | – | – | – | – | **usunięte** (nieużywane) |

Usuwamy, a nie tylko wyłączamy: kod wyłączonej wtyczki nadal leży na serwerze i da się go wywołać bezpośrednio. Według Patchstack 91% nowych podatności WordPressa w 2025 r. dotyczyło wtyczek. Dowód: `po-03`, `po-04` w `screenshots/L7-hardening/`.

## G2 – konta, role, 2FA, limit logowań

| Konto | Rola | Co może | Kto ją ma |
|---|---|---|---|
| `rz-admin` | Administrator | wszystko, w tym wtyczki, użytkownicy, ustawienia; **2FA TOTP** | właściciel (1 osoba) |
| `kierownik-sklepu` | Kierownik sklepu (Shop Manager) | produkty, zamówienia, kupony, raporty, klienci; **bez** wtyczek, motywów i ustawień witryny; **2FA TOTP** | obsługa sklepu |
| `redaktor` | Redaktor | wpisy i strony (blog „Aktualności”); **bez** dostępu do WooCommerce | osoba prowadząca bloga |
| `klient-a`, `klient-b` | Klient | tylko własne konto i zamówienia | klienci testowi |

- Login administratora to nie „admin”, a hasła są losowe (`openssl rand`). Konto „admin” nie istnieje (sprawdzone w L8).
- **2FA:** wtyczka Two-Factor, metoda „Authenticator App” (TOTP). Logowanie ma drugi krok z kodem (`po-01-logowanie-krok-2-kod-totp.jpg`, `po-06-profil-2fa-totp.jpg`).
- **Limit logowań:** 5 nieudanych prób w 15 minut z jednego IP blokuje logowanie na 20 minut, także przy poprawnym haśle. Dotyczy to `wp-login.php`, logowania WooCommerce i XML-RPC. Test: `dowody/L7-test-limitu-logowan.txt` (5. próba zablokowana, wpis w logu serwera). Limit jest w mu-pluginie `mf-hardening`, więc działa bez osobnej wtyczki. Skrypt instaluje też wtyczkę **Limit Login Attempts Reloaded** z wordpress.org, a gdy ta jest aktywna, mu-plugin wyłącza swój limit.
- Pełna macierz uprawnień (`user_can`) jest w `dowody/L8-testy-owasp.txt`.

## G3 – wp-config.php

| Ustawienie | Wartość | Sprawdzenie |
|---|---|---|
| `DISALLOW_FILE_EDIT` | true | edytor plików zniknął z menu, `plugin-editor.php` → brak uprawnień (`przed-01` / `po-02`) |
| `WP_AUTO_UPDATE_CORE` | minor | `wp config get` |
| `FORCE_SSL_ADMIN` | true | kokpit i logowanie tylko po HTTPS |
| `WP_DEBUG`, `WP_DEBUG_DISPLAY`, `WP_DEBUG_LOG` | false | brak komunikatów błędów i pliku `debug.log` |
| 8 kluczy i soli | nowe, losowe (`random_bytes`) | zalogowana sesja po zmianie przekierowana do logowania (`dowody/L7-test-wylogowania-po-zmianie-soli.txt`) |
| `DISALLOW_FILE_MODS` | **nie** włączone | aktualizacje robimy z kokpitu i automatycznie, a nie przez CI/SSH |
| `$table_prefix` | `wp_` (bez zmiany) | zmiana to tylko utrudnienie (obscurity) i wymaga migracji bazy |

Fragment: `hardening/wp-config-fragment.php`. W Dockerze te same ustawienia są w `WORDPRESS_CONFIG_EXTRA` (`docker-compose.yml`).

## G4 – .htaccess i uprawnienia

| Reguła | Sprawdzenie (przed → po) |
|---|---|
| `<Files wp-config.php> Require all denied` | `/wp-config.php` 200 → **403** (`po-08`) |
| blokada `xmlrpc.php` | GET 405 / POST 200 → **403** |
| `Options -Indexes` | `/wp-content/uploads/` i `/wp-includes/` listowanie (200) → **403** (`przed-02` / `po-07`) |
| blokada `readme.html`, `license.txt`, kopii (`.bak`, `.sql`, `.log`…) | 200 → **403** |
| `wp-content/uploads/.htaccess` – zakaz PHP | plik testowy `test-lab.php` wykonywał się („PHP-DZIALA”) → **403** |
| uprawnienia | katalogi 755, pliki 644, `wp-config.php` 644 → **640**; 0 plików i katalogów z innymi prawami |

Pliki: `hardening/htaccess-glowny.txt` (szablon, CSP wstawia skrypt), `hardening/htaccess-uploads.txt`, `hardening/apache-zz-mf-security.conf` (`ServerTokens Prod`).

## B1 – kopie 3-2-1 i test odtworzenia

| | Co | Jak często | Gdzie | Retencja | Kto |
|---|---|---|---|---|---|
| Kopia 1 | baza (`mariadb-dump`) + `wp-content`, `wp-config.php`, `.htaccess` + sumy SHA-256 | codziennie 3:00 | serwer, katalog `backup/` (poza katalogiem WWW) | 7 dni | admin (cron) |
| Kopia 2 | te same pliki | codziennie | inny nośnik: dysk zewnętrzny / NAS autora | 30 dni | admin |
| Kopia 3 | archiwum zaszyfrowane AES-256 (`gpg -c`) | co tydzień | offsite: prywatny magazyn w chmurze (UE) | 12 tygodni | właściciel |

**Test odtworzenia (19.12.2026, `dowody/L7-B1-kopia-i-odtworzenie.txt`):** kopia o 10:10 (61 KB bazy + 24 MB plików). Kopia 2 skopiowana i zweryfikowana sumami. Kopia 3 zaszyfrowana. Odtworzenie na **czystej instancji** (nowa baza `sklep_odtworzony`, nowy katalog, adres `https://localhost:8443`, zmiana adresu przez `wp search-replace`): **2,7 s** pracy skryptu, sklep działa (HTTP 200, 9 produktów; `po-09-odtworzony-sklep-port-8443.jpg`).
- **RTO:** technicznie 2,7 s; z pobraniem kopii, odszyfrowaniem i sprawdzeniem zakładamy ≤ 30 minut.
- **RPO:** w teście po zrobieniu kopii złożono zamówienie #68. W odtworzonym sklepie są 3 zamówienia zamiast 4, więc to zamówienie przepadło. Przy kopii codziennej RPO wynosi do 24 h. Dla sklepu z ruchem trzeba częstszej kopii bazy (np. co godzinę) albo binlogu.

Skrypty: `hardening/kopia-zapasowa.sh` (Docker albo lokalnie), `hardening/odtworzenie.sh`.

## B2 – mu-plugin `mf-hardening`

`hardening/mu-plugins/mf-hardening.php`:
1. usuwa `<meta name="generator">` WordPressa i WooCommerce oraz generator z RSS (przed: „WordPress 7.2”, „WooCommerce 11.4.1”; po: brak);
2. ustawia jeden komunikat „Nieprawidłowe dane logowania.” dla złego loginu i złego hasła (przed: „The username … is not registered”);
3. wprowadza limit nieudanych logowań (G2);
4. usuwa `/wp-json/wp/v2/users` dla niezalogowanych (przed: login `rz-admin`, po: 404) i blokuje `?author=N`;
5. ustawia flagi Secure i SameSite ciasteczek sklepu (L8).

**Dlaczego 1, 2 i 4 to tylko utrudnienie:** wersję i tak da się poznać po `?ver=` w adresach plików, plikach CSS/JS i zachowaniu, a login po np. adresie e-mail czy autorze. Podatna wtyczka pozostaje podatna. Ochronę dają aktualizacje, 2FA, limit prób i najmniejsze uprawnienia. Ukrycie tylko wydłuża rekonesans automatów.
