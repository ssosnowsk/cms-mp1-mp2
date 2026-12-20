# L6 – notatka z konfiguracji sklepu (MP3)

Sklep: WooCommerce 11.4.1 na WordPressie 7.2, motyw blokowy `mojafirma` 1.2.0 (z MP2). Sklep jest częścią strony gabinetu z MP1: w menu jest pozycja „Sklep”, mini-koszyk i ikona konta w nagłówku. Całą konfigurację robi skrypt `sklep/seed-sklep.php`, więc da się ją odtworzyć jednym poleceniem (blueprint `woo.json` albo `tools/zainstaluj-sklep.sh`).

## G1 – start i ustawienia ogólne

| Ustawienie | Wartość | Dlaczego |
|---|---|---|
| Kraj sklepu / sprzedaż | Polska, wysyłka tylko do PL | sklep gabinetu lokalnego |
| Waluta i format | PLN, `1 234,56 zł` (spacja, przecinek, symbol po kwocie) | polski zapis cen |
| Ceny wpisywane | **brutto** (`prices_include_tax = yes`) | B2C – konsument widzi cenę z VAT |
| Podstawa podatku | adres sklepu (`tax_based_on = base`) | cena brutto nie zmienia się od adresu klienta |
| Podatek w podsumowaniu | osobno dla każdej stawki | widać 23% / 8% / 5% w koszyku |
| Dopisek przy cenie | „brutto” | jednoznaczność ceny |
| Tryb „wkrótce” | wyłączony | nowe instalacje WooCommerce startują jako niewidoczne |
| Śledzenie użycia, atrybucja zamówień, Gravatar | wyłączone | RODO: brak cookies `sbjs_*` i zapytań do zewnętrznych usług (patrz raport, F-07) |

## G3 – katalog i VAT

**Stawki VAT** (WooCommerce → Ustawienia → Podatek): klasa standardowa `VAT 23%` (także dostawa), klasy `VAT 8%` i `VAT 5%`. Domyślne klasy „Reduced rate” i „Zero rate” usunięte. Zrzuty: `screenshots/L6-sklep/09`, `10`.

**Kategorie:** Akcesoria do ćwiczeń (23%), Wyroby medyczne i ortopedia (8%), Książki i poradniki (5%).

**Produkty (9, w tym 2 wariantowe):**

| Produkt | SKU | Typ | Cena brutto | VAT | Stan |
|---|---|---|---|---|---|
| Mata do ćwiczeń 180 × 60 cm | RZ-MATA-180 | prosty | ~~129,00~~ 109,00 zł (promocja) | 23% | 25 |
| Piłka do masażu z kolcami 8 cm | RZ-PILKA-8 | prosty | 24,99 zł | 23% | 60 |
| Wałek do automasażu (roller) 33 cm | RZ-ROLLER-33 | prosty | 79,00 zł | 23% | 30 |
| **Taśma oporowa** – opór Lekki / Średni / Mocny | RZ-TASMA-L/S/M | **wariantowy** | 29 / 32 / 35 zł | 23% | 20 / 15 / **0** |
| Kołnierz ortopedyczny miękki | RZ-KOLNIERZ-M | prosty | 49,00 zł | 8% | 15 |
| Taśma do kinesiotapingu 5 cm × 5 m | RZ-KINESIO-5 | prosty | 34,90 zł | 8% | 40 |
| **Stabilizator stawu kolanowego** – rozmiar S / M / L | RZ-STAB-S/M/L | **wariantowy** | 119 / 119 / 129 zł | 8% | 5 / 8 / 4 |
| Zdrowy kręgosłup. Ćwiczenia na co dzień (książka) | RZ-KS-KREGOSLUP | prosty | 39,90 zł | 5% | 20 |
| Po operacji kolana. Poradnik pacjenta (książka) | RZ-KS-KOLANO | prosty | 44,90 zł | 5% | 12 |

- Każdy wariant ma własne SKU, cenę i stan magazynu (osobny wpis `product_variation`). Wariant „Mocny” ma stan 0, żeby sprawdzić komunikat „brak w magazynie”.
- Stawki VAT są przykładowe, dobrane do typów towarów: wyroby medyczne 8%, książki drukowane 5%, reszta 23%. W prawdziwym sklepie stawkę ustala się na podstawie klasyfikacji towaru (np. wpis wyrobu medycznego do rejestru).
- Zdjęcia: własne ilustracje poglądowe (`tools/rysuj_produkty.py`, CC0), każde z tekstem alternatywnym opisującym produkt. Są oznaczone jako przygotowane z pomocą AI (opis produktu, stopka, polityka prywatności).
- **Sprawdzenie ceny brutto w koszyku** (`04-koszyk-kupon-ruch10-vat.jpg`): stabilizator M 119,00 + mata 109,00 + książka 39,90 = 267,90 zł; kupon −10,90 zł; kurier 15,99 zł; razem **272,99 zł**, w tym VAT 23% 21,33 zł, VAT 8% 8,81 zł, VAT 5% 1,90 zł. Obliczenie ręczne: (109,00 − 10,90 + 15,99) × 23/123 = 21,33; 119,00 × 8/108 = 8,81; 39,90 × 5/105 = 1,90. Zgadza się.

