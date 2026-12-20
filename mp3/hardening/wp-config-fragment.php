<?php
// Fragment wp-config.php (L7 G3) – wstawiony PRZED "That's all, stop editing!"
// W Dockerze: zmienna WORDPRESS_CONFIG_EXTRA w docker-compose.yml; lokalnie: skrypt zastosuj-hardening.sh (wp config set).
define( 'DISALLOW_FILE_EDIT', true );     // brak edytora motywów/wtyczek w kokpicie
// define( 'DISALLOW_FILE_MODS', true );  // NIE włączone: aktualizacje robimy z kokpitu / auto-update (nie przez CI)
define( 'WP_AUTO_UPDATE_CORE', 'minor' ); // auto-aktualizacje poprawek core
define( 'FORCE_SSL_ADMIN', true );        // logowanie i kokpit tylko przez HTTPS
define( 'WP_DEBUG', false );              // na produkcji bez komunikatów błędów
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_DEBUG_LOG', false );

// Klucze i sole: wygenerowane NOWE (8 stałych) – zmiana wylogowała wszystkich użytkowników.
// Wartości są tylko w wp-config.php na serwerze (nie w repozytorium).

// Prefiks tabel: zostaje 'wp_'. Zmiana w działającym sklepie wymaga zmiany nazw tabel i wpisów
// w bazie (opcje *_user_roles, meta *_capabilities) – to utrudnienie, nie ochrona (security by obscurity).
