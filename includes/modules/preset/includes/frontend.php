<?php
/**
 * Frontend-Ausgabe des Preset-Moduls.
 *
 * @package Oikode\CtBeaver
 */

defined( 'ABSPATH' ) || exit;

echo \Oikode\CtBeaver\Renderer::render( 'preset', get_object_vars( $settings ) );
