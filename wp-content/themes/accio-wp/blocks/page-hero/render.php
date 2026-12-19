<?php
/**
 * Page Hero (inner pages).
 *
 * Placed directly in templates/page.html and templates/home.html (blog index,
 * which reads the fields of the "Posts page"). Content comes from the "Page hero"
 * fields on each page (acf-json/group_starter_page_hero.json; every page except
 * the homepage):
 *  - Eyebrow      optional label above the title, on a hairline rule.
 *  - Title        override; falls back to the page title.
 *  - Description  falls back to the page excerpt, if any.
 * The background is the page's featured image under a dark gradient.
 *
 * Background is rendered here; the text is the Vue island
 * src/frontend/components/PageHero.vue, with the same markup below as the
 * no-JS / editor fallback. Styles: src/styles/blocks/_page-hero.scss.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Section;

defined( 'ABSPATH' ) || exit;

// On the front end the template renders for the queried page (the blog index uses the
// "Posts page" set in Settings > Reading); in the editor use the block's post.
if ( is_home() ) {
	$pageId = (int) get_option( 'page_for_posts' );
} elseif ( is_singular() ) {
	$pageId = (int) get_queried_object_id();
} else {
	$pageId = (int) $post_id;
}
$isPage = $pageId && 'page' === get_post_type( $pageId );

$pageTitle   = $isPage ? (string) get_the_title( $pageId ) : '';
$pageExcerpt = $isPage && has_excerpt( $pageId ) ? (string) get_the_excerpt( $pageId ) : '';

$sectionEyebrow     = $isPage ? trim( (string) get_field( 'page_hero_eyebrow', $pageId ) ) : '';
$sectionTitle       = $isPage ? trim( (string) get_field( 'page_hero_title', $pageId ) ) : '';
$sectionTitle       = '' !== $sectionTitle ? $sectionTitle : $pageTitle;
$sectionDescription = $isPage ? trim( (string) get_field( 'page_hero_description', $pageId ) ) : '';
$sectionDescription = '' !== $sectionDescription ? $sectionDescription : $pageExcerpt;

$backgroundUrl = $isPage ? (string) get_the_post_thumbnail_url( $pageId, 'full' ) : '';

if ( '' === $sectionTitle ) {
	if ( $is_preview ) {
		echo '<p>' . esc_html__( 'Page hero: shows the page title, eyebrow, description and featured image set on each page.', 'starter' ) . '</p>';
	}
	return;
}

$wrapper = array( 'class' => Section::classes( array( 'page-hero', 'alignfull' ) ) );
if ( '' !== $backgroundUrl ) {
	// get_block_wrapper_attributes() escapes the attribute value.
	$wrapper['style'] = '--page-hero-image: url("' . esc_url( $backgroundUrl ) . '");';
}

$islandProps = array(
	'sectionEyebrow'     => $sectionEyebrow,
	'sectionTitle'       => $sectionTitle,
	'sectionDescription' => $sectionDescription,
);
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="page-hero__inner" data-vue="PageHero" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<div class="page-hero__content">
			<?php if ( '' !== $sectionEyebrow ) : ?>
				<p class="page-hero__eyebrow"><?php echo esc_html( $sectionEyebrow ); ?></p>
			<?php else : ?>
				<hr class="page-hero__rule" />
			<?php endif; ?>

			<div class="page-hero__row">
				<h1 class="page-hero__title"><?php echo esc_html( $sectionTitle ); ?></h1>

				<?php if ( '' !== $sectionDescription ) : ?>
					<p class="page-hero__description"><?php echo esc_html( $sectionDescription ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
