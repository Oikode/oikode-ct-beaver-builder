<?php
/**
 * Frontend-Ausgabe des Countdown-Moduls.
 *
 * @package Oikode\CtBeaver
 */

defined( 'ABSPATH' ) || exit;

echo \Oikode\CtBeaver\Renderer::render( 'countdown', get_object_vars( $settings ) );
