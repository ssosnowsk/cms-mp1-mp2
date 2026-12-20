<?php
/**
 * Skrypt zasilający sklepu (MP3, L6) – "Ruch i Zdrowie".
 * Uruchamiany PO skrypcie z MP1 (tools/mp1/seed.php), z blueprintu woo.json (krok runPHP)
 * albo w kontenerze: wp eval-file wp-content/mf-seed-sklep/seed-sklep.php
 *
 * Robi: ustawienia sklepu (PL, PLN, ceny brutto), klasy i stawki VAT 23/8/5%, kategorie,
 * 9 produktów (2 wariantowe), strefę wysyłki "Polska", płatności testowe, strony prawne,
 * menu, kupon i promocję (B1) oraz dwa konta klientów do zamówień testowych.
 */
if ( ! defined( 'ABSPATH' ) ) {
	require_once '/wordpress/wp-load.php';
}
if ( ! class_exists( 'WooCommerce' ) ) {
	exit( "Brak aktywnego WooCommerce.\n" );
}

$dir  = WP_CONTENT_DIR . '/mf-seed-sklep/';
$read = static function ( $file ) use ( $dir ) {
	return file_get_contents( $dir . $file );
};

// ---------------------------------------------------------------------------
// 1. Ustawienia ogólne sklepu (G1): Polska, PLN, ceny brutto, format ceny po polsku.
// ---------------------------------------------------------------------------
$options = array(
	'woocommerce_store_address'            => 'ul. Przykładowa 12',
	'woocommerce_store_city'               => 'Miasto',
	'woocommerce_store_postcode'           => '00-000',
	'woocommerce_default_country'          => 'PL',
	'woocommerce_allowed_countries'        => 'specific',
	'woocommerce_specific_allowed_countries' => array( 'PL' ),
	'woocommerce_ship_to_countries'        => '',
	'woocommerce_currency'                 => 'PLN',
	'woocommerce_currency_pos'             => 'right_space',
	'woocommerce_price_thousand_sep'       => ' ',
	'woocommerce_price_decimal_sep'        => ',',
	'woocommerce_price_num_decimals'       => 2,
	'woocommerce_calc_taxes'               => 'yes',
	'woocommerce_prices_include_tax'       => 'yes',   // ceny wpisujemy brutto (B2C)
	'woocommerce_tax_based_on'             => 'base',  // cena brutto nie zmienia się od adresu klienta
	'woocommerce_tax_display_shop'         => 'incl',
	'woocommerce_tax_display_cart'         => 'incl',
	'woocommerce_tax_total_display'        => 'itemized', // osobno 23% / 8% / 5% w podsumowaniu
	'woocommerce_price_display_suffix'     => 'brutto',
	'woocommerce_weight_unit'              => 'kg',
	'woocommerce_dimension_unit'           => 'cm',
	'woocommerce_manage_stock'             => 'yes',
	'woocommerce_enable_guest_checkout'    => 'yes',
	'woocommerce_enable_checkout_login_reminder' => 'yes',
	'woocommerce_enable_signup_and_login_from_checkout' => 'yes',
	'woocommerce_enable_myaccount_registration' => 'yes',
	'woocommerce_coming_soon'              => 'no',    // sklep widoczny (nowe instalacje startują w trybie "wkrótce")
	'woocommerce_allow_tracking'           => 'no',    // bez wysyłania danych o użyciu (RODO)
	'woocommerce_show_marketplace_suggestions' => 'no',
	'woocommerce_feature_order_attribution_enabled' => 'no', // bez cookies sbjs_* (atrybucja = śledzenie)
	'woocommerce_onboarding_profile'       => array( 'completed' => true, 'skipped' => true ),
	'woocommerce_task_list_hidden'         => 'yes',
	'woocommerce_erasure_request_removes_order_data' => 'no',  // zamówienia trzymamy dla celów podatkowych
	'woocommerce_registration_privacy_policy_text' => 'Twoje dane osobowe wykorzystamy do prowadzenia konta i realizacji zamówień, zgodnie z [privacy_policy].',
	'woocommerce_checkout_privacy_policy_text' => 'Twoje dane osobowe wykorzystamy do realizacji zamówienia, zgodnie z [privacy_policy].',
	'woocommerce_checkout_terms_and_conditions_checkbox_text' => 'Przeczytałem(-am) i akceptuję [terms]',
	'show_avatars'                         => 0,      // bez Gravatara: e-mail (skrót) klienta nie trafia do zewnętrznej usługi poza EOG
);
foreach ( $options as $key => $value ) {
	update_option( $key, $value );
}
// Polskie adresy produktów i kategorii (/produkt/..., /kategoria-produktu/...).
update_option(
	'woocommerce_permalinks',
	array( 'product_base' => 'produkt', 'category_base' => 'kategoria-produktu', 'tag_base' => 'tag-produktu', 'attribute_base' => '', 'use_verbose_page_rules' => false )
);

