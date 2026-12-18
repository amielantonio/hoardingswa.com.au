<?php
/**
 * Product Hero: first section of a single product page.
 *
 * Placed directly in templates/single-product.html. Content comes from the product
 * (title, Product Details fields, taxonomies), not from the block. Breadcrumbs and
 * image are rendered here; the text column is the Vue island
 * src/frontend/components/ProductsHero.vue, with the same markup below as the
 * no-JS / editor fallback.
 * Styles: src/styles/blocks/_products-hero.scss.
 *
 * Buttons by availability (Products::availability()):
 *  - Supply & Install  "Request a Quote"          button with arrow, primary, under a
 *                                                 "Supply & Install" label with an info tooltip.
 *  - For Hire          "Hire"                     regular button, outline primary.
 *  - For Sale          "Planning to Buy Instead?" regular button, outline dark, opens call / email.
 * Hire and Buy sit joined together below the quote button, after an "or" divider.
 * Quote and Hire are <button>s that dispatch a `starter:product-enquiry` event
 * ({ type: 'quote' | 'hire', productId, productTitle }) for the enquiry form to pick up later.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Button;
use Starter\Core\Icons;
use Starter\Core\Products;

defined( 'ABSPATH' ) || exit;

// On the front end the template renders for the queried product. In the editor (Site Editor
// template, no product in context) preview the latest product instead.
$productId = is_singular( Products::POST_TYPE ) ? (int) get_queried_object_id() : (int) $post_id;
if ( Products::POST_TYPE !== get_post_type( $productId ) && $is_preview ) {
	$latest    = get_posts(
		array(
			'post_type'      => Products::POST_TYPE,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	$productId = $latest ? (int) $latest[0] : 0;
}

if ( ! $productId || Products::POST_TYPE !== get_post_type( $productId ) ) {
	if ( $is_preview ) {
		echo '<p>' . esc_html__( 'Product hero: shows the product name, image, description and enquiry buttons. Add a product to preview it.', 'starter' ) . '</p>';
	}
	return;
}

$pageTitle      = (string) get_the_title( $productId );
$breadcrumbTerm = Products::breadcrumb_term( $productId );

$sectionEyebrow = trim( (string) get_field( 'eyebrow', $productId ) );
if ( '' === $sectionEyebrow && $breadcrumbTerm ) {
	$sectionEyebrow = $breadcrumbTerm->name;
}
$sectionContent = trim( wp_kses_post( (string) get_field( 'description', $productId ) ) );

$imageId = (int) get_field( 'main_image', $productId, false );
if ( ! $imageId ) {
	$imageId = (int) get_post_thumbnail_id( $productId );
}

// Breadcrumbs: Home / Products / {brand, else category, else industry} / {product}.
$archiveUrl  = get_post_type_archive_link( Products::POST_TYPE );
$breadcrumbs = array(
	array(
		'title' => __( 'Home', 'starter' ),
		'url'   => home_url( '/' ),
	),
	array(
		'title' => __( 'Products', 'starter' ),
		'url'   => is_string( $archiveUrl ) ? $archiveUrl : '',
	),
);
if ( $breadcrumbTerm ) {
	$termUrl       = get_term_link( $breadcrumbTerm );
	$breadcrumbs[] = array(
		'title' => $breadcrumbTerm->name,
		'url'   => is_string( $termUrl ) ? $termUrl : '',
	);
}

// Actions, in this order. Contact details for "buy" come from Site Options.
$availability = Products::availability( $productId );
$phone        = trim( (string) get_field( 'office_contact', 'option' ) );
$email        = sanitize_email( (string) get_field( 'site_email', 'option' ) );
$phoneHref    = preg_replace( '/[^0-9+]/', '', $phone );

$buyOptions = array();
if ( '' !== $phoneHref ) {
	$buyOptions[] = array(
		'icon'  => 'phone',
		/* translators: %s: phone number. */
		'title' => sprintf( __( 'Call %s', 'starter' ), $phone ),
		'url'   => 'tel:' . $phoneHref,
	);
}
if ( '' !== $email ) {
	$buyOptions[] = array(
		'icon'  => 'mail',
		'title' => __( 'Email us', 'starter' ),
		'url'   => 'mailto:' . $email . '?subject=' . rawurlencode(
			/* translators: %s: product name. */
			sprintf( __( 'Buying: %s', 'starter' ), $pageTitle )
		),
	);
}

$actions = array();
if ( in_array( Products::SUPPLY_INSTALL, $availability, true ) ) {
	$actions[] = array(
		'type'    => 'quote',
		'title'   => __( 'Request a Quote', 'starter' ),
		'kind'    => 'button-arrow',
		'variant' => 'primary',
	);
}
if ( in_array( Products::FOR_HIRE, $availability, true ) ) {
	$actions[] = array(
		'type'    => 'hire',
		'title'   => __( 'Hire', 'starter' ),
		'kind'    => 'button',
		'variant' => 'outline-primary',
	);
}
if ( in_array( Products::FOR_SALE, $availability, true ) && $buyOptions ) {
	$actions[] = array(
		'type'    => 'buy',
		'title'   => __( 'Planning to Buy Instead?', 'starter' ),
		'kind'    => 'button',
		'variant' => 'outline-dark',
	);
}

// Icon markup is a theme constant (Icons::svg), safe for v-html.
$buyOptions = array_map(
	static fn( array $option ): array => $option + array( 'iconSvg' => Icons::svg( $option['icon'] ) ),
	$buyOptions
);

$actions = array_map(
	static fn( array $heroAction ): array => $heroAction + array( 'classes' => Button::classes( $heroAction ) ),
	$actions
);

