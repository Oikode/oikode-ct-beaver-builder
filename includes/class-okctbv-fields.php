<?php
/**
 * Neutral field definitions for all builder elements.
 * Each builder adapter transforms these into its own param format.
 *
 * Field types: select | yesno | text | number | date | color | textarea
 * Groups:      Content | Filter | Display | Style
 *
 * @package Oikode\CtBeaver
 */

namespace Oikode\CtBeaver;

defined( 'ABSPATH' ) || exit;

final class Fields {

	/**
	 * Common toggles shared by event-based views.
	 *
	 * @return array<string,array>
	 */
	private static function event_display_fields(): array {
		return [
			'show_location'   => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show location', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
			'show_map'        => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show map link', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
			'show_time'       => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show time', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
			'time_range'      => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Time range (from – to)', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
			'show_calendar'   => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show calendar name', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
			'show_services'   => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show services', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
			'show_image'      => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show image', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
			'show_tags'       => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show tags', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
			'show_info'       => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show description', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
			'info_source'     => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'Description source', 'oikode-ct-beaver-builder' ), 'default' => 'appointment', 'options' => [
				'appointment' => __( 'Appointment', 'oikode-ct-beaver-builder' ),
				'event'       => __( 'Event', 'oikode-ct-beaver-builder' ),
				'both'        => __( 'Both', 'oikode-ct-beaver-builder' ),
				'auto'        => __( 'Auto', 'oikode-ct-beaver-builder' ),
			] ],
			'info_chars'      => [ 'type' => 'number', 'group' => 'Display', 'label' => __( 'Max. description characters (0 = 20 words)', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
		];
	}

