<?php
/**
 * Renderer: converts element settings into the suite shortcode call.
 *
 * @package Oikode\CtBeaver
 */

namespace Oikode\CtBeaver;

defined( 'ABSPATH' ) || exit;

final class Renderer {

	/**
	 * Renders the suite shortcode for an element.
	 *
	 * @param string $element_key Key in Fields::elements() (events|calendar|countdown|groups).
	 * @param array  $settings    Raw settings from the builder (assoc array).
	 */
	public static function render( string $element_key, array $settings ): string {
		$elements = Fields::elements();
		if ( ! isset( $elements[ $element_key ] ) ) {
			return '';
		}
		$el    = $elements[ $element_key ];
		$parts = '';
		foreach ( $el['fields'] as $key => $def ) {
			$value = self::value( $settings[ $key ] ?? null, $def );
			if ( null === $value ) {
				continue;
			}
			$attr   = isset( $def['attr'] ) ? (string) $def['attr'] : $key;
			$parts .= sprintf( ' %s="%s"', $attr, esc_attr( $value ) );
		}
		return do_shortcode( '[' . $el['shortcode'] . $parts . ']' );
	}

	/**
	 * Normalizes a raw builder value to a shortcode attribute string.
	 * Returns null when the value should be omitted (empty = shortcode default).
	 */
	private static function value( mixed $raw, array $def ): ?string {
		if ( null === $raw ) {
			return null;
		}
		if ( is_object( $raw ) ) {
			$raw = (array) $raw;
		}
		if ( is_array( $raw ) ) {
			if ( isset( $raw['hex'] ) || isset( $raw['rgb'] ) ) {
				$raw = $raw['hex'] ?? $raw['rgb'];
			} else {
				// form+multiple-Zeilen: [{feld: wert}, ...] -> Wert je Zeile; Listen -> direkt
				$vals = array_map(
					function ( $r ) {
						if ( is_array( $r ) || is_object( $r ) ) {
							$r = (array) $r;
							return (string) reset( $r );
						}
						return (string) $r;
					},
					$raw
				);
				$raw  = implode( ',', $vals );
			}
		}
		$value = trim( (string) $raw );
		if ( 'yesno' === $def['type'] ) {
			// Builder liefern 'on'/'off', true/false oder '1'/'0'.
			return in_array( $value, [ '1', 'true', 'on', 'yes' ], true ) ? '1' : '0';
		}
		if ( '' === $value ) {
			return null;
		}
		if ( 'number' === $def['type'] && ! is_numeric( $value ) ) {
			return null;
		}
		return $value;
	}
}
