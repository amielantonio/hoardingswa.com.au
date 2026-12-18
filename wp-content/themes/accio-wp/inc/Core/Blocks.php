<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Registers every block in /blocks (each folder holds a block.json)
 * and the pattern category used by /patterns.
 */
final class Blocks implements Module {

	public function register(): void {
		add_action( 'init', array( $this, 'register_blocks' ) );
		add_action( 'init', array( $this, 'register_pattern_category' ) );
	}

	public function register_blocks(): void {
		$files = glob( get_theme_file_path( 'blocks/*/block.json' ) );
		foreach ( is_array( $files ) ? $files : array() as $metadata ) {
			register_block_type( dirname( $metadata ) );
		}
	}

	public function register_pattern_category(): void {
		register_block_pattern_category( 'starter', array( 'label' => __( 'Starter', 'starter' ) ) );
	}
}
