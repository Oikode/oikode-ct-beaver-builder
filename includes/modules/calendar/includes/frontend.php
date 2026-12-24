<?php
/**
 * Frontend-Ausgabe des Calendar-Moduls.
 *
 * @package Oikode\CtBeaver
 */

defined( 'ABSPATH' ) || exit;

echo \Oikode\CtBeaver\Renderer::render( 'calendar', get_object_vars( $settings ) );
