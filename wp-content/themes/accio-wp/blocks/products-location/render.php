<?php
/**
 * Product Location: static section with the map of Australia (Western Australia and
 * Perth highlighted) on the left and the local-knowledge text on the right.
 *
 * Placed in templates/single-product.html, above the Call to Action. No fields: the
 * copy is below (translatable) and the map is assets/images/australia-map-wa.webp
 * (transparent background, for the dark section).
 * Styles: src/styles/blocks/_products-location.scss.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

defined( 'ABSPATH' ) || exit;

$sectionTitle   = __( 'Local knowledge. Certified protection.', 'starter' );
$sectionContent = __( 'Based in Perth, Western Australia, Hoardings WA supplies quality construction hoarding and temporary fencing solutions to meet the needs of local builders, contractors, and commercial projects.', 'starter' );
$titleId        = 'products-location-title';
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'products-location' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> aria-labelledby="<?php echo esc_attr( $titleId ); ?>">
	<div class="products-location__grid">
		<div class="products-location__media">
			<img
				class="products-location__map"
				src="<?php echo esc_url( get_theme_file_uri( 'assets/images/australia-map-wa.webp' ) ); ?>"
				width="1180"
				height="999"
				alt="<?php esc_attr_e( 'Map of Australia with Western Australia highlighted and Perth marked', 'starter' ); ?>"
				loading="lazy"
				decoding="async"
			>
		</div>

		<div class="products-location__content">
			<h2 class="products-location__title" id="<?php echo esc_attr( $titleId ); ?>"><?php echo esc_html( $sectionTitle ); ?></h2>
			<p class="products-location__text"><?php echo esc_html( $sectionContent ); ?></p>
		</div>
	</div>
</section>