## G4 – wysyłka i płatności

Strefa **„Polska”** (region: Polska), zrzut `11`:

| Metoda | Koszt brutto | Uwagi |
|---|---|---|
| Kurier | 15,99 zł | koszt w WooCommerce wpisuje się **netto**: 13,00 zł + 23% VAT = 15,99 zł |
| Odbiór osobisty w gabinecie | 0 zł | bez VAT |
| Darmowa dostawa kurierem | 0 zł | od 199 zł w koszyku |

Płatności (zrzut `12`): **przelew tradycyjny** (rachunek fikcyjny) i **płatność przy odbiorze**. Czek wyłączony. Bramki kartowej (np. Stripe/PayU w trybie sandbox) nie włączałem, bo potrzebuje konta u operatora i kluczy testowych. Wymagania karty G4 spełniają przelew i płatność przy odbiorze. Nie użyto żadnych prawdziwych danych kart ani kluczy.

## G5 – strony prawne i zakupy testowe

- Strony: **Regulamin sklepu**, **Polityka prywatności i cookies** (z MP1, rozszerzona o sklep i listę cookies), **Prawo odstąpienia od umowy** z wzorem formularza (załącznik nr 2 do ustawy o prawach konsumenta) oraz **Dostawa i płatności**. Wszystkie są oznaczone jako „wersja edukacyjna”.
- Podpięcie: stopka motywu (wzorzec `stopka-dane`), WooCommerce → Ustawienia → Zaawansowane → strona regulaminu (zrzut `15`), Ustawienia → Prywatność → strona polityki. W checkoutcie blokowym jest **obowiązkowe pole akceptacji** regulaminu i polityki (atrybut `termsCheckbox` bloku „Akcje”, zrzut `05`). Bez zaznaczenia zamówienie nie przechodzi (komunikat błędu, `b3-bledy-walidacji.jpg`).
- Zamówienia testowe (zrzuty `01`–`08`):
  1. **Klient A, zamówienie 1:** stabilizator (wariant M), mata (promocja), książka; kupon RUCH10; kurier; przelew → status „wstrzymane” (czeka na wpłatę).
  2. **Klient A, zamówienie 2:** taśma oporowa (wariant Średni), taśma kinesio; odbiór osobisty; płatność przy odbiorze → status „w realizacji”.
  3. Klient B: piłka; kurier; przelew. To zamówienie służy do testu kontroli dostępu w L8 B1.

## B1 – kupon, promocja, Omnibus

- Kupon **RUCH10**: −10% tylko na kategorię „Akcesoria do ćwiczeń”, 1 użycie na klienta, bez łączenia z innymi kuponami, ważny 60 dni.
- Promocja: mata 129,00 → 109,00 zł, z datą końca (+30 dni).
- **VAT po rabacie:** WooCommerce odejmuje rabat od ceny brutto pozycji i dopiero od tej kwoty liczy VAT. Kupon działa tylko na matę (23%), więc spada tylko VAT 23%, a pozycje 8% i 5% się nie zmieniają (obliczenie w G3).
- **Omnibus:** WooCommerce sam **nie pokazuje** najniższej ceny z 30 dni przed obniżką, bo nie zapisuje historii cen. Rozwiązanie w projekcie: mu-plugin `sklep/mu-plugins/mf-sklep.php` wyświetla pod ceną promocyjną „Najniższa cena z 30 dni przed obniżką: 129,00 zł” z pola produktu `_mf_omnibus_lowest_30d` (zrzut `02`). Ograniczenie: pole uzupełnia się ręcznie przy ustawianiu promocji. W prawdziwym sklepie lepsza jest wtyczka zapisująca historię cen automatycznie (np. „Omnibus – show the lowest price” z wordpress.org) albo własny zapis ceny przy każdej zmianie (hook `woocommerce_update_product`).

## B2 – WooCommerce vs PrestaShop 9

