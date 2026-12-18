<?php
/**
 * Editorial Split block (reusable): eyebrow on the left, heading, description,
 * optional button and optional supporting content on the right. Light or dark.
 *
 * Fields: acf-json/group_starter_editorial_split_block.json.
 * The right column is the Vue island src/frontend/components/EditorialSplit.vue,
 * with the same markup below as the no-JS / editor fallback.
 * Styles: src/styles/blocks/_editorial-split.scss.
 *
 * @package Starter
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Button;
use Starter\Core\Section;

defined( 'ABSPATH' ) || exit;

// Complete class names only (Tailwind / grep friendly): never concatenate.
$variantClasses = array(
	'light' => 'editorial-split--light',
	'dark'  => 'editorial-split--dark',
);
$columnClasses  = array(
	'1' => 'editorial-split__supporting--cols-1',
	'2' => 'editorial-split__supporting--cols-2',
);

$styleVariant = (string) get_field( 'style_variant' );
$styleVariant = isset( $variantClasses[ $styleVariant ] ) ? $styleVariant : 'light';

$supportingColumns = (string) get_field( 'supporting_columns' );
$supportingColumns = isset( $columnClasses[ $supportingColumns ] ) ? $supportingColumns : '2';

$sectionEyebrow     = trim( (string) get_field( 'eyebrow' ) );
$sectionTitle       = trim( (string) get_field( 'heading' ) );
$sectionDescription = trim( wp_kses_post( (string) get_field( 'description' ) ) );
$sectionLink        = Button::link( get_field( 'cta' ) );

$supportingItems = array();
foreach ( (array) get_field( 'supporting_content' ) as $row ) {
	$itemContent = trim( wp_kses_post( (string) ( $row['content'] ?? '' ) ) );
	if ( '' !== $itemContent ) {
		$supportingItems[] = $itemContent;
	}
}

// Heading is required; show a hint in the editor until it is set.
if ( '' === $sectionTitle ) {
	if ( $is_preview ) {
		echo '<p class="editorial-split-placeholder">' . esc_html__( 'Editorial Split: add a heading in the block sidebar.', 'starter' ) . '</p>';
	}
	return;
}

// Outlined button on dark, solid dark button on light.
$buttonOptions = array(
	'kind'    => 'button',
	'variant' => 'dark' === $styleVariant ? 'outline-light' : 'dark',
	'size'    => 'sm',
);

$islandProps = array(
	'sectionTitle'       => $sectionTitle,
	'sectionDescription' => $sectionDescription,
	'link'               => $sectionLink,
	'buttonVariant'      => $buttonOptions['variant'],
	'supportingItems'    => $supportingItems,
	'supportingColumns'  => (int) $supportingColumns,
);

$wrapper = array( 'class' => Section::classes( array( 'editorial-split', $variantClasses[ $styleVariant ] ) ) );
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="editorial-split__container">
		<?php if ( '' !== $sectionEyebrow ) : ?>
			<p class="editorial-split__eyebrow"><?php echo esc_html( $sectionEyebrow ); ?></p>
		<?php endif; ?>

		<div class="editorial-split__content" data-vue="EditorialSplit" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
			<h2 class="editorial-split__heading"><?php echo esc_html( $sectionTitle ); ?></h2>

			<?php if ( '' !== $sectionDescription ) : ?>
				<div class="editorial-split__description"><?php echo $sectionDescription; // phpcs:ignore WordPress.Security.EscapeOutput -- Sanitised with wp_kses_post above. ?></div>
			<?php endif; ?>

			<?php if ( $sectionLink ) : ?>
				<div class="editorial-split__actions">
					<?php Button::render( $sectionLink, $buttonOptions ); ?>
				</div>
			<?php endif; ?>

			<?php if ( $supportingItems ) : ?>
				<div class="editorial-split__supporting <?php echo esc_attr( $columnClasses[ $supportingColumns ] ); ?>">
					<?php foreach ( $supportingItems as $itemContent ) : ?>
						<div class="editorial-split__supporting-item"><?php echo $itemContent; // phpcs:ignore WordPress.Security.EscapeOutput -- Sanitised with wp_kses_post above. ?></div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
