<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Enqueues Vite entries.
 *  - dev:  a `hot` file exists (written by `npm run dev`) and the site is "local"
 *  - prod: assets are resolved through dist/.vite/manifest.json
 */
final class Vite {

	/** @var array<string, mixed>|null */
	private static ?array $manifest = null;

	/** @var string[] */
	private static array $modules = array();

	public static function dev_server(): ?string {
		if ( wp_get_environment_type() !== 'local' ) {
			return null;
		}
		$file = get_theme_file_path( 'hot' );
		if ( ! is_readable( $file ) ) {
			return null;
		}
		$url = trim( (string) file_get_contents( $file ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file, not a URL.
		return '' !== $url ? rtrim( $url, '/' ) : null;
	}

	public static function is_ready(): bool {
		return null !== self::dev_server() || array() !== self::manifest();
	}

	/**
	 * @param string $entry  Source path as listed in vite.config.ts, e.g. src/frontend/main.ts
	 * @param string $handle WordPress handle.
	 * @param bool   $js     In production, skip the JS file and only load CSS (useful for the editor).
	 */
	public static function enqueue( string $entry, string $handle, bool $js = true ): void {
		$dev = self::dev_server();

		if ( null !== $dev ) {
			self::script( $handle . '-client', $dev . '/@vite/client' );
			self::script( $handle, $dev . '/' . $entry );
			return;
		}

		$chunk = self::manifest()[ $entry ] ?? null;
		if ( ! is_array( $chunk ) ) {
			return;
		}

		foreach ( array_values( array_unique( self::css_for( $entry ) ) ) as $i => $css ) {
			wp_enqueue_style( "{$handle}-{$i}", self::dist_url( $css ), array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Vite file names are content-hashed.
		}

		if ( $js && isset( $chunk['file'] ) ) {
			self::script( $handle, self::dist_url( $chunk['file'] ) );
		}
	}

	/**
	 * CSS of an entry plus the CSS of every static import (shared chunks).
	 *
	 * @return string[]
	 */
	private static function css_for( string $key, array $seen = array() ): array {
		$chunk = self::manifest()[ $key ] ?? null;
		if ( ! is_array( $chunk ) || in_array( $key, $seen, true ) ) {
			return array();
		}
		$seen[] = $key;
		$css    = $chunk['css'] ?? array();
		foreach ( $chunk['imports'] ?? array() as $import ) {
			$css = array_merge( $css, self::css_for( $import, $seen ) );
		}
		return $css;
	}

	/** @return array<string, mixed> */
	private static function manifest(): array {
		if ( null === self::$manifest ) {
			$path           = get_theme_file_path( 'dist/.vite/manifest.json' );
			$data           = is_readable( $path ) ? json_decode( (string) file_get_contents( $path ), true ) : null; // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local theme file, not a URL.
			self::$manifest = is_array( $data ) ? $data : array();
		}
		return self::$manifest;
	}

	private static function dist_url( string $file ): string {
		return get_theme_file_uri( 'dist/' . ltrim( $file, '/' ) );
	}

	private static function script( string $handle, string $src ): void {
		wp_enqueue_script( $handle, $src, array(), null, array( 'in_footer' => true ) ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- Vite file names are content-hashed.

		if ( array() === self::$modules ) {
			add_filter( 'script_loader_tag', array( self::class, 'as_module' ), 10, 2 );
		}
		self::$modules[] = $handle;
	}

	/** Adds type="module" to Vite scripts, leaving inline before/after scripts untouched. */
	public static function as_module( string $tag, string $handle ): string {
		if ( ! in_array( $handle, self::$modules, true ) ) {
			return $tag;
		}
		return preg_replace_callback(
			'/<script\b[^>]*\ssrc=[^>]*><\/script>/i',
			static fn( array $m ): string => preg_replace( '/<script\b/i', '<script type="module"', preg_replace( '/\stype=([\'"])[^\'"]*\1/', '', $m[0] ), 1 ),
			$tag,
			1
		) ?? $tag;
	}
}
