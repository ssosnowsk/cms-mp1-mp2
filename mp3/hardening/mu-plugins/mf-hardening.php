<?php
/**
 * Plugin Name: MF Hardening (lab)
 * Description: Drobne utwardzenia (L7 B2, L8): ukrycie wersji, ogólny komunikat logowania, limit nieudanych logowań, brak listy użytkowników w REST API, blokada ?author=N i flagi Secure/SameSite ciasteczek sklepu.
 * Author: Szymon Sosnowski
 * Version: 1.2.0
 * License: GPL-2.0-or-later
 * Text Domain: mf-hardening
 *
 * Ukrycie wersji i ogólny komunikat to tylko UTRUDNIENIA (security by obscurity): atakujący i tak
 * rozpozna wersję po plikach i zachowaniu, a podatny komponent dalej będzie podatny.
 * Prawdziwą ochroną są aktualizacje, 2FA, limit prób logowania i najmniejsze uprawnienia.
 */

defined( 'ABSPATH' ) || exit;

// 1. Usuń <meta name="generator"> z <head> (WordPress i WooCommerce) i z kanałów RSS.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// 2. Jeden komunikat dla złego loginu i złego hasła (nie zdradza, czy konto istnieje).
add_filter( 'login_errors', 'mf_generic_login_error' );
/**
 * @param string $error Oryginalny komunikat.
 * @return string
 */
function mf_generic_login_error( $error ) {
	if ( mf_login_is_locked( mf_login_ip() ) ) {
		return esc_html__( 'Zbyt wiele nieudanych prób logowania. Spróbuj ponownie za 20 minut.', 'mf-hardening' );
	}
	return esc_html__( 'Nieprawidłowe dane logowania.', 'mf-hardening' );
}
// Ten sam komunikat w formularzu logowania WooCommerce (Moje konto).
add_filter(
	'woocommerce_add_error',
	static function ( $message ) {
		return ( did_action( 'wp_login_failed' ) && ! mf_login_is_locked( mf_login_ip() ) ) ? mf_generic_login_error( $message ) : $message;
	}
);

// 3. Limit nieudanych logowań: 5 prób w 15 minut z jednego IP = blokada na 20 minut.
// Działa dla wp-login.php, logowania WooCommerce i XML-RPC (wszystkie używają wp_authenticate()).
// Gdy zainstalowana jest wtyczka Limit Login Attempts Reloaded (wordpress.org), ten mechanizm się wyłącza.
const MF_LOGIN_MAX_FAILS = 5;
const MF_LOGIN_WINDOW    = 15 * MINUTE_IN_SECONDS;
const MF_LOGIN_LOCKOUT   = 20 * MINUTE_IN_SECONDS;

/** Adres IP klienta (bez ufania nagłówkom X-Forwarded-For, które łatwo podrobić). */
function mf_login_ip() {
	return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '0.0.0.0';
}

/** Czy aktywna jest pełna wtyczka do limitu logowań. */
function mf_login_limiter_external() {
	return defined( 'LLA_PLUGIN_URL' ) || class_exists( 'LimitLoginAttempts' );
}

/**
 * @param string $ip Adres IP.
 * @return bool
 */
function mf_login_is_locked( $ip ) {
	return ! mf_login_limiter_external() && (bool) get_transient( 'mf_ll_lock_' . md5( $ip ) );
}

add_filter(
	'authenticate',
	static function ( $user ) {
		if ( mf_login_is_locked( mf_login_ip() ) ) {
			return new WP_Error( 'mf_too_many_retries', esc_html__( 'Zbyt wiele nieudanych prób logowania. Spróbuj ponownie za 20 minut.', 'mf-hardening' ) );
		}
		return $user;
	},
	99
);

add_action(
	'wp_login_failed',
	static function () {
		if ( mf_login_limiter_external() ) {
			return;
		}
		$ip    = mf_login_ip();
		$key   = 'mf_ll_fails_' . md5( $ip );
		$fails = (int) get_transient( $key ) + 1;
		set_transient( $key, $fails, MF_LOGIN_WINDOW );
		if ( $fails >= MF_LOGIN_MAX_FAILS ) {
			set_transient( 'mf_ll_lock_' . md5( $ip ), time(), MF_LOGIN_LOCKOUT );
			delete_transient( $key );
			error_log( sprintf( '[mf-hardening] blokada logowania dla IP %s po %d nieudanych próbach', $ip, $fails ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		}
	}
);

// 4. Brak listy użytkowników w REST API dla niezalogowanych (enumeracja loginów, L8 F-03).
// Sprawdzone: motyw mojafirma i WooCommerce nie korzystają z tego endpointu na froncie.
add_filter(
	'rest_endpoints',
	static function ( $endpoints ) {
		if ( ! is_user_logged_in() ) {
			unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
		}
		return $endpoints;
	}
);

// 5. Blokada enumeracji przez ?author=N (przekierowanie ujawnia login w adresie /author/login/).
add_action(
	'template_redirect',
	static function () {
		if ( ! is_admin() && isset( $_GET['author'] ) && ! is_user_logged_in() ) { // phpcs:ignore WordPress.Security.NonceVerification
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);
// Archiwa autorów nie są używane na stronie gabinetu – zwracamy 404 zamiast /author/login/.
add_action(
	'template_redirect',
	static function () {
		if ( is_author() && ! is_user_logged_in() ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
		}
	}
);

// 6. Ciasteczka WooCommerce (L8, ZAP: "Cookie Without Secure Flag", "Cookie without SameSite").
// Sklep działa wyłącznie po HTTPS, więc wszystkie ciasteczka sklepu mają flagę Secure i SameSite=Lax.
// HttpOnly NIE ustawiamy dla woocommerce_cart_hash / woocommerce_items_in_cart – czyta je JavaScript koszyka;
// nie zawierają danych osobowych (ryzyko zaakceptowane, raport F-10).
add_filter(
	'woocommerce_set_cookie_options',
	static function ( $options ) {
		if ( is_ssl() ) {
			$options['secure'] = true;
		}
		$options['samesite'] = 'Lax';
		return $options;
	}
);
