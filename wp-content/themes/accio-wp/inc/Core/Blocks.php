<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Registers every block in /blocks (each folder holds a block.json)
 * and the pattern category used by /patterns.
 *
 * Blocks for product pages live in folders named `products-<name>` (block name
 * `acf/products-<name>`). They are put in the "Products" inserter category.
 */
final class Blocks implements Module {

	public const PRODUCTS_PREFIX   = 'products-';
	public const PRODUCTS_CATEGORY = 'products';

	public function register(): void {
		add_action( 'init', array( $this, 'register_blocks' ) );
		add_action( 'init', array( $this, 'register_pattern_category' ) );
		add_filter( 'block_categories_all', array( $this, 'register_block_categories' ) );
	}

	public function register_blocks(): void {
		$files = glob( get_theme_file_path( 'blocks/*/block.json' ) );
		foreach ( is_array( $files ) ? $files : array() as $metadata ) {
			$folder = dirname( $metadata );
			$args   = str_starts_with( basename( $folder ), self::PRODUCTS_PREFIX )
				? array( 'category' => self::PRODUCTS_CATEGORY )
				: array();
			register_block_type( $folder, $args );
		}
	}

	public function register_pattern_category(): void {
		register_block_pattern_category( 'starter', array( 'label' => __( 'Starter', 'starter' ) ) );
	}

	/**
	 * @param array<int, array{slug: string, title: string}> $categories
	 * @return array<int, array{slug: string, title: string, icon?: string|null}>
	 */
	public function register_block_categories( array $categories ): array {
		array_unshift(
			$categories,
			array(
				'slug'  => self::PRODUCTS_CATEGORY,
				'title' => __( 'Products', 'starter' ),
				'icon'  => null,
			)
		);
		return $categories;
	}
}
