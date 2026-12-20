<?php
/**
 * Plugin Name: MF Sklep (lab MP3)
 * Description: Drobne dodatki sklepu "Ruch i Zdrowie": informacja o najniższej cenie z 30 dni przed obniżką (dyrektywa Omnibus).
 * Author: Szymon Sosnowski
 * Version: 1.0.0
 * License: GPL-2.0-or-later
 *
 * WooCommerce sam nie zapisuje historii cen, więc nie pokazuje najniższej ceny z 30 dni (L6 B1).
 * Tu najniższa cena jest polem produktu (_mf_omnibus_lowest_30d) uzupełnianym przy ustawianiu promocji.
 * W prawdziwym sklepie lepsza jest wtyczka, która zapisuje historię cen automatycznie (np. "Omnibus" z wordpress.org).
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_get_price_html', 'mf_sklep_omnibus_price_html', 20, 2 );

/**
 * Dopisuje pod ceną promocyjną najniższą cenę z 30 dni przed obniżką.
 *
 * @param string     $html    HTML ceny.
 * @param WC_Product $product Produkt.
 * @return string
 */
function mf_sklep_omnibus_price_html( $html, $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
		return $html;
	}
	$lowest = $product->get_meta( '_mf_omnibus_lowest_30d' );
	if ( '' === $lowest ) {
		return $html;
	}
	$price = wc_price( wc_get_price_to_display( $product, array( 'price' => (float) $lowest ) ) );
	return $html . '<small class="mf-omnibus">' . sprintf(
		/* translators: %s: cena */
		esc_html__( 'Najniższa cena z 30 dni przed obniżką: %s', 'mf-sklep' ),
		wp_kses_post( $price )
	) . '</small>';
}

add_action( 'wp_head', 'mf_sklep_omnibus_css' );

/** Styl informacji o najniższej cenie: w nowej linii, kontrast 7,8:1 na białym tle. */
function mf_sklep_omnibus_css() {
	echo '<style id="mf-sklep">.mf-omnibus{display:block;font-size:.8rem;color:#4a5560;margin-top:.25rem}</style>' . "\n";
}
