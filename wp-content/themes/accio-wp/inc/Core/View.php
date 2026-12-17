<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Tiny PHP view loader. Child themes can override any file in /views.
 *
 *   View::render( 'admin/settings', array( 'props' => $props ) );
 *   View::render( 'frontend/card',  array( 'post'  => $post ) );
 */
final class View {

	/** @param array<string, mixed> $data */
	public static function render( string $view, array $data = array() ): void {
		$file = get_theme_file_path( "views/{$view}.php" );
		if ( ! is_readable( $file ) ) {
			return;
		}
		extract( $data, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract
		include $file;
	}
}