// "Request a Quote" on its own; Hire and Buy joined below it.
$quoteAction  = null;
$otherActions = array();
foreach ( $actions as $heroAction ) {
	if ( 'quote' === $heroAction['type'] ) {
		$quoteAction = $heroAction;
	} else {
		$otherActions[] = $heroAction;
	}
}

$islandProps = array(
	'productId'      => $productId,
	'sectionTitle'   => $pageTitle,
	'sectionEyebrow' => $sectionEyebrow,
	'sectionContent' => $sectionContent,
	'actions'        => $actions,
	'buyOptions'     => $buyOptions,
	'chevronSvg'     => Icons::svg( 'chevron-down' ),
	'infoSvg'        => Icons::svg( 'info' ),
	'labels'         => array(
		'quote'     => __( 'Supply & Install', 'starter' ),
		'tip'       => __( 'We supply and install this product on your site. Request a quote for your project.', 'starter' ),
		'tipButton' => __( 'What is Supply & Install?', 'starter' ),
		'or'        => __( 'or', 'starter' ),
		'others'    => __( 'Other options', 'starter' ),
	),
);
$tipId       = 'products-hero-tip-' . $productId;

?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'products-hero' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="products-hero__inner">
		<nav class="products-hero__breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'starter' ); ?>">
			<ol>
				<?php foreach ( $breadcrumbs as $index => $crumb ) : ?>
					<li>
						<?php if ( '' !== $crumb['url'] ) : ?>
							<a href="<?php echo esc_url( $crumb['url'] ); ?>">
								<?php if ( 0 === $index ) : ?>
									<?php echo Icons::svg( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant. ?>
								<?php endif; ?>
								<?php echo esc_html( $crumb['title'] ); ?>
							</a>
						<?php else : ?>
							<span><?php echo esc_html( $crumb['title'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
				<li><span aria-current="page"><?php echo esc_html( $pageTitle ); ?></span></li>
			</ol>
		</nav>

		<div class="products-hero__grid">
			<div class="products-hero__media">
				<?php
				if ( $imageId ) {
					echo wp_get_attachment_image(
						$imageId,
						'large',
						false,
						array(
							'class'         => 'products-hero__image',
							'sizes'         => '(min-width: 1024px) 55vw, 100vw',
							'loading'       => 'eager',
							'fetchpriority' => 'high',
						)
					);
				}
				?>
			</div>

			<div class="products-hero__content-wrap" data-vue="ProductsHero" data-props="<?php echo esc_attr( (string) wp_json_encode( $islandProps ) ); ?>">
				<div class="products-hero__content">
					<?php if ( '' !== $sectionEyebrow ) : ?>
						<p class="products-hero__eyebrow"><?php echo esc_html( $sectionEyebrow ); ?></p>
					<?php endif; ?>

					<h1 class="products-hero__title"><?php echo esc_html( $pageTitle ); ?></h1>

					<?php if ( '' !== $sectionContent ) : ?>
						<div class="products-hero__body"><?php echo wp_kses_post( $sectionContent ); ?></div>
					<?php endif; ?>

					<?php if ( $actions ) : ?>
						<div class="products-hero__actions">
							<?php if ( $quoteAction ) : ?>
								<div class="products-hero__quote">
									<p class="products-hero__action-label">
										<?php echo esc_html( $islandProps['labels']['quote'] ); ?>
										<span class="products-hero__tip">
											<button type="button" class="products-hero__tip-toggle" aria-describedby="<?php echo esc_attr( $tipId ); ?>" aria-label="<?php echo esc_attr( $islandProps['labels']['tipButton'] ); ?>">
												<?php echo Icons::svg( 'info' ); // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant. ?>
											</button>
											<span class="products-hero__tip-text" id="<?php echo esc_attr( $tipId ); ?>" role="tooltip"><?php echo esc_html( $islandProps['labels']['tip'] ); ?></span>
										</span>
									</p>
									<button type="button" class="<?php echo esc_attr( $quoteAction['classes'] ); ?>" data-product-action="quote">
										<span class="btn__label"><?php echo esc_html( $quoteAction['title'] ); ?></span>
										<span class="btn-arrow" aria-hidden="true"><span></span></span>
									</button>
								</div>
							<?php endif; ?>

							<?php if ( $quoteAction && $otherActions ) : ?>
								<p class="products-hero__or"><span><?php echo esc_html( $islandProps['labels']['or'] ); ?></span></p>
							<?php endif; ?>

							<?php if ( $otherActions ) : ?>
								<div class="products-hero__group" role="group" aria-label="<?php echo esc_attr( $islandProps['labels']['others'] ); ?>">
									<?php foreach ( $otherActions as $heroAction ) : ?>
										<?php if ( 'buy' === $heroAction['type'] ) : ?>
											<details class="products-hero__buy">
												<summary class="<?php echo esc_attr( $heroAction['classes'] ); ?>">
													<span class="btn__label"><?php echo esc_html( $heroAction['title'] ); ?></span>
													<span class="products-hero__chevron"><?php echo Icons::svg( 'chevron-down' ); // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant. ?></span>
												</summary>
												<ul class="products-hero__menu">
													<?php foreach ( $buyOptions as $option ) : ?>
														<li>
															<a href="<?php echo esc_url( $option['url'], array( 'tel', 'mailto' ) ); ?>">
																<?php echo Icons::svg( $option['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant. ?>
																<?php echo esc_html( $option['title'] ); ?>
															</a>
														</li>
													<?php endforeach; ?>
												</ul>
											</details>
										<?php else : ?>
											<button type="button" class="<?php echo esc_attr( $heroAction['classes'] ); ?>" data-product-action="<?php echo esc_attr( $heroAction['type'] ); ?>">
												<span class="btn__label"><?php echo esc_html( $heroAction['title'] ); ?></span>
											</button>
										<?php endif; ?>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>