// ---------------------------------------------------------------------------
// 2. Strony WooCommerce (sklep, koszyk, zamówienie, moje konto) po polsku.
// ---------------------------------------------------------------------------
WC_Install::create_pages();
$wc_pages = array(
	'shop'      => array( 'Sklep', 'sklep' ),
	'cart'      => array( 'Koszyk', 'koszyk' ),
	'checkout'  => array( 'Zamówienie', 'zamowienie' ),
	'myaccount' => array( 'Moje konto', 'moje-konto' ),
);
foreach ( $wc_pages as $key => $def ) {
	$pid = wc_get_page_id( $key );
	if ( $pid > 0 ) {
		wp_update_post( array( 'ID' => $pid, 'post_title' => $def[0], 'post_name' => $def[1] ) );
	}
}
// Checkout blokowy: wymagane pole wyboru akceptacji regulaminu (G5).
// WooCommerce 9.x+: atrybut termsCheckbox bloku "Akcje"; starsze wersje: osobny blok checkout-terms-block.
$checkout_id = wc_get_page_id( 'checkout' );
$checkout    = get_post_field( 'post_content', $checkout_id );
$checkout    = preg_replace( '/<!-- wp:woocommerce\/checkout-actions-block( \{[^}]*\})? -->/', '<!-- wp:woocommerce/checkout-actions-block {"showTerms":true,"termsCheckbox":true} -->', $checkout );
$checkout    = str_replace( '<!-- wp:woocommerce/checkout-terms-block /-->', '<!-- wp:woocommerce/checkout-terms-block {"checkbox":true} /-->', $checkout );
wp_update_post( array( 'ID' => $checkout_id, 'post_content' => wp_slash( $checkout ) ) );
// Domyślny szkic "Refund and Returns Policy" zastępuje nasza strona o prawie odstąpienia.
$refund = get_page_by_path( 'refund_returns' );
if ( $refund ) {
	wp_delete_post( $refund->ID, true );
}

// ---------------------------------------------------------------------------
// 3. Strony prawne (G5) i polityka prywatności rozszerzona o sklep.
// ---------------------------------------------------------------------------
$legal = array(
	'regulamin-sklepu'           => array( 'Regulamin sklepu', 'regulamin-sklepu.html', 10 ),
	'prawo-odstapienia-od-umowy' => array( 'Prawo odstąpienia od umowy', 'prawo-odstapienia-od-umowy.html', 11 ),
	'dostawa-i-platnosci'        => array( 'Dostawa i płatności', 'dostawa-i-platnosci.html', 12 ),
);
$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
$ids        = array();
foreach ( $legal as $slug => $def ) {
	$existing     = get_page_by_path( $slug );
	$ids[ $slug ] = $existing ? $existing->ID : wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $def[0],
			'post_name'   => $slug,
			'menu_order'  => $def[2],
		)
	);
}
$replace = array(
	'__DOSTAWA_URL__'     => esc_url( get_permalink( $ids['dostawa-i-platnosci'] ) ),
	'__ODSTAPIENIE_URL__' => esc_url( get_permalink( $ids['prawo-odstapienia-od-umowy'] ) ),
	'__PRYWATNOSC_URL__'  => esc_url( get_permalink( $privacy_id ) ),
);
foreach ( $legal as $slug => $def ) {
	wp_update_post( array( 'ID' => $ids[ $slug ], 'post_content' => wp_slash( strtr( $read( $def[1] ), $replace ) ) ) );
}
if ( $privacy_id ) {
	wp_update_post( array( 'ID' => $privacy_id, 'post_content' => wp_slash( $read( 'polityka-prywatnosci.html' ) ) ) );
}
update_option( 'woocommerce_terms_page_id', $ids['regulamin-sklepu'] );

