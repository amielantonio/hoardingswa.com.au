<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Buttons shared by PHP-rendered markup (Button block, hero and other fallbacks).
 * Keep in step with src/frontend/components/CtaButton.vue.
 * Styles: src/styles/blocks/_button.scss.
 *
 * Three kinds:
 *  - button:       Regular button (boxed).
 *  - link-arrow:   Link with arrow (text link, arrow at the end).
 *  - button-arrow: Button with arrow (boxed, arrow at the end).
 *
 * Complete class names only, in lookup arrays: never build them by concatenation.
 */
final class Button {

	/** Kind => base classes. */
	public const KINDS = array(
		'button'       => 'btn',
		'link-arrow'   => 'btn-link',
		'button-arrow' => 'btn btn--arrow',
	);

	/** Colour of the boxed kinds (button, button-arrow). */
	public const VARIANTS = array(
		'primary'         => 'btn--primary',
		'outline-primary' => 'btn--outline-primary',
		'outline-light'   => 'btn--outline-light',
		'outline-dark'    => 'btn--outline-dark',
		'dark'            => 'btn--dark',
	);

	/** Font size of the boxed kinds. */
	public const SIZES = array(
		'sm' => 'btn--sm',
		'md' => 'btn--md',
		'lg' => 'btn--lg',
	);

	/** Font size of the link kind. */
	public const LINK_SIZES = array(
		'sm' => 'btn-link--sm',
		'md' => 'btn-link--md',
		'lg' => 'btn-link--lg',
	);

	/** Text colour of the link kind ('inherit' follows the surrounding text). */
	public const LINK_COLORS = array(
		'inherit' => '',
		'dark'    => 'btn-link--dark',
		'light'   => 'btn-link--light',
		'muted'   => 'btn-link--muted',
	);

	/** Values saved by the old styles, mapped to the new variants. */
	private const LEGACY_VARIANTS = array(
		'secondary' => 'dark',
		'outline'   => 'outline-light',
	);

	public static function kind( mixed $value ): string {
		return is_string( $value ) && isset( self::KINDS[ $value ] ) ? $value : 'button';
	}

	public static function variant( mixed $value ): string {
		if ( is_string( $value ) && isset( self::LEGACY_VARIANTS[ $value ] ) ) {
			return self::LEGACY_VARIANTS[ $value ];
		}
		return is_string( $value ) && isset( self::VARIANTS[ $value ] ) ? $value : 'primary';
	}

	public static function size( mixed $value ): string {
		return is_string( $value ) && isset( self::SIZES[ $value ] ) ? $value : 'md';
	}

	public static function color( mixed $value ): string {
		return is_string( $value ) && isset( self::LINK_COLORS[ $value ] ) ? $value : 'inherit';
	}

	public static function has_arrow( string $kind ): bool {
		return 'button' !== self::kind( $kind );
	}

	/**
	 * Class list for a button.
	 *
	 * @param array{kind?: mixed, variant?: mixed, size?: mixed, color?: mixed, full_width?: bool} $options Button options.
	 */
	public static function classes( array $options = array() ): string {
		$kind = self::kind( $options['kind'] ?? null );
		$size = self::size( $options['size'] ?? null );

		if ( 'link-arrow' === $kind ) {
			$classes = array(
				self::KINDS[ $kind ],
				self::LINK_SIZES[ $size ],
				self::LINK_COLORS[ self::color( $options['color'] ?? null ) ],
			);
		} else {
			$classes = array(
				self::KINDS[ $kind ],
				self::VARIANTS[ self::variant( $options['variant'] ?? null ) ],
				self::SIZES[ $size ],
				empty( $options['full_width'] ) ? '' : 'btn--full',
			);
		}

		return implode( ' ', array_filter( $classes ) );
	}

	/**
	 * Prints a button link. Same markup as CtaButton.vue.
	 *
	 * @param array{url: string, title: string, target: string} $link    From Button::link().
	 * @param array<string, mixed>                               $options See Button::classes().
	 */
	public static function render( array $link, array $options = array() ): void {
		$kind = self::kind( $options['kind'] ?? null );
		?>
		<a
			class="<?php echo esc_attr( self::classes( $options ) ); ?>"
			href="<?php echo esc_url( $link['url'] ); ?>"
			<?php if ( $link['target'] ) : ?>
				target="_blank" rel="noopener noreferrer"
			<?php endif; ?>
		><span class="btn__label"><?php echo esc_html( $link['title'] ); ?></span>
		<?php if ( self::has_arrow( $kind ) ) : ?>
			<span class="btn-arrow" aria-hidden="true"><span></span></span>
		<?php endif; ?></a>
		<?php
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