| Kryterium | WooCommerce | PrestaShop 9 |
|---|---|---|
| Architektura | wtyczka WordPressa (PHP, baza WP) | samodzielna aplikacja (Symfony 6.4 LTS) |
| Środowisko lab | Playground (blueprint) albo Docker | Codespaces + Docker Compose + MariaDB |
| Warianty produktu | produkt wariantowy: atrybuty, każdy wariant z SKU, ceną i stanem | kombinacje z generatorem, wpływ na cenę i wagę, stan per kombinacja |
| Motyw / checkout | motyw WP (tu blokowy `mojafirma`), checkout z bloków edytora | motyw Hummingbird (Bootstrap 5), checkout wieloetapowy w motywie |
| API | REST API v3 (klucze), publiczne Store API (`/wp-json/wc/store/v1`) | Webservice + nowe Admin API (API Platform: JSON-LD, GraphQL, JSON:API) |
| Rozszerzenia i koszty | darmowy rdzeń, tysiące wtyczek, płatne rozszerzenia z marketplace | darmowy rdzeń, moduły z Addons Marketplace często płatne |
| Treści / blog | pełny WordPress: strony, wpisy, edytor blokowy | strony CMS podstawowe, blog przez moduł |
| Wymagania serwera | wymagania WordPressa (PHP 7.4+, zalecane 8.3), działa nawet w przeglądarce | PHP 8.1+, MySQL/MariaDB, serwer WWW, więcej zasobów |
| Polskie VAT | klasy i stawki ręcznie, ceny brutto | reguły podatkowe i grupy, ceny netto + reguła |
| Bezpieczeństwo | duża powierzchnia ataku (wtyczki WP), łatki przez WordPress | mniej wtyczek, ale moduły premium bez centralnego przeglądu |

**Rekomendacja.** **Małej firmie z blogiem** (jak gabinet „Ruch i Zdrowie”) polecam **WooCommerce**: strona, blog i sklep są w jednym panelu, a pracownicy znają edytor bloków z MP1. Dwie największe wady WooCommerce w tym sklepie to brak natywnej obsługi Omnibusa i polskich realiów (faktury, kurierzy, bramki wymagają wtyczek) oraz duża powierzchnia ataku, bo każda wtyczka to nowe ryzyko (L7). **Sklepowi z 5000 produktów** polecam **PrestaShop 9**: natywny katalog z kombinacjami, zaawansowane reguły cen i Admin API do integracji z ERP/PIM. Przy tej skali brak bloga ma mniejsze znaczenie niż wydajność katalogu.

## B3 – dostępność checkoutu (tylko klawiatura)

Test: Tab / Shift+Tab / Spacja / Enter na stronie głównej, w koszyku i w checkoucie, skrypt Playwright, który zapisuje element w fokusie i jego obrys. Wyniki: `dowody/b3-klawiatura-przed.txt` i `dowody/b3-klawiatura-po.txt`.

| # | Znalezisko | WCAG 2.2 | Status |
|---|---|---|---|
| 1 | Pola wyboru i przyciski opcji (dostawa, płatność, regulamin) miały fokus 1 px półprzezroczystą linią – słabo widoczny | 2.4.7 Widoczny fokus (AA), 2.4.13 Wygląd fokusu (AAA) | **poprawione** – CSS w `theme.json`: obrys 3 px `#1a1a1a` + odstęp |
| 2 | „Dodaj kupony” i „+ Dodaj mieszkanie…” dostawały domyślny fokus przeglądarki (1 px) | 2.4.7 | **poprawione** tym samym CSS |
| 3 | Atrybut `lang` strony = `en-US`, a w środowisku testowym bez pakietu pl_PL interfejs WooCommerce był po angielsku | 3.1.1 Język strony | w blueprincie `woo.json` język ustawia `setSiteLanguage: pl_PL` (lang="pl-PL"); na serwerze wymaga instalacji pakietu językowego (`wp language core install pl_PL`) |
| 4 | Błędy walidacji są powiązane z polami (`aria-invalid` + `aria-errormessage`, regulamin: `aria-describedby`) | 3.3.1 Identyfikacja błędu, 4.1.2 | kontrola pozytywna |
| 5 | Kolejność fokusu zgodna z wizualną, link „Przejdź do treści” na początku, mini-koszyk ma nazwę dostępną (w środowisku testowym bez pakietu pl_PL: „Number of items in the cart: 1”) | 2.4.3, 2.4.1, 4.1.2 | kontrola pozytywna |

Kontrast przycisku „Złóż zamówienie” (biały na `#0b5d7a`) to 7,3:1, czyli spełnia 1.4.3 (AA) i 1.4.6 (AAA).

## P1 (trend) – czy sklep jest gotowy na agenta AI?

Publiczne Store API (`/wp-json/wc/store/v1/products`, wynik w `dowody/p1-store-api.txt`) zwraca nazwę, cenę brutto w groszach z walutą PLN, dostępność, liczbę wariantów, SKU i tekst alternatywny zdjęcia. To wystarcza do wyszukania i dodania do koszyka. Trzy poprawki katalogu: (1) atrybuty wariantów jako atrybuty globalne (taksonomia `pa_rozmiar`) z tabelą rozmiarów w cm, bo agent nie zgadnie obwodu kolana; (2) pola GTIN/EAN i producent; (3) uporządkowane dane o stawce VAT i informacji „wyrób medyczny” w osobnych atrybutach, a nie tylko w opisie.