// ---------------------------------------------------------------------------
// 4. VAT (G3): klasy "VAT 8%" i "VAT 5%" + stawki dla Polski. Standardowa klasa = 23%.
// ---------------------------------------------------------------------------
foreach ( WC_Tax::get_tax_class_slugs() as $old_slug ) {
	WC_Tax::delete_tax_class_by( 'slug', $old_slug ); // usuwa domyślne "Reduced rate" i "Zero rate"
}
WC_Tax::create_tax_class( 'VAT 8%', 'vat-8' );
WC_Tax::create_tax_class( 'VAT 5%', 'vat-5' );
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->prefix}woocommerce_tax_rates" );
$rates = array(
	array( '23.0000', 'VAT 23%', '' ),
	array( '8.0000', 'VAT 8%', 'vat-8' ),
	array( '5.0000', 'VAT 5%', 'vat-5' ),
);
foreach ( $rates as $i => $r ) {
	WC_Tax::_insert_tax_rate(
		array(
			'tax_rate_country'  => 'PL',
			'tax_rate'          => $r[0],
			'tax_rate_name'     => $r[1],
			'tax_rate_priority' => 1,
			'tax_rate_compound' => 0,
			'tax_rate_shipping' => '' === $r[2] ? 1 : 0, // dostawa opodatkowana stawką podstawową
			'tax_rate_order'    => $i,
			'tax_rate_class'    => $r[2],
		)
	);
}

// ---------------------------------------------------------------------------
// 5. Kategorie (G3).
// ---------------------------------------------------------------------------
$uncat = get_term_by( 'slug', 'uncategorized', 'product_cat' );
if ( $uncat ) {
	wp_update_term( $uncat->term_id, 'product_cat', array( 'name' => 'Bez kategorii', 'slug' => 'bez-kategorii' ) );
}
$cats = array();
foreach ( array(
	'akcesoria-do-cwiczen' => array( 'Akcesoria do ćwiczeń', 'Sprzęt do ćwiczeń w domu, polecany przez naszych fizjoterapeutów.' ),
	'wyroby-medyczne'      => array( 'Wyroby medyczne i ortopedia', 'Stabilizatory, kołnierze i taśmy. Dobór warto skonsultować z fizjoterapeutą.' ),
	'ksiazki'              => array( 'Książki i poradniki', 'Poradniki z ćwiczeniami dla pacjentów.' ),
) as $slug => $def ) {
	$term          = term_exists( $slug, 'product_cat' );
	$term          = $term ? $term : wp_insert_term( $def[0], 'product_cat', array( 'slug' => $slug, 'description' => $def[1] ) );
	$cats[ $slug ] = (int) $term['term_id'];
}

// ---------------------------------------------------------------------------
// 6. Zdjęcia produktów: własne ilustracje (CC0) z tekstem alternatywnym.
// ---------------------------------------------------------------------------
require_once ABSPATH . 'wp-admin/includes/image.php';
$image = static function ( $file, $alt ) use ( $dir ) {
	$upload = wp_upload_bits( $file, null, file_get_contents( $dir . 'obrazy/' . $file ) );
	$att_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/png',
			'post_title'     => $alt,
			'post_excerpt'   => 'Ilustracja poglądowa (własna, CC0, przygotowana z pomocą AI).',
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	wp_update_attachment_metadata( $att_id, wp_generate_attachment_metadata( $att_id, $upload['file'] ) );
	update_post_meta( $att_id, '_wp_attachment_image_alt', $alt );
	return $att_id;
};

