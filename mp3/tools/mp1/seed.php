<?php
/**
 * Skrypt zasilający (seed) dla WordPress Playground – MP1 "Ruch i Zdrowie".
 * Tworzy strony z mapy strony, kategorie, wpisy, formularz Contact Form 7
 * i ustawia stronę główną oraz stronę wpisów. Uruchamiany z blueprint.json (krok runPHP).
 */
require_once '/wordpress/wp-load.php';

$dir = '/wordpress/wp-content/mf-seed/';
$read = static function ( $file ) use ( $dir ) {
	return file_get_contents( $dir . $file );
};

// 1. Sprzątanie domyślnych treści (wpis "Witaj świecie", strona przykładowa, szkic polityki).
foreach ( array( 1, 2, 3 ) as $default_id ) {
	if ( get_post( $default_id ) ) {
		wp_delete_post( $default_id, true );
	}
}

// 2. Formularz Contact Form 7 (jeśli wtyczka jest aktywna).
$form_id = 0;
if ( class_exists( 'WPCF7_ContactForm' ) ) {
	// Usuń przykładowy formularz tworzony przez wtyczkę przy aktywacji.
	foreach ( WPCF7_ContactForm::find() as $old_form ) {
		if ( 'Contact form 1' === $old_form->title() ) {
			$old_form->delete();
		}
	}
	$form  = WPCF7_ContactForm::get_template();
	$form->set_title( 'Formularz kontaktowy' );
	$props = $form->get_properties();
	$props['form'] = str_replace( '/polityka-prywatnosci/', home_url( '/polityka-prywatnosci/' ), $read( 'formularz-cf7.txt' ) );
	// Komunikaty po polsku (w Playground wtyczka nie ma pobranego tłumaczenia).
	$props['messages'] = array_merge(
		(array) $props['messages'],
		array(
			'mail_sent_ok'     => 'Dziękujemy, wiadomość została wysłana.',
			'mail_sent_ng'     => 'Nie udało się wysłać wiadomości. Spróbuj ponownie później albo zadzwoń.',
			'validation_error' => 'Formularz zawiera błędy. Popraw zaznaczone pola i wyślij ponownie.',
			'spam'             => 'Nie udało się wysłać wiadomości. Spróbuj ponownie później.',
			'accept_terms'     => 'Aby wysłać wiadomość, potwierdź zapoznanie się z polityką prywatności.',
			'invalid_required' => 'To pole jest wymagane.',
			'invalid_too_long' => 'Tekst jest za długi.',
			'invalid_too_short'=> 'Tekst jest za krótki.',
			'invalid_email'    => 'Wpisz poprawny adres e-mail, np. jan@example.com.',
		)
	);
	$form->set_properties( $props );
	$form->save();
	$form_id = (int) $form->id();
}

// 3. Strony: slug => [tytuł, rodzic, kolejność, plik treści].
$pages = array(
	'start'                      => array( 'Strona główna', '', 0, 'start.html' ),
	'o-nas'                      => array( 'O nas', '', 1, 'o-nas.html' ),
	'oferta'                     => array( 'Oferta', '', 2, 'oferta.html' ),
	'terapia-manualna'           => array( 'Terapia manualna', 'oferta', 1, 'terapia-manualna.html' ),
	'rehabilitacja-pooperacyjna' => array( 'Rehabilitacja pooperacyjna', 'oferta', 2, 'rehabilitacja-pooperacyjna.html' ),
	'aktualnosci'                => array( 'Aktualności', '', 3, 'aktualnosci.html' ),
	'kontakt'                    => array( 'Kontakt', '', 4, 'kontakt.html' ),
	'polityka-prywatnosci'       => array( 'Polityka prywatności i cookies', '', 5, 'polityka-prywatnosci.html' ),
);

$ids = array();
foreach ( $pages as $slug => $def ) {
	$content = str_replace(
		array( '__FORM_ID__', '__KONTAKT_URL__' ),
		array( (string) $form_id, esc_url( home_url( '/kontakt/' ) ) ),
		$read( $def[3] )
	);
	$ids[ $slug ] = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $def[0],
				'post_name'    => $slug,
				'post_parent'  => $def[1] ? $ids[ $def[1] ] : 0,
				'menu_order'   => $def[2],
				'post_content' => $content,
			)
		)
	);
}

