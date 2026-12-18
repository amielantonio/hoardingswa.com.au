<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Shared options for full-width section blocks.
 *
 * Borders: the "Section: Borders" field group (acf-json/group_starter_section_borders.json)
 * adds Border top, Border bottom and Border colour to every section block listed in its
 * location rules. Styles: src/styles/blocks/_section.scss.
 *
 * Use inside a block's render.php:
 *   $wrapper = array( 'class' => Section::classes( array( 'faq', 'faq--gray' ) ) );
 */
final class Section {

	// Complete class names only (Tailwind / grep friendly): never concatenate.
	private const BORDER_COLORS = array(
		'dark'  => 'section-border--dark',
		'light' => 'section-border--light',
	);

	/**
	 * Border classes from the current block's fields. Off by default.
	 *
	 * @return string[]
	 */
	public static function border_classes(): array {
		$has_top    = (bool) get_field( 'border_top' );
		$has_bottom = (bool) get_field( 'border_bottom' );
		if ( ! $has_top && ! $has_bottom ) {
			return array();
		}

		$color   = (string) get_field( 'border_color' );
		$classes = array( self::BORDER_COLORS[ $color ] ?? self::BORDER_COLORS['dark'] );
		if ( $has_top ) {
			$classes[] = 'section-border-top';
		}
		if ( $has_bottom ) {
			$classes[] = 'section-border-bottom';
		}
		return $classes;
	}

	/**
	 * The block's own classes plus its border classes, as one class attribute value.
	 *
	 * @param string[] $classes The block's classes.
	 */
	public static function classes( array $classes ): string {
		return implode( ' ', array_merge( $classes, self::border_classes() ) );
	}
}