	private static function filter_fields(): array {
		return [
			'calendar'  => [ 'type' => 'text', 'group' => 'Filter', 'label' => __( 'Calendar IDs (comma separated)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'tags'      => [ 'type' => 'text', 'group' => 'Filter', 'label' => __( 'Tags (comma separated)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'sort'      => [ 'type' => 'select', 'group' => 'Filter', 'label' => __( 'Sort order', 'oikode-ct-beaver-builder' ), 'default' => 'asc', 'options' => [
				'asc'  => __( 'Ascending', 'oikode-ct-beaver-builder' ),
				'desc' => __( 'Descending', 'oikode-ct-beaver-builder' ),
			] ],
			'archive'   => [ 'type' => 'yesno', 'group' => 'Filter', 'label' => __( 'Past events only (archive)', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
			'date_mode' => [ 'type' => 'select', 'group' => 'Filter', 'label' => __( 'Date mode', 'oikode-ct-beaver-builder' ), 'default' => 'now', 'options' => [
				'now' => __( 'From now', 'oikode-ct-beaver-builder' ),
				'day' => __( 'From today', 'oikode-ct-beaver-builder' ),
			] ],
			'date_from' => [ 'type' => 'date', 'group' => 'Filter', 'label' => __( 'From (date, Y-m-d)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'date_to'   => [ 'type' => 'date', 'group' => 'Filter', 'label' => __( 'To (date, Y-m-d)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
		];
	}

	private static function style_fields(): array {
		return [
			'color_mode'    => [ 'type' => 'select', 'group' => 'Style', 'label' => __( 'Color mode', 'oikode-ct-beaver-builder' ), 'default' => '', 'options' => [
				''         => __( 'Auto (calendar colors)', 'oikode-ct-beaver-builder' ),
				'calendar' => __( 'Calendar colors', 'oikode-ct-beaver-builder' ),
				'theme'    => __( 'Theme', 'oikode-ct-beaver-builder' ),
				'custom'   => __( 'Custom', 'oikode-ct-beaver-builder' ),
			] ],
			'color_primary' => [ 'type' => 'color', 'group' => 'Style', 'label' => __( 'Accent color', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'color_text'    => [ 'type' => 'color', 'group' => 'Style', 'label' => __( 'Text color', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'color_bg'      => [ 'type' => 'color', 'group' => 'Style', 'label' => __( 'Background color', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'radius'        => [ 'type' => 'number', 'group' => 'Style', 'label' => __( 'Corner radius (px)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'gap'           => [ 'type' => 'number', 'group' => 'Style', 'label' => __( 'Gap between items (px)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'custom_css'    => [ 'type' => 'textarea', 'group' => 'Style', 'label' => __( 'Custom CSS', 'oikode-ct-beaver-builder' ), 'default' => '' ],
			'class'         => [ 'type' => 'text', 'group' => 'Style', 'label' => __( 'CSS class', 'oikode-ct-beaver-builder' ), 'default' => '' ],
		];
	}

	/**
	 * All builder elements.
	 *
	 * @return array<string,array{name:string,description:string,shortcode:string,fields:array}>
	 */
	public static function elements(): array {
		return [
			'events'   => [
				'name'        => __( 'CT Events', 'oikode-ct-beaver-builder' ),
				'description' => __( 'Upcoming events as list, grid or carousel', 'oikode-ct-beaver-builder' ),
				'shortcode'   => 'okcts_events',
				'fields'      => array_merge( [
					'layout'            => [ 'type' => 'select', 'group' => 'Content', 'label' => __( 'Layout', 'oikode-ct-beaver-builder' ), 'default' => 'list', 'options' => [
						'list'     => __( 'List', 'oikode-ct-beaver-builder' ),
						'grid'     => __( 'Grid', 'oikode-ct-beaver-builder' ),
						'carousel' => __( 'Carousel', 'oikode-ct-beaver-builder' ),
					] ],
					'limit'             => [ 'type' => 'number', 'group' => 'Content', 'label' => __( 'Number of events', 'oikode-ct-beaver-builder' ), 'default' => '5' ],
					'style'             => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'List style', 'oikode-ct-beaver-builder' ), 'default' => 'modern', 'options' => [
						'modern'  => __( 'Modern', 'oikode-ct-beaver-builder' ),
						'compact' => __( 'Compact', 'oikode-ct-beaver-builder' ),
						'minimal' => __( 'Minimal', 'oikode-ct-beaver-builder' ),
					] ],
					'grid_style'        => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'Grid style', 'oikode-ct-beaver-builder' ), 'default' => 'modern', 'options' => [
						'modern'  => __( 'Modern', 'oikode-ct-beaver-builder' ),
						'compact' => __( 'Compact', 'oikode-ct-beaver-builder' ),
						'minimal' => __( 'Minimal', 'oikode-ct-beaver-builder' ),
					] ],
					'carousel_variant'  => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'Carousel variant', 'oikode-ct-beaver-builder' ), 'default' => 'cards', 'options' => [
						'cards'   => __( 'Cards', 'oikode-ct-beaver-builder' ),
						'full'    => __( 'Full width', 'oikode-ct-beaver-builder' ),
						'peek'    => __( 'Peek', 'oikode-ct-beaver-builder' ),
						'minimal' => __( 'Minimal', 'oikode-ct-beaver-builder' ),
					] ],
					'carousel_autoplay' => [ 'type' => 'number', 'group' => 'Display', 'label' => __( 'Autoplay (seconds, 0 = off)', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
					'columns'           => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'Columns', 'oikode-ct-beaver-builder' ), 'default' => '3', 'options' => [
						'1' => '1', '2' => '2', '3' => '3', '4' => '4',
					] ],
					'month_separator'   => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Month separators', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
					'event_info'        => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'Event info / click action', 'oikode-ct-beaver-builder' ), 'default' => '', 'options' => [
						''        => __( 'Default', 'oikode-ct-beaver-builder' ),
						'direct'  => __( 'Inline', 'oikode-ct-beaver-builder' ),
						'icon'    => __( 'Info icon', 'oikode-ct-beaver-builder' ),
						'tooltip' => __( 'Tooltip', 'oikode-ct-beaver-builder' ),
						'click'   => __( 'Modal on click', 'oikode-ct-beaver-builder' ),
						'none'    => __( 'None', 'oikode-ct-beaver-builder' ),
					] ],
				], self::filter_fields(), self::event_display_fields(), self::style_fields() ),
			],
			'calendar' => [
				'name'        => __( 'CT Calendar', 'oikode-ct-beaver-builder' ),
				'description' => __( 'Month, week or day calendar view', 'oikode-ct-beaver-builder' ),
				'shortcode'   => 'okcts_calendar',
				'fields'      => array_merge( [
					'view'       => [ 'type' => 'select', 'group' => 'Content', 'label' => __( 'View', 'oikode-ct-beaver-builder' ), 'default' => 'month', 'options' => [
						'month' => __( 'Month', 'oikode-ct-beaver-builder' ),
						'week'  => __( 'Week', 'oikode-ct-beaver-builder' ),
						'day'   => __( 'Day', 'oikode-ct-beaver-builder' ),
					] ],
					'date'       => [ 'type' => 'date', 'group' => 'Content', 'label' => __( 'Anchor date (Y-m-d, empty = today)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
					'event_info' => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'Event info / click action', 'oikode-ct-beaver-builder' ), 'default' => '', 'options' => [
						''        => __( 'Default (tooltip)', 'oikode-ct-beaver-builder' ),
						'tooltip' => __( 'Tooltip', 'oikode-ct-beaver-builder' ),
						'click'   => __( 'Modal on click', 'oikode-ct-beaver-builder' ),
						'icon'    => __( 'Info icon', 'oikode-ct-beaver-builder' ),
						'none'    => __( 'None', 'oikode-ct-beaver-builder' ),
					] ],
				], self::filter_fields(), self::event_display_fields(), self::style_fields() ),
			],
			'countdown' => [
				'name'        => __( 'CT Countdown', 'oikode-ct-beaver-builder' ),
				'description' => __( 'Countdown to the next event', 'oikode-ct-beaver-builder' ),
				'shortcode'   => 'okcts_countdown',
				'fields'      => array_merge( [
					'style' => [ 'type' => 'select', 'group' => 'Content', 'label' => __( 'Style', 'oikode-ct-beaver-builder' ), 'default' => 'hero', 'options' => [
						'hero'    => __( 'Hero', 'oikode-ct-beaver-builder' ),
						'card'    => __( 'Card', 'oikode-ct-beaver-builder' ),
						'minimal' => __( 'Minimal', 'oikode-ct-beaver-builder' ),
						'ring'    => __( 'Ring', 'oikode-ct-beaver-builder' ),
						'banner'  => __( 'Banner', 'oikode-ct-beaver-builder' ),
						'split'   => __( 'Split', 'oikode-ct-beaver-builder' ),
					] ],
					'id'    => [ 'type' => 'number', 'group' => 'Content', 'label' => __( 'Event ID (0 = next event)', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
				], self::filter_fields(), self::event_display_fields(), self::style_fields() ),
			],
			'preset'   => [
				'name'        => __( 'CT Preset', 'oikode-ct-beaver-builder' ),
				'description' => __( 'Renders a preset saved in the preset manager', 'oikode-ct-beaver-builder' ),
				'shortcode'   => 'okcts_preset',
				'fields'      => [
					'preset' => [ 'type' => 'select', 'group' => 'Content', 'label' => __( 'Preset', 'oikode-ct-beaver-builder' ), 'default' => '', 'attr' => 'id', 'options' => [] ],
					'class'  => [ 'type' => 'text', 'group' => 'Style', 'label' => __( 'CSS class', 'oikode-ct-beaver-builder' ), 'default' => '' ],
				],
			],
			'groups'   => [
				'name'        => __( 'CT Groups', 'oikode-ct-beaver-builder' ),
				'description' => __( 'ChurchTools groups as grid or list', 'oikode-ct-beaver-builder' ),
				'shortcode'   => 'okcts_groups',
				'fields'      => [
					'ids'          => [ 'type' => 'text', 'group' => 'Content', 'label' => __( 'Group IDs (comma separated, empty = all)', 'oikode-ct-beaver-builder' ), 'default' => '' ],
					'layout'       => [ 'type' => 'select', 'group' => 'Content', 'label' => __( 'Layout', 'oikode-ct-beaver-builder' ), 'default' => 'grid', 'options' => [
						'grid' => __( 'Grid', 'oikode-ct-beaver-builder' ),
						'list' => __( 'List', 'oikode-ct-beaver-builder' ),
					] ],
					'columns'      => [ 'type' => 'select', 'group' => 'Display', 'label' => __( 'Columns', 'oikode-ct-beaver-builder' ), 'default' => '3', 'options' => [
						'1' => '1', '2' => '2', '3' => '3', '4' => '4',
					] ],
					'show_image'   => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show image', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
					'show_note'    => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show description', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
					'note_chars'   => [ 'type' => 'number', 'group' => 'Display', 'label' => __( 'Max. description characters (0 = full)', 'oikode-ct-beaver-builder' ), 'default' => '160' ],
					'show_meeting' => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show meeting time', 'oikode-ct-beaver-builder' ), 'default' => '1' ],
					'show_leaders' => [ 'type' => 'yesno', 'group' => 'Display', 'label' => __( 'Show leaders', 'oikode-ct-beaver-builder' ), 'default' => '0' ],
					'class'        => [ 'type' => 'text', 'group' => 'Style', 'label' => __( 'CSS class', 'oikode-ct-beaver-builder' ), 'default' => '' ],
				],
			],
		];
	}
}