// ---------------------------------------------------------------------------
// 7. Produkty proste (G3): nazwa, SKU, cena brutto, klasa VAT, stan, kategoria, zdjęcie.
// ---------------------------------------------------------------------------
$simple = array(
	array( 'Mata do ćwiczeń 180 × 60 cm', 'RZ-MATA-180', '129.00', '', 25, 'akcesoria-do-cwiczen', 'mata-do-cwiczen.png', 'Zwinięta granatowa mata do ćwiczeń', 'Antypoślizgowa mata o grubości 8 mm do ćwiczeń w domu. Łatwa do zwinięcia i umycia.', 1.2 ),
	array( 'Piłka do masażu z kolcami 8 cm', 'RZ-PILKA-8', '24.99', '', 60, 'akcesoria-do-cwiczen', 'pilka-do-masazu.png', 'Pomarańczowa piłka do masażu z drobnymi wypustkami', 'Do automasażu stóp, łydek i mięśni pośladkowych. Twardość średnia.', 0.15 ),
	array( 'Wałek do automasażu (roller) 33 cm', 'RZ-ROLLER-33', '79.00', '', 30, 'akcesoria-do-cwiczen', 'walek-do-automasazu.png', 'Niebieski wałek do automasażu z żłobieniami', 'Wałek z pianki EVA do rozluźniania mięśni ud, pleców i łydek.', 0.5 ),
	array( 'Kołnierz ortopedyczny miękki', 'RZ-KOLNIERZ-M', '49.00', 'vat-8', 15, 'wyroby-medyczne', 'kolnierz-ortopedyczny.png', 'Beżowy miękki kołnierz ortopedyczny na szyję', 'Miękki kołnierz piankowy odciążający odcinek szyjny. Wyrób medyczny – stosuj zgodnie z zaleceniem specjalisty.', 0.2 ),
	array( 'Taśma do kinesiotapingu 5 cm × 5 m', 'RZ-KINESIO-5', '34.90', 'vat-8', 40, 'wyroby-medyczne', 'tasma-kinesio.png', 'Pomarańczowa rolka taśmy do kinesiotapingu', 'Elastyczna taśma bawełniana z klejem akrylowym. Wyrób medyczny. Otwartej rolki nie można zwrócić ze względów higienicznych.', 0.1 ),
	array( 'Zdrowy kręgosłup. Ćwiczenia na co dzień (książka)', 'RZ-KS-KREGOSLUP', '39.90', 'vat-5', 20, 'ksiazki', 'ksiazka-zdrowy-kregoslup.png', 'Okładka książki „Zdrowy kręgosłup. Ćwiczenia na co dzień”', 'Poradnik z 40 ćwiczeniami dla osób pracujących przy biurku (tytuł fikcyjny).', 0.4 ),
	array( 'Po operacji kolana. Poradnik pacjenta (książka)', 'RZ-KS-KOLANO', '44.90', 'vat-5', 12, 'ksiazki', 'ksiazka-po-operacji-kolana.png', 'Okładka książki „Po operacji kolana. Poradnik pacjenta”', 'Etapy rehabilitacji po rekonstrukcji więzadła i endoprotezie kolana (tytuł fikcyjny).', 0.4 ),
);
$product_ids = array();
foreach ( $simple as $p ) {
	if ( wc_get_product_id_by_sku( $p[1] ) ) {
		continue;
	}
	$product = new WC_Product_Simple();
	$product->set_name( $p[0] );
	$product->set_sku( $p[1] );
	$product->set_regular_price( $p[2] );
	$product->set_tax_status( 'taxable' );
	$product->set_tax_class( $p[3] );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( $p[4] );
	$product->set_category_ids( array( $cats[ $p[5] ] ) );
	$product->set_image_id( $image( $p[6], $p[7] ) );
	$product->set_description( $p[8] . "\n\nIlustracja produktu jest poglądowa (grafika własna przygotowana z pomocą AI)." );
	$product->set_short_description( $p[8] );
	$product->set_weight( (string) $p[9] );
	$product_ids[ $p[1] ] = $product->save();
}

