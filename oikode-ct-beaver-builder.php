<?php
/**
 * Plugin Name:       Oikode ChurchTools Suite – Beaver Builder
 * Description:       Beaver-Builder-Module für die Oikode ChurchTools Integration Suite – Termine, Kalender, Countdown und Gruppen direkt im Beaver Builder.
 * Version:           0.3.1
 * Requires at least: 6.4
 * Requires PHP:      8.2
 * Requires Plugins:  oikode-ct-suite
 * Author:            Oikode
 * License:           GPL-3.0-or-later
 * Text Domain:       oikode-ct-beaver-builder
 * Domain Path:       /languages
 * Update URI:        https://github.com/Oikode/oikode-ct-beaver-builder
 *
 * Code wurde mit Hilfe von Künstlicher Intelligenz (KI) erstellt.
 *
 * @package Oikode\CtBeaver
 */

defined( 'ABSPATH' ) || exit;

define( 'OKCTBV_VERSION', '0.3.1' );
define( 'OKCTBV_FILE', __FILE__ );
define( 'OKCTBV_DIR', plugin_dir_path( __FILE__ ) );
define( 'OKCTBV_URL', plugin_dir_url( __FILE__ ) );

require_once OKCTBV_DIR . 'includes/autoload.php';

Oikode\CtBeaver\Plugin::instance()->run();
