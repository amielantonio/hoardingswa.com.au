<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Button class names shared by PHP-rendered buttons (CTA block, hero fallback).
 * Keep in step with src/frontend/components/CtaButton.vue.
 *
 * Complete class names only: Tailwind scans this file for them.
 */
final class Button {

	private const BASE = 'inline-flex items-center justify-center gap-2 rounded-md font-medium no-underline transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary';

	public const VARIANTS = array(
		'primary'   => 'bg-primary text-surface hover:bg-ink',
		'secondary' => 'bg-ink text-surface hover:bg-primary',
		'outline'   => 'border-2 border-current text-inherit hover:border-primary hover:bg-primary hover:text-surface',
	);

	public const SIZES = array(
		'sm' => 'px-4 py-2 text-sm',
		'md' => 'px-6 py-3 text-base',
		'lg' => 'px-8 py-4 text-lg',
	);

	public static function variant( mixed $value ): string {
		return is_string( $value ) && isset( self::VARIANTS[ $value ] ) ? $value : 'primary';
	}

	public static function size( mixed $value ): string {
		return is_string( $value ) && isset( self::SIZES[ $value ] ) ? $value : 'md';
	}

	public static function classes( string $variant = 'primary', string $size = 'md', bool $full_width = false ): string {
		return implode(
			' ',
			array_filter(
				array(
					self::BASE,
					self::VARIANTS[ self::variant( $variant ) ],
					self::SIZES[ self::size( $size ) ],
					$full_width ? 'w-full' : '',
				)
			)
		);
	}

	/**
	 * Normalises an ACF link field. Returns null when there is no URL.
	 *
	 * @param mixed $link ACF link field value (array return format).
	 * @return array{url: string, title: string, target: string}|null
	 */
	public static function link( mixed $link ): ?array {
		// Sanitise first: a URL with a disallowed protocol (javascript:) becomes '' and is dropped.
		$url = is_array( $link ) ? esc_url_raw( (string) ( $link['url'] ?? '' ) ) : '';
		if ( '' === $url ) {
			return null;
		}
		$title = trim( (string) ( $link['title'] ?? '' ) );
		return array(
			'url'    => $url,
			'title'  => '' !== $title ? $title : __( 'Learn more', 'starter' ),
			'target' => '_blank' === ( $link['target'] ?? '' ) ? '_blank' : '',
		);
	}
}
