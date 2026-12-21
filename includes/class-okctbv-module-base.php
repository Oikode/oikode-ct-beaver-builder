<?php
/**
 * Basis-Klasse für alle Beaver-Builder-Module.
 *
 * @package Oikode\CtBeaver
 */

namespace Oikode\CtBeaver;

defined( 'ABSPATH' ) || exit;

class ModuleBase extends \FLBuilderModule {

	/**
	 * Key in Fields::elements() – von den Modulen überschrieben.
	 *
	 * @var string
	 */
	protected string $element_key = '';

	public function __construct() {
		$el = Fields::elements()[ $this->element_key ];
		parent::__construct( [
			'name'        => $el['name'],
			'description' => $el['description'],
			'category'    => __( 'Oikode ChurchTools', 'oikode-ct-beaver-builder' ),
			'dir'         => OKCTBV_DIR . 'includes/modules/' . $this->element_key . '/',
			'url'         => OKCTBV_URL . 'includes/modules/' . $this->element_key . '/',
		] );
	}
}
