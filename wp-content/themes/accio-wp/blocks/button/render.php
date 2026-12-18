<?php
/**
 * Button block (ACF / SCF): regular button, link with arrow, or button with arrow.
 *
 * Markup and classes come from Starter\Core\Button (same as CtaButton.vue).
 * Styles: src/styles/blocks/_button.scss.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

defined( 'ABSPATH' ) || exit;

use Starter\Core\Button;

$buttonLink = Button::link( get_field( 'link' ) );

if ( null === $buttonLink ) {
	if ( $is_preview ) {
		echo '<p>' . esc_html__( 'Choose a link for this button.', 'starter' ) . '</p>';
	}
	return;
}
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php
	Button::render(
		$buttonLink,
		array(
			'kind'       => get_field( 'kind' ),
			'variant'    => get_field( 'style' ),
			'size'       => get_field( 'size' ),
			'color'      => get_field( 'color' ),
			'full_width' => (bool) get_field( 'full_width' ),
		)
	);
	?>
</div>
