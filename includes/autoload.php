<?php
/**
 * Autoloader: Oikode\CtBeaver\<Name> -> includes/class-okctbv-<name>.php
 * Oikode\CtBeaver\<Dir>\<Name> -> <dir>/class-okctbv-<name>.php
 *
 * @package Oikode\CtBeaver
 */

defined( 'ABSPATH' ) || exit;

spl_autoload_register( function ( string $class ) {
	$prefix = 'Oikode\\CtBeaver\\';
	if ( strpos( $class, $prefix ) !== 0 ) {
		return;
	}

	$relative = substr( $class, strlen( $prefix ) );
	$parts    = explode( '\\', $relative );
	$name     = array_pop( $parts );

	$dirs = [ 'admin', 'includes' ];
	$base = OKCTBV_DIR . 'includes/';
	if ( $parts && in_array( strtolower( $parts[0] ), $dirs, true ) ) {
		$base = OKCTBV_DIR . strtolower( array_shift( $parts ) ) . '/';
	}
	if ( $parts ) {
		$base .= strtolower( implode( '/', $parts ) ) . '/';
	}

	$kebab = strtolower( (string) preg_replace( '/(?<!^)[A-Z]/', '-$0', $name ) );
	$kebab = str_replace( '_', '-', $kebab );

	$file = $base . 'class-okctbv-' . $kebab . '.php';
	if ( is_readable( $file ) ) {
		require_once $file;
	}
} );
