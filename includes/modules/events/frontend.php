<?php
/**
 * Frontend-Ausgabe des Events-Moduls.
 *
 * @package Oikode\CtBeaver
 */

defined( 'ABSPATH' ) || exit;

echo \Oikode\CtBeaver\Renderer::render( 'events', get_object_vars( $settings ) );
