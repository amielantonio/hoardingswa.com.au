<?php
/**
 * Product Features: the product's key features as an icon list (left) beside the
 * features image (right). Static, no island.
 *
 * Placed in templates/single-product.html. Content comes from the product's Features
 * tab (acf-json/group_starter_product_details.json): repeater `features`
 * (icon, title, text) and `features_image`. Hidden when the product has no features.
 * Styles: src/styles/blocks/_products-features.scss.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Icons;
use Starter\Core\Products;

defined( 'ABSPATH' ) || exit;

$productId = Products::current_id( (int) $post_id, (bool) $is_preview );

$features = array();
foreach ( $productId ? (array) get_field( 'features', $productId ) : array() as $row ) {
	$featureTitle = trim( (string) ( $row['title'] ?? '' ) );
	if ( '' === $featureTitle ) {
		continue;
	}
	$iconSvg    = Icons::svg( (string) ( $row['icon'] ?? '' ) );
	$features[] = array(
		'iconSvg' => '' !== $iconSvg ? $iconSvg : Icons::svg( 'check' ),
		'title'   => $featureTitle,
		'text'    => trim( (string) ( $row['text'] ?? '' ) ),
	);
}

if ( ! $features ) {
	if ( $is_preview ) {
		echo '<p class="products-features-placeholder">' . esc_html__( 'Product features: add features in the product\'s Features tab to show this section.', 'starter' ) . '</p>';
	}
	return;
}

$imageId  = (int) get_field( 'features_image', $productId );
$titleId  = 'products-features-' . $productId . '-title';
$hasImage = $imageId && wp_attachment_is_image( $imageId );
?>
<section
	<?php echo get_block_wrapper_attributes( array( 'class' => $hasImage ? 'products-features' : 'products-features products-features--no-image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	aria-labelledby="<?php echo esc_attr( $titleId ); ?>"
>
	<h2 class="products-features__label" id="<?php echo esc_attr( $titleId ); ?>"><?php esc_html_e( 'Key features', 'starter' ); ?></h2>

	<div class="products-features__grid">
		<ul class="products-features__list">
			<?php foreach ( $features as $feature ) : ?>
				<li class="products-features__item">
					<span class="products-features__icon"><?php echo $feature['iconSvg']; // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant SVG from Icons. ?></span>
					<div class="products-features__body">
						<h3 class="products-features__title"><?php echo esc_html( $feature['title'] ); ?></h3>
						<?php if ( '' !== $feature['text'] ) : ?>
							<p class="products-features__text"><?php echo esc_html( $feature['text'] ); ?></p>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php if ( $hasImage ) : ?>
			<div class="products-features__media">
				<?php
				echo wp_get_attachment_image(
					$imageId,
					'large',
					false,
					array(
						'class'   => 'products-features__image',
						'loading' => 'lazy',
						'sizes'   => '(max-width: 1024px) 90vw, 45vw',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
</section>
