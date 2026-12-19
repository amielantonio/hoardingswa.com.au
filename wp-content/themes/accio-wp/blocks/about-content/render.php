<?php
/**
 * About Content block: a yellow eyebrow and a large statement, then numbered rows
 * (01, 02, …) of heading, text and an optional button, separated by thin rules.
 *
 * Fields: acf-json/group_starter_about_content_block.json (+ Section: Borders).
 * Each row's button uses one of the three designs (inc/Core/Button.php) and a colour.
 * The rows are the Vue island src/frontend/components/AboutContent.vue,
 * with the same markup below as the no-JS / editor fallback.
 * Styles: src/styles/blocks/_about-content.scss.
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
	'light' => 'about-content--light',
	'white' => 'about-content--white',
	'dark'  => 'about-content--dark',
);

$sectionBackground = (string) get_field( 'background' );
$sectionBackground = isset( $backgroundClasses[ $sectionBackground ] ) ? $sectionBackground : 'light';

$sectionEyebrow = trim( (string) get_field( 'eyebrow' ) );
$sectionTitle   = trim( (string) get_field( 'title' ) );

$contentRows = array();
foreach ( (array) get_field( 'rows' ) as $row ) {
	$rowHeading = trim( (string) ( $row['heading'] ?? '' ) );
	if ( '' === $rowHeading ) {
		continue;
	}

	$rowLink   = Button::link( $row['button'] ?? null );
	$rowButton = null;
	if ( $rowLink ) {
		$rowButton = array_merge(
			$rowLink,
			array(
				'kind'    => Button::kind( $row['button_kind'] ?? 'link-arrow' ),
				'variant' => Button::variant( $row['button_style'] ?? 'dark' ),
				'color'   => Button::color( $row['button_color'] ?? 'dark' ),
			)
		);
	}

	$contentRows[] = array(
		'number'  => str_pad( (string) ( count( $contentRows ) + 1 ), 2, '0', STR_PAD_LEFT ),
		'heading' => $rowHeading,
		'content' => trim( wp_kses_post( (string) ( $row['content'] ?? '' ) ) ),
		'button'  => $rowButton,
	);
}

// At least one row is required; show a hint in the editor until then.
if ( ! $contentRows ) {
	if ( $is_preview ) {
		echo '<p class="about-content-placeholder">' . esc_html__( 'About Content: add at least one row in the block sidebar.', 'starter' ) . '</p>';
	}
	return;
}

// Rows are h3 under the statement, or h2 when there is no statement.
$rowHeadingLevel = '' !== $sectionTitle ? 3 : 2;

$islandProps = array(
	'rows'         => $contentRows,
	'headingLevel' => $rowHeadingLevel,
);
?>
<section <?php echo get_block_wrapper_attributes( array( 'class' => Section::classes( array( 'about-content', $backgroundClasses[ $sectionBackground ] ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( '' !== $sectionEyebrow || '' !== $sectionTitle ) : ?>
		<header class="about-content__intro">
			<?php if ( '' !== $sectionEyebrow ) : ?>
				<p class="about-content__eyebrow"><?php echo esc_html( $sectionEyebrow ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $sectionTitle ) : ?>
				<h2 class="about-content__title"><?php echo esc_html( $sectionTitle ); ?></h2>
			<?php endif; ?>
		</header>
	<?php endif; ?>

	<div class="about-content__island" data-vue="AboutContent" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
		<ol class="about-content__rows">
			<?php foreach ( $contentRows as $contentRow ) : ?>
				<li class="about-content__row">
					<span class="about-content__number" aria-hidden="true"><?php echo esc_html( $contentRow['number'] ); ?></span>
					<div class="about-content__body">
						<?php if ( 3 === $rowHeadingLevel ) : ?>
							<h3 class="about-content__heading"><?php echo esc_html( $contentRow['heading'] ); ?></h3>
						<?php else : ?>
							<h2 class="about-content__heading"><?php echo esc_html( $contentRow['heading'] ); ?></h2>
						<?php endif; ?>

						<?php if ( '' !== $contentRow['content'] ) : ?>
							<div class="about-content__text"><?php echo $contentRow['content']; // phpcs:ignore WordPress.Security.EscapeOutput -- Sanitised with wp_kses_post above. ?></div>
						<?php endif; ?>

						<?php if ( $contentRow['button'] ) : ?>
							<div class="about-content__actions">
								<?php Button::render( $contentRow['button'], $contentRow['button'] ); ?>
							</div>
						<?php endif; ?>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
