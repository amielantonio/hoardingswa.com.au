<?php
declare(strict_types=1);

/**
 * Theme bootstrap. Keep this file tiny: everything lives in /inc.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'STARTER_VERSION', wp_get_theme( get_template() )->get( 'Version' ) ?: '0.0.0' );

// PSR-4 style autoloader: Starter\Core\Vite => inc/Core/Vite.php
spl_autoload_register(
	static function ( string $class ): void {
		$prefix = 'Starter\\';
		if ( strncmp( $class, $prefix, strlen( $prefix ) ) !== 0 ) {
			return;
		}
		$file = get_template_directory() . '/inc/' . str_replace( '\\', '/', substr( $class, strlen( $prefix ) ) ) . '.php';
		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

Starter\Theme::boot();
