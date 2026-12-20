# MP3 – Sklep internetowy + audyt bezpieczeństwa: „Ruch i Zdrowie”

Autor: Szymon Sosnowski · Systemy zarządzania treścią (CMS), laboratorium · Collegium Da Vinci · rok akademicki 2026/2027
Repozytorium: https://github.com/ssosnowsk/cms-mp1-mp2 – katalog `mp3/` (gałąź `main`, tagi `v3.0.0` i `v3.0.1`).
Firma i sklep są **fikcyjne**, a wszystkie dane (adresy `.example`, rachunek, klienci) przykładowe. Sklep jest testowy: zamówienia nie są realizowane.

**Platforma: WooCommerce** (ścieżka L6 G1) dołożony do strony gabinetu z MP1, z motywem `mojafirma` z MP2. Uzasadnienie wyboru i tabela porównawcza z PrestaShop 9 są w `NOTATKI-L6-sklep.md` (B2).

## Gdzie co jest (mapa oddania)

| Wymaganie MP3 | Plik |
|---|---|
| Sklep: Blueprint / docker compose | `woo.json` (Playground), `docker-compose.yml` + `tools/zainstaluj-sklep.sh` |
| Zrzuty ścieżki zakupowej (koszyk → zamówienie) | `screenshots/L6-sklep/01`–`08` |
| Notatka z konfiguracji (produkty, VAT, wysyłka, płatności, strony prawne), B1–B3, tabela porównawcza | `NOTATKI-L6-sklep.md` |
| Lista kontrolna hardeningu, tabela komponentów, macierz ról, plan 3-2-1 z testem odtworzenia | `LISTA-KONTROLNA-HARDENINGU.md` |
| **Raport z audytu (PDF, 4 strony)** | `audyt/RAPORT-AUDYTU.pdf` |
| Załączniki raportu: wyniki skanu, nagłówki przed/po | `audyt/ZALACZNIKI-AUDYTU.pdf`, `audyt/zalaczniki/zap-baseline-PRZED|PO.html`, `dowody/` |

## 1. Struktura

```
MP3_Ruch-i-Zdrowie/
├── woo.json                  blueprint Playground (samowystarczalny: motyw, treści MP1, sklep, ilustracje)
├── docker-compose.yml        WordPress + MariaDB + WP-CLI (Codespaces / lokalnie)
├── sklep/
│   ├── seed-sklep.php        cała konfiguracja sklepu (L6 G1–G5, B1) w jednym skrypcie
│   ├── strony/               regulamin, prawo odstąpienia (wzór formularza), dostawa i płatności, polityka prywatności
│   ├── obrazy/               ilustracje produktów (własne, CC0)
│   └── mu-plugins/mf-sklep.php   najniższa cena z 30 dni (Omnibus, L6 B1)
├── motyw/mojafirma/          motyw z MP2 w wersji 1.2.0 (mini-koszyk, konto, linki prawne, fokus w checkoucie)
├── hardening/                L7: zastosuj-hardening.sh, sprawdz.sh, mf-hardening.php, .htaccess, wp-config, kopie
├── audyt/                    L8: raport (HTML + PDF), załączniki, plan ZAP, testy-owasp.sh
├── dowody/                   surowe wyniki testów (przed/po)
├── screenshots/              L6-sklep, L7-hardening, L8-audyt
└── tools/                    build_blueprint.py, zainstaluj-sklep.sh, rysuj_produkty.py, zbuduj_zalaczniki.py, mp1/ (treści z MP1)
```

## 2. Jak uruchomić

