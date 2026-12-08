<?php
/**
 * PHPStan stub for ACF's ACF_Location, which loads only when ACF is active and
 * is not a Composer package. Only what PHPStan cannot ignore is declared:
 * Mai_Template_Part_ACF_Location extends ACF_Location, and an unknown parent
 * class is a non-ignorable error. Signatures match ACF Pro 6.7.1.
 */

abstract class ACF_Location {
	/**
	 * @var string
	 */
	public $name = '';

	/**
	 * @var string
	 */
	public $label = '';

	/**
	 * @var string
	 */
	public $category = 'post';

	/**
	 * @var bool
	 */
	public $public = true;

	/**
	 * @var string
	 */
	public $object_type = '';

	/**
	 * @var string
	 */
	public $object_subtype = '';

	/**
	 * @return void
	 */
	public function initialize() {}

	/**
	 * @param array $rule
	 * @return array
	 */
	public static function get_operators( $rule ) {}

	/**
	 * @param array $rule
	 * @return array
	 */
	public function get_values( $rule ) {}

	/**
	 * @param array $rule
	 * @param array $screen
	 * @param array $field_group
	 * @return bool
	 */
	public function match( $rule, $screen, $field_group ) {}

	/**
	 * @param mixed $value
	 * @param array $rule
	 * @return bool
	 */
	public function compare_to_rule( $value, $rule ) {}
}
