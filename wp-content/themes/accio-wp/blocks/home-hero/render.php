<?php
/**
 * Homepage Hero (above the fold).
 *
 * Placed directly in templates/front-page.html. Content comes from fields
 * on the page set as the homepage (Settings > Reading), edited on that page.
 * Layout and background are rendered here; the text and buttons are the
 * Vue island src/frontend/components/Hero.vue, with the same markup below
 * as the no-JS / editor fallback.
 * An optional logo image (home_hero_logo) sits above the title.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */


use Starter\Core\Button;

defined( 'ABSPATH' ) || exit;

// Fields live on the page set as the homepage (acf-json/group_starter_home_hero.json,
// location "page type is front page"). With no static homepage, everything falls back.
$homePageId = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;
$heroField  = static fn( string $name ): mixed => $homePageId ? get_field( $name, $homePageId ) : null;

// Site title and tagline are the fallbacks when the hero fields are empty.
$pageTitle    = (string) get_bloginfo( 'name' );
$pageSubtitle = (string) get_bloginfo( 'description' );

$sectionTitle    = trim( (string) $heroField( 'home_hero_title' ) );
$sectionTitle    = '' !== $sectionTitle ? $sectionTitle : $pageTitle;
$sectionSubtitle = trim( (string) $heroField( 'home_hero_subtitle' ) );
$sectionSubtitle = '' !== $sectionSubtitle ? $sectionSubtitle : $pageSubtitle;

// Never saved (null) follows the field's default: full screen on.
$fullScreenRaw  = $heroField( 'home_hero_full_screen' );
$isFullScreen   = null === $fullScreenRaw ? true : (bool) $fullScreenRaw;
$backgroundType = 'color' === $heroField( 'home_hero_background_type' ) ? 'color' : 'image';
$backgroundId   = 'image' === $backgroundType ? (int) $heroField( 'home_hero_background_image' ) : 0;
$backgroundHex  = 'color' === $backgroundType ? sanitize_hex_color( (string) $heroField( 'home_hero_background_color' ) ) : null;

// Optional logo image above the title. Its alt text comes from the Media Library.
$logoId    = (int) $heroField( 'home_hero_logo' );
$heroImage = null;
if ( $logoId ) {
	$logoSrc = wp_get_attachment_image_src( $logoId, 'full' );
	if ( $logoSrc ) {
		$heroImage = array(
			'src'    => (string) $logoSrc[0],
			'srcset' => (string) wp_get_attachment_image_srcset( $logoId, 'full' ),
			'sizes'  => '(max-width: 500px) 100vw, 500px',
			'width'  => (int) $logoSrc[1],
			'height' => (int) $logoSrc[2],
			'alt'    => trim( (string) get_post_meta( $logoId, '_wp_attachment_image_alt', true ) ),
		);
	}
}

$buttons = array();
foreach ( (array) $heroField( 'home_hero_buttons' ) as $row ) {
	$buttonLink = Button::link( $row['link'] ?? null );
	if ( null !== $buttonLink ) {
		$buttons[] = $buttonLink;
	}
}

$wrapperClasses = array( 'home-hero', 'alignfull' );
if ( $isFullScreen ) {
	$wrapperClasses[] = 'home-hero--full-screen';
}
if ( $backgroundId ) {
	$wrapperClasses[] = 'home-hero--has-image';
}

$wrapper = array( 'class' => implode( ' ', $wrapperClasses ) );
if ( $backgroundHex ) {
	$wrapper['style'] = '--home-hero-bg: ' . $backgroundHex . ';';
}

$islandProps = array(
	'heroImage'       => $heroImage,
	'sectionTitle'    => $sectionTitle,
	'sectionSubtitle' => $sectionSubtitle,
	'buttons'         => $buttons,
);
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $backgroundId ) : ?>
		<?php
		echo wp_get_attachment_image(
			$backgroundId,
			'full',
			false,
			array(
				'class'         => 'home-hero__media',
				'alt'           => '',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'decoding'      => 'async',
				'sizes'         => '100vw',
			)
		);
		?>
		<span class="home-hero__overlay" aria-hidden="true"></span>
	<?php endif; ?>

	<?php // Decorative labels, outside the Vue island so they render without JS. ?>
	<div class="fold-topline" aria-hidden="true"><span>PERTH</span><span>WA / 2026</span></div>
	<div class="fold-index" aria-hidden="true">01</div>
	<a class="fold-explore" href="#content" aria-label="<?php esc_attr_e( 'Scroll to content', 'starter' ); ?>">
		<svg viewBox="0 0 24 34" aria-hidden="true"><path d="M12 1v30M4 23l8 8 8-8"></path></svg>
	</a>

	<div class="home-hero__inner" data-vue="Hero" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<div class="home-hero__content">
			<?php if ( $heroImage ) : ?>
				<img
					class="home-hero__logo"
					src="<?php echo esc_url( $heroImage['src'] ); ?>"
					<?php if ( '' !== $heroImage['srcset'] ) : ?>
						srcset="<?php echo esc_attr( $heroImage['srcset'] ); ?>"
						sizes="<?php echo esc_attr( $heroImage['sizes'] ); ?>"
					<?php endif; ?>
					width="<?php echo esc_attr( (string) $heroImage['width'] ); ?>"
					height="<?php echo esc_attr( (string) $heroImage['height'] ); ?>"
					alt="<?php echo esc_attr( $heroImage['alt'] ); ?>"
					loading="eager"
					decoding="async"
				/>
			<?php endif; ?>

			<h1 class="home-hero__title"><?php echo esc_html( $sectionTitle ); ?></h1>

			<?php if ( '' !== $sectionSubtitle ) : ?>
				<p class="home-hero__subtitle"><?php echo esc_html( $sectionSubtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $buttons ) : ?>
				<div class="home-hero__actions">
					<?php foreach ( $buttons as $button ) : ?>
						<?php
						Button::render(
							$button,
							array(
								'kind'  => 'link-arrow',
								'color' => 'light',
								'size'  => 'lg',
							)
						);
						?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
