<?php
/**
 * Call to Action block: title and subtitle on the left, a button with arrow on the right.
 * Background and font colour are each primary (yellow), light (white) or dark (charcoal).
 *
 * Fields: acf-json/group_starter_call_to_action_block.json.
 * The content is the Vue island src/frontend/components/CallToAction.vue,
 * with the same markup below as the no-JS / editor fallback.
 * Styles: src/styles/blocks/_call-to-action.scss.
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
$backgroundClasses = array(
	'primary' => 'call-to-action--bg-primary',
	'light'   => 'call-to-action--bg-light',
	'dark'    => 'call-to-action--bg-dark',
);
$textClasses       = array(
	'primary' => 'call-to-action--text-primary',
	'light'   => 'call-to-action--text-light',
	'dark'    => 'call-to-action--text-dark',
);

$sectionBackground = (string) get_field( 'background' );
$sectionBackground = isset( $backgroundClasses[ $sectionBackground ] ) ? $sectionBackground : 'primary';

$textColor = (string) get_field( 'text_color' );
$textColor = isset( $textClasses[ $textColor ] ) ? $textColor : 'dark';

$sectionTitle    = trim( (string) get_field( 'title' ) );
$sectionSubtitle = trim( (string) get_field( 'subtitle' ) );
$sectionLink     = Button::link( get_field( 'cta' ) );

// Title is required; show a hint in the editor until it is set.
if ( '' === $sectionTitle ) {
	if ( $is_preview ) {
		echo '<p class="call-to-action-placeholder">' . esc_html__( 'Call to Action: add a title in the block sidebar.', 'starter' ) . '</p>';
	}
	return;
}

// Button with arrow: yellow on the dark background, dark everywhere else.
$buttonOptions = array(
	'kind'    => 'button-arrow',
	'variant' => 'dark' === $sectionBackground ? 'primary' : 'dark',
	'size'    => 'md',
);

$islandProps = array(
	'sectionTitle'    => $sectionTitle,
	'sectionSubtitle' => $sectionSubtitle,
	'link'            => $sectionLink,
	'buttonVariant'   => $buttonOptions['variant'],
);

$wrapper = array(
	'class' => Section::classes( array( 'call-to-action', $backgroundClasses[ $sectionBackground ], $textClasses[ $textColor ] ) ),
);
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="call-to-action__island" data-vue="CallToAction" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<div class="call-to-action__text">
			<h2 class="call-to-action__title"><?php echo esc_html( $sectionTitle ); ?></h2>

			<?php if ( '' !== $sectionSubtitle ) : ?>
				<p class="call-to-action__subtitle"><?php echo esc_html( $sectionSubtitle ); ?></p>
			<?php endif; ?>
		</div>

		<?php if ( $sectionLink ) : ?>
			<div class="call-to-action__actions">
				<?php Button::render( $sectionLink, $buttonOptions ); ?>
			</div>
		<?php endif; ?>
	</div>
</section>
