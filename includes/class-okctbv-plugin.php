<?php
/**
 * Plugin: Bootstrap + Abhängigkeitsprüfung.
 *
 * @package Oikode\CtBeaver
 */

namespace Oikode\CtBeaver;

defined( 'ABSPATH' ) || exit;

final class Plugin {

	private static ?Plugin $instance = null;

	private const MODULES = [
		'events'    => EventsModule::class,
		'calendar'  => CalendarModule::class,
		'countdown' => CountdownModule::class,
		'groups'    => GroupsModule::class,
		'preset'    => PresetModule::class,
	];

	private function __construct() {}

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function run(): void {
		add_action( 'plugins_loaded', [ $this, 'load_textdomain' ] );
		add_action( 'init', [ $this, 'register_modules' ] );
		add_action( 'admin_notices', [ $this, 'maybe_dependency_notice' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'patch_builder_js' ], 999 );
		add_action( 'fl_builder_ui_enqueue_scripts', [ $this, 'patch_builder_js' ], 20 );
	}

	public function load_textdomain(): void {
		load_plugin_textdomain( 'oikode-ct-beaver-builder', false, dirname( plugin_basename( OKCTBV_FILE ) ) . '/languages' );
	}

	/**
	 * Module registrieren – nur wenn Beaver Builder + Suite aktiv sind.
	 */
	public function register_modules(): void {
		if ( ! class_exists( 'FLBuilder' ) || ! self::suite_active() ) {
			return;
		}
		self::register_dynamic_forms();
		foreach ( self::MODULES as $key => $class ) {
			\FLBuilder::register_module( $class, self::module_settings( $key ) );
		}
	}

	/**
	 * FLBuilderSettingsForms.escapeHTML toleriert keine undefined-Werte:
	 * Das form-Feld-Template ruft es mit field.options[fehlendem-Key] auf
	 * (leere Zeile, veralteter Wert) -> JS-Fehler, Settings-Dialog oeffnet nicht.
	 */
	public function patch_builder_js(): void {
		// 'fl-builder-ui-settings-forms' = Debug-Handle; im Produktivmodus ist
		// FLBuilderSettingsForms im Bundle 'fl-builder-min' enthalten.
		foreach ( [ 'fl-builder-min', 'fl-builder-ui-settings-forms' ] as $handle ) {
			wp_add_inline_script(
				$handle,
				'(function(){var F=window.FLBuilderSettingsForms;if(F&&F.escapeHTML){var o=F.escapeHTML;F.escapeHTML=function(s){return o.call(this,null==s?"":s);};}})();',
				'after'
			);
		}
	}

	/**
	 * Sub-Forms fuer dynamische Mehrfach-Felder registrieren:
	 * form+multiple rendert eine Liste, jede Zeile per Icon loeschbar.
	 */
	private static function register_dynamic_forms(): void {
		foreach ( [ 'calendar' => 'Calendars', 'tags' => 'Tags', 'ids' => 'Groups' ] as $key => $title ) {
			$options = self::dynamic_options( $key );
			if ( null === $options ) {
				continue;
			}
			\FLBuilderModel::register_settings_form( 'okctbv_' . $key . '_form', [
				'title' => __( $title, 'oikode-ct-beaver-builder' ),
				'tabs'  => [
					'general' => [
						'title'    => __( 'General', 'oikode-ct-beaver-builder' ),
						'sections' => [
							'general' => [
								'title'  => '',
								'fields' => [
									$key => [
										'type'    => 'select',
										'label'   => __( $title, 'oikode-ct-beaver-builder' ),
										'options' => $options,
									],
								],
							],
						],
					],
				],
			] );
		}
	}

	/**
	 * Wandelt die neutralen Felddefinitionen in das Beaver-Settings-Format um.
	 */
	private static function module_settings( string $element_key ): array {
		$el       = Fields::elements()[ $element_key ];
		$toggles  = self::field_toggles( $element_key );
		$sections = [];
		foreach ( $el['fields'] as $key => $def ) {
			$section = strtolower( $def['group'] );
			$field   = [ 'label' => $def['label'] ];
			$dynamic = self::dynamic_options( $key );
			if ( null !== $dynamic && in_array( $key, [ 'calendar', 'tags', 'ids' ], true ) ) {
				$field['type']         = 'form';
				$field['form']         = 'okctbv_' . $key . '_form';
				$field['preview_text'] = $key;
				$field['multiple']     = true;
				$field['label']        = 'calendar' === $key
					? __( 'Calendars', 'oikode-ct-beaver-builder' )
					: ( 'ids' === $key ? __( 'Groups', 'oikode-ct-beaver-builder' ) : __( 'Tags', 'oikode-ct-beaver-builder' ) );
			} else switch ( $def['type'] ) {
				case 'select':
					$field['type']    = 'select';
					$field['options'] = null !== $dynamic ? $dynamic : $def['options'];
					$field['default'] = $def['default'];
					break;
				case 'yesno':
					$field['type']    = 'select';
					$field['options'] = [
						'1' => __( 'Yes', 'oikode-ct-beaver-builder' ),
						'0' => __( 'No', 'oikode-ct-beaver-builder' ),
					];
					$field['default'] = $def['default'];
					break;
				case 'color':
					$field['type']       = 'color';
					$field['show_reset'] = true;
					break;
				case 'textarea':
					$field['type'] = 'textarea';
					$field['rows'] = 6;
					break;
				default:
					$field['type']    = 'text';
					$field['default'] = $def['default'];
			}
			if ( isset( $toggles[ $key ] ) ) {
				$field['toggle'] = array_map(
					fn( array $f ) => [ 'fields' => $f ],
					$toggles[ $key ]
				);
			}
			$sections[ $section ]['fields'][ $key ] = $field;
		}
		foreach ( $sections as $sec => &$s ) {
			$s['title'] = ucfirst( $sec );
		}
		return [
			'general' => [
				'title'    => __( 'General', 'oikode-ct-beaver-builder' ),
				'sections' => $sections,
			],
		];
	}

