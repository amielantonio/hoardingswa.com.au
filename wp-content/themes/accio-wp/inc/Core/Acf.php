<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Works with ACF and Secure Custom Fields (SCF). Field groups are saved as
 * JSON in /acf-json so they are version controlled.
 */
final class Acf implements Module {

	public function register(): void {
		add_filter( 'acf/settings/save_json', array( $this, 'save_path' ) );
		add_filter( 'acf/settings/load_json', array( $this, 'load_paths' ) );
	}

	public function save_path(): string {
		return get_theme_file_path( 'acf-json' );
	}

	/**
	 * @param string[] $paths
	 * @return string[]
	 */
	public function load_paths( array $paths ): array {
		unset( $paths[0] );
		$paths[] = get_theme_file_path( 'acf-json' );
		return $paths;
	}
}
