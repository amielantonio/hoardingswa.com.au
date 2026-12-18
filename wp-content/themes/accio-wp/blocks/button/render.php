<?php
/**
 * CTA Button block (ACF / SCF).
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

defined( 'ABSPATH' ) || exit;

use Starter\Core\Button;

$starter_button_link = Button::link( get_field( 'link' ) );

if ( null === $starter_button_link ) {
	if ( $is_preview ) {
		echo '<p>' . esc_html__( 'Choose a link for this button.', 'starter' ) . '</p>';
	}
	return;
}

$starter_button_classes = Button::classes(
	Button::variant( get_field( 'style' ) ),
	Button::size( get_field( 'size' ) ),
	(bool) get_field( 'full_width' )
);
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<a
		class="<?php echo esc_attr( $starter_button_classes ); ?>"
		href="<?php echo esc_url( $starter_button_link['url'] ); ?>"
		<?php if ( $starter_button_link['target'] ) : ?>
			target="_blank" rel="noopener noreferrer"
		<?php endif; ?>
	><?php echo esc_html( $starter_button_link['title'] ); ?></a>
</div>