// ---------------------------------------------------------------------------
// 8. Produkty wariantowe (G3): taśma oporowa (opór) i stabilizator kolana (rozmiar).
// ---------------------------------------------------------------------------
$variable = array(
	array(
		'name'  => 'Taśma oporowa (zestaw do ćwiczeń)',
		'sku'   => 'RZ-TASMA',
		'tax'   => '',
		'cat'   => 'akcesoria-do-cwiczen',
		'img'   => array( 'tasma-oporowa.png', 'Pomarańczowa elastyczna taśma oporowa zwinięta w pętlę' ),
		'desc'  => 'Lateksowa taśma oporowa 2 m do ćwiczeń wzmacniających. Wybierz poziom oporu.',
		'attr'  => array( 'Opór', array( 'Lekki', 'Średni', 'Mocny' ) ),
		'vars'  => array( // wartość => [SKU, cena, stan]
			'Lekki'  => array( 'RZ-TASMA-L', '29.00', 20 ),
			'Średni' => array( 'RZ-TASMA-S', '32.00', 15 ),
			'Mocny'  => array( 'RZ-TASMA-M', '35.00', 0 ), // brak w magazynie – test komunikatu
		),
	),
	array(
		'name'  => 'Stabilizator stawu kolanowego',
		'sku'   => 'RZ-STAB-KOLANO',
		'tax'   => 'vat-8',
		'cat'   => 'wyroby-medyczne',
		'img'   => array( 'stabilizator-kolana.png', 'Granatowy stabilizator kolana z otworem na rzepkę i dwoma paskami' ),
		'desc'  => 'Stabilizator z otworem na rzepkę i paskami na rzepy. Wyrób medyczny – rozmiar dobierz według obwodu kolana.',
		'attr'  => array( 'Rozmiar', array( 'S', 'M', 'L' ) ),
		'vars'  => array(
			'S' => array( 'RZ-STAB-S', '119.00', 5 ),
			'M' => array( 'RZ-STAB-M', '119.00', 8 ),
			'L' => array( 'RZ-STAB-L', '129.00', 4 ),
		),
	),
);
foreach ( $variable as $v ) {
	if ( wc_get_product_id_by_sku( $v['sku'] ) ) {
		continue;
	}
	$attribute = new WC_Product_Attribute();
	$attribute->set_name( $v['attr'][0] );
	$attribute->set_options( $v['attr'][1] );
	$attribute->set_visible( true );
	$attribute->set_variation( true );

	$parent = new WC_Product_Variable();
	$parent->set_name( $v['name'] );
	$parent->set_sku( $v['sku'] );
	$parent->set_tax_class( $v['tax'] );
	$parent->set_category_ids( array( $cats[ $v['cat'] ] ) );
	$parent->set_image_id( $image( $v['img'][0], $v['img'][1] ) );
	$parent->set_description( $v['desc'] . "\n\nIlustracja produktu jest poglądowa (grafika własna przygotowana z pomocą AI)." );
	$parent->set_short_description( $v['desc'] );
	$parent->set_attributes( array( $attribute ) );
	$parent_id = $parent->save();

	$attr_key = sanitize_title( $v['attr'][0] );
	foreach ( $v['vars'] as $value => $def ) {
		$variation = new WC_Product_Variation();
		$variation->set_parent_id( $parent_id );
		$variation->set_attributes( array( $attr_key => $value ) );
		$variation->set_sku( $def[0] );
		$variation->set_regular_price( $def[1] );
		$variation->set_tax_class( 'parent' );
		$variation->set_manage_stock( true );       // stan magazynu osobno dla każdego wariantu
		$variation->set_stock_quantity( $def[2] );
		$variation->save();
	}
	WC_Product_Variable::sync( $parent_id );
	$product_ids[ $v['sku'] ] = $parent_id;
}

// ---------------------------------------------------------------------------
// 9. Wysyłka (G4): strefa "Polska" – kurier 15,99 zł brutto, odbiór osobisty 0 zł, darmowa od 199 zł.
// Koszt wysyłki WooCommerce wpisuje się NETTO: 13,00 zł + 23% VAT = 15,99 zł brutto.
// ---------------------------------------------------------------------------
foreach ( WC_Shipping_Zones::get_zones() as $z ) {
	if ( 'Polska' === $z['zone_name'] ) {
		WC_Shipping_Zones::delete_zone( $z['id'] );
	}
}
$zone = new WC_Shipping_Zone();
$zone->set_zone_name( 'Polska' );
$zone->add_location( 'PL', 'country' );
$zone->save();

