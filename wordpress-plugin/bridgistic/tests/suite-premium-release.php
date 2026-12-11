<?php
/**
 * Render the subscription-only Premium view and exercise an issued lifetime key
 * using fixture data and stubbed HTTP; this test never calls a live service.
 *
 * @package Bridgistic
 */

declare( strict_types=1 );

require_once BRIDGISTIC_DIR . 'includes/class-license-link.php';
require_once BRIDGISTIC_DIR . 'includes/class-license.php';
require_once BRIDGISTIC_DIR . 'admin/class-bridgistic-page.php';
require_once BRIDGISTIC_DIR . 'admin/class-bridgistic-premium-page.php';

use Bridgistic\Admin\PremiumPage;
use Bridgistic\License;
use Bridgistic\LicenseLink;

bridgistic_suite( 'premium-release' );

// Minimal view-only stubs; all license decisions use the plugin's real classes.
function esc_html_e( string $text, string $domain = '' ): void {
	echo esc_html( $text );
}

function esc_attr( string $text ): string {
	return esc_html( $text );
}

function esc_attr__( string $text, string $domain = '' ): string {
	return esc_attr( $text );
}

function esc_url( string $url ): string {
	return esc_html( $url );
}

function esc_js( string $text ): string {
	return esc_html( $text );
}

function wp_nonce_field( string $action ): void {
	echo '<input type="hidden" name="_wpnonce" value="fixture-nonce" />';
}

$premium_render = static function (): string {
	$page = new PremiumPage( 'bridgistic-premium', 'Premium Features' );
	$method = new ReflectionMethod( $page, 'data' );
	if ( PHP_VERSION_ID < 80100 ) {
		$method->setAccessible( true );
	}
	$data = $method->invoke( $page );
	ob_start();
	require BRIDGISTIC_DIR . 'admin/views/premium.php';
	return (string) ob_get_clean();
};

$premium_prior_options = $GLOBALS['__options'];
$premium_prior_http    = $GLOBALS['__http_responses'] ?? array();
$premium_prior_cron    = $GLOBALS['__cron'] ?? array();
try {
	delete_option( LicenseLink::OPTION );
	$free_view = $premium_render();
	check( str_contains( $free_view, 'New Bridgistic Pro subscriptions are monthly ($12/month)' ), 'unlicensed Premium view presents monthly-only new subscriptions' );
	check( ! str_contains( $free_view, '$99/year' ) && ! str_contains( $free_view, 'yearly Bridgistic Pro subscription' ), 'unlicensed Premium view does not advertise yearly acquisition' );
	check( str_contains( $free_view, 'Existing yearly and lifetime licenses keep their current terms and entitlements.' ), 'Premium view preserves existing yearly and lifetime plan terms' );
	check( str_contains( $free_view, 'href="https://pay.bridgistic.app/"' ), 'unlicensed Premium routes to the public subscription page' );
	check( str_contains( $free_view, 'bridgistic_license_activate' ), 'unlicensed Premium still offers activation for issued keys' );
	check( 0 === preg_match( '/lifetime deal|appsumo|49\.99|paddle/i', $free_view ), 'unlicensed Premium renders no lifetime purchase promotion' );
	check( ! License::gate( 'audit_export' ), 'an unlicensed installation does not gain paid gates' );

	$fixture_key = str_repeat( 'bd', 32 );
	$fixture     = array(
		'success'      => true,
		'product'      => 'bridgistic',
		'status'       => 'active',
		'plan'         => 'lifetime',
		'expires_at'   => null,
		'activation'   => array( 'domain' => 'example.test', 'environment' => 'production' ),
		'entitlements' => array( 'bridgistic.plan' => 'lifetime' ),
	);
	$fixture['signature'] = hash_hmac( 'sha256', LicenseLink::canonical_json( $fixture ), (string) hex2bin( $fixture_key ) );
	$GLOBALS['__http_responses'][ LicenseLink::DEFAULT_API . '/activate' ] = static function () use ( $fixture, $fixture_key ): array {
		return $fixture + array( 'activation_token' => 'fixture-lifetime-token', 'verification_key' => $fixture_key );
	};
	$GLOBALS['__http_responses'][ LicenseLink::DEFAULT_API . '/validate' ] = static function () use ( $fixture ): array {
		return $fixture;
	};

	$activated = LicenseLink::activate( 'BRG-FIXTURE-LTD-0001' );
	check_equals( 'active', is_array( $activated ) ? ( $activated['status'] ?? '' ) : '', 'issued lifetime license activates through the original handler' );
	check_equals( 'lifetime', LicenseLink::status()['plan'], 'the lifetime plan remains visible to its existing license holder' );
	$validated = LicenseLink::validate();
	check_equals( 'active', is_array( $validated ) ? ( $validated['status'] ?? '' ) : '', 'issued lifetime license revalidates through the original handler' );
	foreach ( array( 'scheduled_playbooks_unlimited', 'snapshots_advanced', 'audit_export' ) as $feature ) {
		check( License::gate( $feature ), 'active lifetime license retains its shipped ' . $feature . ' entitlement' );
	}
	$licensed_view = $premium_render();
	check( str_contains( $licensed_view, 'bridgistic_license_validate' ), 'issued lifetime license keeps its existing Check now control' );
	check( ! str_contains( $licensed_view, 'View subscriptions' ), 'an already licensed site is not shown a purchase CTA' );
} finally {
	$GLOBALS['__options']        = $premium_prior_options;
	$GLOBALS['__http_responses'] = $premium_prior_http;
	$GLOBALS['__cron']           = $premium_prior_cron;
}
