<?php
/**
 * Offerings block (reusable). Insert it on any page from the block inserter.
 *
 * Fields belong to each block instance (acf-json/group_starter_offerings_block.json).
 * The list is the Vue island src/frontend/components/Offerings.vue, with the same
 * markup below as the no-JS / editor fallback.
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

$sectionTitle = trim( (string) get_field( 'title' ) );
$sectionIndex = trim( (string) get_field( 'index' ) );

$offerings = array();
foreach ( (array) get_field( 'items' ) as $row ) {
	$offeringTitle = trim( (string) ( $row['title'] ?? '' ) );
	if ( '' === $offeringTitle ) {
		continue;
	}
	$offerings[] = array(
		'title' => $offeringTitle,
		'text'  => trim( (string) ( $row['text'] ?? '' ) ),
		'link'  => Button::link( $row['link'] ?? null ),
	);
}

// Title and at least one offering are required; show a hint in the editor until then.
if ( '' === $sectionTitle || ! $offerings ) {
	if ( $is_preview ) {
		echo '<p class="offerings-placeholder">' . esc_html__( 'Offerings: add a title and at least one offering in the block sidebar.', 'starter' ) . '</p>';
	}
	return;
}

$islandProps = array( 'offerings' => $offerings );
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => Section::classes( array( 'offerings' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<h2 class="offerings-title"><?php echo esc_html( $sectionTitle ); ?></h2>

	<div data-vue="Offerings" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<ul class="offerings-list">
			<?php foreach ( $offerings as $offering ) : ?>
				<li class="offerings-item">
					<h3 class="offerings-item__title"><?php echo esc_html( $offering['title'] ); ?></h3>
					<?php if ( '' !== $offering['text'] ) : ?>
						<p class="offerings-item__text"><?php echo esc_html( $offering['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( $offering['link'] ) : ?>
						<a
							class="offerings-link"
							href="<?php echo esc_url( $offering['link']['url'] ); ?>"
							<?php echo $offering['link']['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
						>
							<span><?php echo esc_html( $offering['link']['title'] ); ?></span>
							<span class="offerings-link-arrow" aria-hidden="true"><span></span></span>
						</a>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>

	<?php if ( '' !== $sectionIndex ) : ?>
		<div class="fold-index" aria-hidden="true"><?php echo esc_html( $sectionIndex ); ?></div>
	<?php endif; ?>
</section>
