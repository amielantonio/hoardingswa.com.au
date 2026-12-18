<?php
/**
 * Page Hero (inner pages).
 *
 * Placed directly in templates/page.html. Content comes from the "Page hero"
 * fields on each page (acf-json/group_starter_page_hero.json; every page except
 * the homepage). Background is rendered here; the text is the Vue island
 * src/frontend/components/PageHero.vue, with the same markup below as the
 * no-JS / editor fallback.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */


use Starter\Core\Section;

defined( 'ABSPATH' ) || exit;

// On the front end the template renders for the queried page; in the editor use the block's post.
$pageId = is_singular() ? (int) get_queried_object_id() : (int) $post_id;
$isPage = $pageId && 'page' === get_post_type( $pageId );

// Page title (and excerpt, if pages ever get one) are the fallbacks for empty fields.
$pageTitle    = $isPage ? (string) get_the_title( $pageId ) : '';
$pageSubtitle = $isPage && has_excerpt( $pageId ) ? (string) get_the_excerpt( $pageId ) : '';

$sectionTitle    = $isPage ? trim( (string) get_field( 'page_hero_title', $pageId ) ) : '';
$sectionTitle    = '' !== $sectionTitle ? $sectionTitle : $pageTitle;
$sectionSubtitle = $isPage ? trim( (string) get_field( 'page_hero_subtitle', $pageId ) ) : '';
$sectionSubtitle = '' !== $sectionSubtitle ? $sectionSubtitle : $pageSubtitle;
$sectionContent  = $isPage ? trim( wp_kses_post( (string) get_field( 'page_hero_content', $pageId ) ) ) : '';

$backgroundId  = $isPage ? (int) get_field( 'page_hero_background_image', $pageId ) : 0;
$backgroundUrl = $backgroundId ? (string) wp_get_attachment_image_url( $backgroundId, 'full' ) : '';

if ( '' === $sectionTitle ) {
	if ( $is_preview ) {
		echo '<p>' . esc_html__( 'Page hero: shows the page title, subtitle and background set on each page.', 'starter' ) . '</p>';
	}
	return;
}

$wrapper = array( 'class' => Section::classes( array( 'page-hero', 'alignfull' ) ) );
if ( '' !== $backgroundUrl ) {
	// get_block_wrapper_attributes() escapes the attribute value.
	$wrapper['style'] = '--page-hero-image: url("' . esc_url( $backgroundUrl ) . '");';
}

$islandProps = array(
	'sectionTitle'    => $sectionTitle,
	'sectionSubtitle' => $sectionSubtitle,
	'sectionContent'  => $sectionContent,
);
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="page-hero__inner" data-vue="PageHero" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<div class="page-hero__content">
			<h1 class="page-hero__title"><?php echo esc_html( $sectionTitle ); ?></h1>

			<?php if ( '' !== $sectionSubtitle ) : ?>
				<p class="page-hero__subtitle"><?php echo esc_html( $sectionSubtitle ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $sectionContent ) : ?>
				<div class="page-hero__body"><?php echo wp_kses_post( $sectionContent ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