$instance = $zone->add_shipping_method( 'flat_rate' );
update_option( "woocommerce_flat_rate_{$instance}_settings", array( 'title' => 'Kurier', 'tax_status' => 'taxable', 'cost' => '13.00' ) );
$instance = $zone->add_shipping_method( 'local_pickup' );
update_option( "woocommerce_local_pickup_{$instance}_settings", array( 'title' => 'Odbiór osobisty w gabinecie', 'tax_status' => 'none', 'cost' => '0' ) );
$instance = $zone->add_shipping_method( 'free_shipping' );
update_option( "woocommerce_free_shipping_{$instance}_settings", array( 'title' => 'Darmowa dostawa kurierem (od 199 zł)', 'requires' => 'min_amount', 'min_amount' => '199', 'ignore_discounts' => 'no' ) );
WC_Cache_Helper::get_transient_version( 'shipping', true );

// ---------------------------------------------------------------------------
// 10. Płatności testowe (G4): przelew (fikcyjny rachunek) i płatność przy odbiorze. Bez prawdziwych kart.
// ---------------------------------------------------------------------------
update_option(
	'woocommerce_bacs_settings',
	array(
		'enabled'      => 'yes',
		'title'        => 'Przelew tradycyjny',
		'description'  => 'Wpłać na rachunek podany w e-mailu z potwierdzeniem. W tytule wpisz numer zamówienia. (Sklep testowy – rachunek fikcyjny.)',
		'instructions' => 'W tytule przelewu wpisz numer zamówienia. Zamówienie wyślemy po zaksięgowaniu wpłaty.',
	)
);
update_option(
	'woocommerce_bacs_accounts',
	array( array( 'account_name' => 'Ruch i Zdrowie (fikcyjny)', 'account_number' => '00 0000 0000 0000 0000 0000 0000', 'bank_name' => 'Bank Testowy', 'sort_code' => '', 'iban' => 'PL00000000000000000000000000', 'bic' => 'TESTPLPW' ) )
);
update_option(
	'woocommerce_cod_settings',
	array(
		'enabled'            => 'yes',
		'title'              => 'Płatność przy odbiorze',
		'description'        => 'Zapłacisz gotówką lub kartą kurierowi albo w gabinecie przy odbiorze osobistym.',
		'instructions'       => 'Zapłać przy odbiorze paczki.',
		'enable_for_methods' => array(),
		'enable_for_virtual' => 'no',
	)
);
update_option( 'woocommerce_cheque_settings', array( 'enabled' => 'no' ) );
update_option( 'woocommerce_gateway_order', array( 'bacs' => 0, 'cod' => 1, 'cheque' => 2 ) );

// ---------------------------------------------------------------------------
// 11. B1: kupon -10% na akcesoria (1 użycie na klienta) i promocja z datą końca na macie.
// ---------------------------------------------------------------------------
if ( ! wc_get_coupon_id_by_code( 'RUCH10' ) ) {
	$coupon = new WC_Coupon();
	$coupon->set_code( 'RUCH10' );
	$coupon->set_description( 'B1 (L6): -10% na kategorię Akcesoria do ćwiczeń, 1 użycie na klienta.' );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 10 );
	$coupon->set_product_categories( array( $cats['akcesoria-do-cwiczen'] ) );
	$coupon->set_usage_limit_per_user( 1 );
	$coupon->set_individual_use( true );
	$coupon->set_date_expires( strtotime( '+60 days' ) );
	$coupon->save();
}
$mata = wc_get_product( wc_get_product_id_by_sku( 'RZ-MATA-180' ) );
if ( $mata ) {
	$mata->set_sale_price( '109.00' );
	$mata->set_date_on_sale_from( strtotime( 'today' ) );
	$mata->set_date_on_sale_to( strtotime( '+30 days 23:59:59' ) );
	$mata->update_meta_data( '_mf_omnibus_lowest_30d', '129.00' ); // najniższa cena z 30 dni przed obniżką
	$mata->save();
}