// 4. Kategorie i wpisy w Aktualnościach.
$cat_porady = (int) wp_insert_term( 'Porady', 'category', array( 'slug' => 'porady' ) )['term_id'];
$cat_news   = (int) wp_insert_term( 'Aktualności gabinetu', 'category', array( 'slug' => 'aktualnosci-gabinetu' ) )['term_id'];
// Domyślna kategoria z instalacji ma angielską nazwę (Playground instaluje WordPressa przed zmianą języka).
wp_update_term( 1, 'category', array( 'name' => 'Bez kategorii', 'slug' => 'bez-kategorii' ) );

$posts = array(
	array( 'Trzy przerwy, które odciążą kark i plecy', 'wpis-1.html', $cat_porady, 'Trzy krótkie przerwy w ciągu dnia i trzy proste ćwiczenia dla osób pracujących przy biurku.' ),
	array( 'Pierwsze tygodnie po operacji kolana', 'wpis-2.html', $cat_porady, 'Na co zwrócić uwagę w pierwszych tygodniach rehabilitacji po operacji kolana.' ),
	array( 'Przyjmujemy także w soboty', 'wpis-3.html', $cat_news, 'Od przyszłego miesiąca nowe godziny przyjęć w soboty od 9:00 do 13:00.' ),
);
$day = 0;
foreach ( $posts as $p ) {
	wp_insert_post(
		wp_slash(
			array(
				'post_type'     => 'post',
				'post_status'   => 'publish',
				'post_title'    => $p[0],
				'post_content'  => $read( $p[1] ),
				'post_excerpt'  => $p[3],
				'post_category' => array( (int) $p[2] ),
				'post_date'     => gmdate( 'Y-m-d H:i:s', time() - ( $day++ * DAY_IN_SECONDS ) ),
			)
		)
	);
}

// 5. Ustawienia: statyczna strona główna, strona wpisów, polityka prywatności, bezpośrednie odnośniki.
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $ids['start'] );
update_option( 'page_for_posts', $ids['aktualnosci'] );
update_option( 'wp_page_for_privacy_policy', $ids['polityka-prywatnosci'] );
update_option( 'timezone_string', 'Europe/Warsaw' );
update_option( 'default_category', $cat_news );

global $wp_rewrite;
$wp_rewrite->set_permalink_structure( '/%postname%/' );
$wp_rewrite->flush_rules( true );

// 6. Menu główne jako wpis wp_navigation z jawnymi linkami (poprawna lista <ul><li>, bez bloku "Lista stron").
$nav_item = function ( $slug, $label ) use ( $ids ) {
	$attrs = wp_json_encode(
		array(
			'label' => $label,
			'type'  => 'page',
			'id'    => (int) $ids[ $slug ],
			'url'   => get_permalink( $ids[ $slug ] ),
			'kind'  => 'post-type',
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	);
	return array( $attrs, $slug );
};
$link = function ( $slug, $label ) use ( $nav_item ) {
	list( $attrs ) = $nav_item( $slug, $label );
	return '<!-- wp:navigation-link ' . $attrs . ' /-->';
};
list( $oferta_attrs ) = $nav_item( 'oferta', 'Oferta' );
$nav  = $link( 'start', 'Strona główna' ) . "\n";
$nav .= $link( 'o-nas', 'O nas' ) . "\n";
$nav .= '<!-- wp:navigation-submenu ' . $oferta_attrs . " -->\n";
$nav .= $link( 'terapia-manualna', 'Terapia manualna' ) . "\n";
$nav .= $link( 'rehabilitacja-pooperacyjna', 'Rehabilitacja pooperacyjna' ) . "\n";
$nav .= "<!-- /wp:navigation-submenu -->\n";
$nav .= $link( 'aktualnosci', 'Aktualności' ) . "\n";
$nav .= $link( 'kontakt', 'Kontakt' ) . "\n";
$nav .= $link( 'polityka-prywatnosci', 'Polityka prywatności i cookies' );
wp_insert_post(
	wp_slash(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'Menu główne',
			'post_name'    => 'menu-glowne',
			'post_content' => $nav,
		)
	)
);
