<?php
/**
 * Frontend-Ausgabe des Groups-Moduls.
 *
 * @package Oikode\CtBeaver
 */

defined( 'ABSPATH' ) || exit;

echo \Oikode\CtBeaver\Renderer::render( 'groups', get_object_vars( $settings ) );