// ---------------------------------------------------------------------------
// 12. Strona główna (polecane produkty) i menu główne z pozycją "Sklep".
// ---------------------------------------------------------------------------
$start_id = (int) get_option( 'page_on_front' );
if ( $start_id && false === strpos( get_post_field( 'post_content', $start_id ), '[products' ) ) {
	$shop_block = "\n\n<!-- wp:heading {\"textAlign\":\"center\"} -->\n<h2 class=\"wp-block-heading has-text-align-center\">Polecane w naszym sklepie</h2>\n<!-- /wp:heading -->\n\n"
		. "<!-- wp:shortcode -->\n[products limit=\"4\" columns=\"4\" orderby=\"popularity\"]\n<!-- /wp:shortcode -->\n\n"
		. "<!-- wp:buttons {\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} -->\n<div class=\"wp-block-buttons\"><!-- wp:button -->\n<div class=\"wp-block-button\"><a class=\"wp-block-button__link wp-element-button\" href=\"" . esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ) . "\">Przejdź do sklepu</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->";
	wp_update_post( array( 'ID' => $start_id, 'post_content' => wp_slash( get_post_field( 'post_content', $start_id ) . $shop_block ) ) );
}

$nav_link = static function ( $page_id, $label ) {
	return '<!-- wp:navigation-link ' . wp_json_encode(
		array( 'label' => $label, 'type' => 'page', 'id' => (int) $page_id, 'url' => get_permalink( $page_id ), 'kind' => 'post-type' ),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . ' /-->';
};
$p    = static function ( $path ) {
	$page = get_page_by_path( $path );
	return $page ? $page->ID : 0;
};
$nav  = $nav_link( $p( 'start' ), 'Strona główna' ) . "\n" . $nav_link( $p( 'o-nas' ), 'O nas' ) . "\n";
$nav .= '<!-- wp:navigation-submenu ' . wp_json_encode( array( 'label' => 'Oferta', 'type' => 'page', 'id' => $p( 'oferta' ), 'url' => get_permalink( $p( 'oferta' ) ), 'kind' => 'post-type' ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . " -->\n";
$nav .= $nav_link( $p( 'oferta/terapia-manualna' ), 'Terapia manualna' ) . "\n" . $nav_link( $p( 'oferta/rehabilitacja-pooperacyjna' ), 'Rehabilitacja pooperacyjna' ) . "\n<!-- /wp:navigation-submenu -->\n";
$nav .= $nav_link( wc_get_page_id( 'shop' ), 'Sklep' ) . "\n" . $nav_link( $p( 'aktualnosci' ), 'Aktualności' ) . "\n" . $nav_link( $p( 'kontakt' ), 'Kontakt' );
$menu = get_posts( array( 'post_type' => 'wp_navigation', 'name' => 'menu-glowne', 'numberposts' => 1, 'post_status' => 'publish' ) );
if ( $menu ) {
	wp_update_post( array( 'ID' => $menu[0]->ID, 'post_content' => wp_slash( $nav ) ) );
}

// ---------------------------------------------------------------------------
// 13. Konta testowe klientów do zamówień (G5) i testu kontroli dostępu (L8 B1). Hasła tylko laboratoryjne.
// ---------------------------------------------------------------------------
foreach ( array(
	array( 'klient-a', 'klient.a@ruchizdrowie.example', 'Anna', 'Klientka' ),
	array( 'klient-b', 'klient.b@ruchizdrowie.example', 'Bartek', 'Klient' ),
) as $c ) {
	if ( username_exists( $c[0] ) ) {
		continue;
	}
	$uid = wc_create_new_customer( $c[1], $c[0], 'Lab-Klient-2026!' );
	if ( ! is_wp_error( $uid ) ) {
		$customer = new WC_Customer( $uid );
		$customer->set_first_name( $c[2] );
		$customer->set_last_name( $c[3] );
		$customer->set_display_name( $c[2] );
		foreach ( array( 'billing', 'shipping' ) as $type ) {
			$customer->{"set_{$type}_first_name"}( $c[2] );
			$customer->{"set_{$type}_last_name"}( $c[3] );
			$customer->{"set_{$type}_address_1"}( 'ul. Testowa 1' );
			$customer->{"set_{$type}_city"}( 'Miasto' );
			$customer->{"set_{$type}_postcode"}( '00-001' );
			$customer->{"set_{$type}_country"}( 'PL' );
		}
		$customer->set_billing_email( $c[1] );
		$customer->set_billing_phone( '+48600000001' );
		$customer->save();
	}
}

flush_rewrite_rules( true );
echo "Sklep gotowy: " . count( wc_get_products( array( 'limit' => -1, 'return' => 'ids' ) ) ) . " produktów.\n";
