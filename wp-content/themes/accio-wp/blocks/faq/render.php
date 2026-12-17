<?php
/**
 * FAQ block (ACF / SCF).
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

defined( 'ABSPATH' ) || exit;

$heading = (string) get_field( 'heading' );
$items   = array();

if ( have_rows( 'items' ) ) {
	while ( have_rows( 'items' ) ) {
		the_row();
		$items[] = array(
			'question' => wp_strip_all_tags( (string) get_sub_field( 'question' ) ),
			'answer'   => wp_kses_post( (string) get_sub_field( 'answer' ) ),
		);
	}
}

if ( ! $items ) {
	if ( $is_preview ) {
		echo '<p>' . esc_html__( 'Add some questions to this FAQ block.', 'starter' ) . '</p>';
	}
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => 'my-12' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( $heading ) : ?>
		<h2 class="mb-6"><?php echo esc_html( $heading ); ?></h2>
	<?php endif; ?>

	<?php // Vue takes over this node. The <details> markup is the no-JS / editor fallback. ?>
	<div data-vue="Accordion" data-props="<?php echo esc_attr( wp_json_encode( array( 'items' => $items ) ) ); ?>">
		<?php foreach ( $items as $item ) : ?>
			<details class="border-b border-muted/20 py-3">
				<summary class="cursor-pointer font-medium"><?php echo esc_html( $item['question'] ); ?></summary>
				<div class="pt-2"><?php echo wp_kses_post( $item['answer'] ); ?></div>
			</details>
		<?php endforeach; ?>
	</div>
</section>