**Wariant A – Playground (L6 G1, zalecany do obejrzenia sklepu).** Otwórz link: https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/ssosnowsk/cms-mp1-mp2/main/mp3/woo.json (albo na https://playground.wordpress.net/ wybierz „Blueprint” i wklej zawartość `woo.json`). Po ok. minucie otwiera się `/sklep/`: strona gabinetu po polsku, 9 produktów, VAT, wysyłka, płatności, strony prawne, kupon `RUCH10`, konta `klient-a` / `klient-b` (hasło laboratoryjne `Lab-Klient-2026!`). Playground nie zapamiętuje sklepu, więc po zajęciach trzeba zrobić eksport ZIP (Export → Download as .zip).

**Wariant B – Docker / Codespaces (L7, L8).** Polecenia są w nagłówku `docker-compose.yml`: `up -d`, `wp core install`, `zainstaluj-sklep.sh`, `zastosuj-hardening.sh`, `a2enmod headers`. Port 8080 w Codespaces musi zostać **Private**.

**Skan WPScan (L8 G1) w Codespaces** – tylko własny sklep, z tokenem z wpscan.com (nie commituj go):
```
docker run --rm --network host wpscanteam/wpscan --url http://localhost:8080 \
  --enumerate vp,vt,u,cb,dbe --api-token "$WPSCAN_API_TOKEN" --no-banner --format cli-no-colour | tee audyt/zalaczniki/wpscan-raport.txt
```

## 3. Co zrobiono (zadania z kart)

| Moduł | Obowiązkowe ● | Rozszerzone ● | Trend |
|---|---|---|---|
| L6 | G1 (blueprint), G3, G4, G5 – 9 produktów, w tym 2 wariantowe, 3 kategorie, VAT 23/8/5%, strefa „Polska” z 3 metodami, przelew i płatność przy odbiorze, 4 strony prawne, 3 zamówienia testowe | B1 kupon + promocja + Omnibus, B2 tabela, B3 klawiatura (2 poprawki CSS) | P1 Store API |
| L7 | G1–G4 (komponenty, role, 2FA, limit logowań, wp-config, .htaccess, uprawnienia) | B1 kopia 3-2-1 + odtworzenie (RTO/RPO), B2 mu-plugin | – |
| L8 | G1 skan (ZAP), G2 nagłówki + HTTPS, G3 OWASP + RODO, G4 raport (11 znalezisk) | B1 test A01 na dwóch kontach, B2 CSP Report-Only → egzekwowanie | – |

## 4. Decyzje i odstępstwa

- **Sklep na stronie z MP1, a nie osobny.** Gabinet sprzedaje akcesoria polecane pacjentom, więc sklep jest pozycją menu na tej samej stronie. Motyw `mojafirma` dostał w 1.2.0 mini-koszyk, ikonę konta, linki prawne w stopce i styl fokusu dla checkoutu.
- **Stawki VAT** dobrane do typów towarów (akcesoria 23%, wyroby medyczne 8%, książki 5%), żeby pokazać trzy stawki w jednym koszyku. Koszt kuriera wpisany netto (13,00 zł), bo WooCommerce dolicza VAT do wysyłki, a klient widzi 15,99 zł.
- **Płatność testowa** to przelew i płatność przy odbiorze, bez bramki sandbox (wymaga konta u operatora i kluczy). Karta L6 G4 dopuszcza ten wariant.
- **Środowisko testów L7/L8:** serwer Apache 2.4 + PHP 8.3 + MariaDB z HTTPS (certyfikat self-signed) jako odpowiednik kontenera z `docker-compose.yml`. Daje to prawdziwe wyniki dla `.htaccess`, nagłówków i HTTPS, czego Playground nie pozwala sprawdzić.
- **Język interfejsu.** Zrzuty pochodzą z serwera testowego bez pakietu językowego, dlatego napisy samego WooCommerce (np. przyciski koszyka) są po angielsku. Treści sklepu, strony, produkty i komunikaty własne są po polsku. Blueprint `woo.json` instaluje pakiet `pl_PL` (`setSiteLanguage`), więc w Playground cały sklep jest po polsku.
- **Skan: OWASP ZAP** (karta L8 G1 dopuszcza WPScan lub ZAP), wykonany przed i po poprawkach, żeby pokazać efekt. Uzupełnia go skrypt `sprawdz.sh`, który sprawdza zakres WPScan (wersje, użytkownicy, kopie konfiguracji, listowanie katalogów). Polecenie WPScan z tokenem API jest wyżej.
- **Limit logowań w mu-pluginie `mf-hardening`.** Działa bez osobnej wtyczki i obejmuje logowanie WordPressa, WooCommerce i XML-RPC. `zastosuj-hardening.sh` instaluje też Limit Login Attempts Reloaded z wordpress.org, a gdy ta wtyczka jest aktywna, limit z mu-pluginu się wyłącza.
- **CSP:** egzekwowana. `'unsafe-inline'` zostaje, bo WordPress i WooCommerce wstawiają skrypty i style inline. Kokpit (`/wp-admin/`) ma osobną, łagodniejszą politykę (`'unsafe-eval'`, ramki `blob:`), bo edytor bez niej nie działa (`dowody/L8-B2-*`).

## 5. Użycie AI

- **Narzędzie:** Claude (Anthropic), asystent czatowy z dostępem do terminala.
- **Do czego:** szkielet skryptów (`seed-sklep.php`, `zastosuj-hardening.sh`, `sprawdz.sh`, `testy-owasp.sh`, mu-pluginy), wersje robocze stron prawnych i opisów produktów, ilustracje produktów (generowane kodem w `rysuj_produkty.py`), automatyzacja zrzutów ekranu (Playwright), wersja robocza raportu z audytu.
- **Weryfikacja wyników AI** (testami i przeliczeniami w trakcie pracy, wyniki w `dowody/`): wyliczenia VAT w koszyku (sprawdzone ręcznie, w notatce L6), koszt wysyłki netto/brutto, treść regulaminu i wyjątków od prawa odstąpienia, każde znalezisko skanera (np. alarm „High” o Apache uznany za fałszywie dodatni po sprawdzeniu wersji pakietu), politykę CSP (dwa przebiegi naruszeń), komunikaty limitu logowań.
- **Oznaczenie na stronie:** stopka, polityka prywatności (pkt 6) i opis każdego produktu informują, że teksty i ilustracje powstały z udziałem AI i zostały sprawdzone (art. 50 AI Act).
