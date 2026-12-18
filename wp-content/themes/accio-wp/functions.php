<?php
/**
 * Theme bootstrap. Keep this file tiny: everything lives in /inc.
 *
 * @package Starter
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$starter_version = (string) wp_get_theme( get_template() )->get( 'Version' );
define( 'STARTER_VERSION', '' !== $starter_version ? $starter_version : '0.0.0' );

// PSR-4 style autoloader: Starter\Core\Vite => inc/Core/Vite.php.
spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'Starter\\';
		if ( strncmp( $class_name, $prefix, strlen( $prefix ) ) !== 0 ) {
			return;
		}
		$file = get_template_directory() . '/inc/' . str_replace( '\\', '/', substr( $class_name, strlen( $prefix ) ) ) . '.php';
		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

Starter\Theme::boot();