	/**
	 * Bedingte Felder pro Element: Selectwert → sichtbare Felder.
	 * Felder, die unter keiner Option des Selects gelistet sind,
	 * bleiben immer sichtbar (Beaver-Builder-toggle-Semantik).
	 *
	 * @return array<string,array<string,array<int,string>>>
	 */
	private static function field_toggles( string $element_key ): array {
		$map = [
			'events'    => [
				'layout'     => [
					'list'     => [ 'style', 'month_separator' ],
					'grid'     => [ 'grid_style', 'columns', 'month_separator' ],
					'carousel' => [ 'carousel_variant', 'carousel_autoplay', 'columns' ],
				],
				'color_mode' => [ 'custom' => [ 'color_primary', 'color_text', 'color_bg' ] ],
			],
			'calendar'  => [
				'color_mode' => [ 'custom' => [ 'color_primary', 'color_text', 'color_bg' ] ],
			],
			'countdown' => [
				'color_mode' => [ 'custom' => [ 'color_primary', 'color_text', 'color_bg' ] ],
			],
			'groups'    => [
				'layout' => [
					'grid' => [ 'columns' ],
					'list' => [],
				],
			],
		];
		return $map[ $element_key ] ?? [];
	}

	/**
	 * Dynamische Optionslisten aus den synchronisierten Suite-Daten.
	 * Multi-Select liefert kommagetrennte Werte – wie der Shortcode-Filter.
	 *
	 * @return array<string,string>|null null = Textfeld-Fallback behalten
	 */
	private static function dynamic_options( string $key ): ?array {
		switch ( $key ) {
			case 'calendar':
				if ( ! class_exists( \Oikode\CtSuite\Sync\CalendarsRepository::class ) ) {
					return null;
				}
				$opts = [];
				foreach ( ( new \Oikode\CtSuite\Sync\CalendarsRepository() )->all() as $c ) {
					$opts[ (string) $c->calendar_id ] = $c->name;
				}
				return $opts ?: null;
			case 'tags':
				if ( ! class_exists( \Oikode\CtSuite\Sync\EventsRepository::class ) ) {
					return null;
				}
				$opts = [];
				foreach ( ( new \Oikode\CtSuite\Sync\EventsRepository() )->distinct_tags() as $t ) {
					$opts[ $t ] = $t;
				}
				return $opts ?: null;
			case 'ids':
				if ( ! class_exists( \Oikode\CtSuite\Sync\GroupsRepository::class ) ) {
					return null;
				}
				$opts = [];
				foreach ( ( new \Oikode\CtSuite\Sync\GroupsRepository() )->all() as $g ) {
					$opts[ (string) $g->group_id ] = $g->name;
				}
				return $opts ?: null;
			case 'preset':
				if ( ! function_exists( 'okcts_get_presets' ) ) {
					return null;
				}
				$opts = [];
				foreach ( okcts_get_presets() as $p ) {
					$opts[ (string) $p['id'] ] = (string) $p['name'];
				}
				return $opts ?: null;
		}
		return null;
	}

	private static function suite_active(): bool {
		return defined( 'OKCTS_VERSION' ) || function_exists( 'okcts_suite_version' ) || shortcode_exists( 'okcts_events' );
	}

	/**
	 * Admin-Hinweis bei fehlender Suite oder fehlendem Beaver Builder.
	 */
	public function maybe_dependency_notice(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		if ( ! self::suite_active() ) {
			printf(
				'<div class="notice notice-warning"><p>%s</p></div>',
				esc_html__( 'Oikode ChurchTools Suite – Beaver Builder: Das Hauptplugin „Oikode ChurchTools Integration Suite" ist nicht aktiv – die Module rendern nichts.', 'oikode-ct-beaver-builder' )
			);
		}
		if ( ! class_exists( 'FLBuilder' ) ) {
			printf(
				'<div class="notice notice-warning"><p>%s</p></div>',
				esc_html__( 'Oikode ChurchTools Suite – Beaver Builder: Beaver Builder wurde nicht gefunden.', 'oikode-ct-beaver-builder' )
			);
		}
	}
}
