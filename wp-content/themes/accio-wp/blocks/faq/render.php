<?php
/**
 * FAQ block: eyebrow, title and description on the left; an accordion of questions
 * on the right. Gray, light or dark, with the big section number at the bottom left.
 *
 * Fields: acf-json/group_starter_faq_block.json (+ Section: Borders).
 * The accordion is the Vue island src/frontend/components/FaqAccordion.vue,
 * with the same markup below as the no-JS / editor fallback.
 * Styles: src/styles/blocks/_faq.scss.
 *
 * Markup follows the WAI-ARIA accordion pattern: each question is a <button> inside
 * a heading, with aria-expanded and aria-controls; each answer is a panel labelled
 * by its button. Closed panels use hidden="until-found", so find-in-page still
 * reaches them and opens them. With "FAQ rich results" on, the block is also a
 * schema.org FAQPage (microdata) of Question / acceptedAnswer pairs.
 *
 * @package Starter
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Section;

defined( 'ABSPATH' ) || exit;

// Complete class names only (Tailwind / grep friendly): never concatenate.
$backgroundClasses = array(
	'gray'  => 'faq--gray',
	'light' => 'faq--light',
	'dark'  => 'faq--dark',
);

$sectionBackground = (string) get_field( 'background' );
$sectionBackground = isset( $backgroundClasses[ $sectionBackground ] ) ? $sectionBackground : 'gray';

$sectionEyebrow     = trim( (string) get_field( 'eyebrow' ) );
$sectionTitle       = trim( (string) get_field( 'heading' ) );
$sectionDescription = trim( (string) get_field( 'description' ) );
$sectionIndex       = trim( (string) get_field( 'index' ) );

// The Product FAQ block (blocks/products-faq) sets $faqRows to the product's questions
// before including this file; otherwise use the block's own questions.
$faqRows   = isset( $faqRows ) ? (array) $faqRows : (array) get_field( 'items' );
$questions = array();
foreach ( $faqRows as $row ) {
	$questionText = trim( wp_strip_all_tags( (string) ( $row['question'] ?? '' ) ) );
	if ( '' === $questionText ) {
		continue;
	}
	$questions[] = array(
		'question' => $questionText,
		'answer'   => trim( wp_kses_post( (string) ( $row['answer'] ?? '' ) ) ),
	);
}

// At least one question is required; show a hint in the editor until then.
if ( ! $questions ) {
	if ( $is_preview ) {
		echo '<p class="faq-placeholder">' . esc_html__( 'FAQ: add at least one question in the block sidebar.', 'starter' ) . '</p>';
	}
	return;
}

// Open on load: none, first or all. "All open" always allows several open at once.
$openOnLoad    = (string) get_field( 'open_on_load' );
$openOnLoad    = in_array( $openOnLoad, array( 'none', 'first', 'all' ), true ) ? $openOnLoad : 'first';
$allowMultiple = 'all' === $openOnLoad || (bool) get_field( 'allow_multiple' );

$openIndexes = array();
if ( 'first' === $openOnLoad ) {
	$openIndexes = array( 0 );
} elseif ( 'all' === $openOnLoad ) {
	$openIndexes = array_keys( $questions );
}

// Never saved (null) follows the field default (on).
$schemaRaw     = get_field( 'faq_schema' );
$hasFaqSchema  = null === $schemaRaw || (bool) $schemaRaw;
$hasRegionRole = count( $questions ) <= 6; // WAI-ARIA: skip role="region" when there are many panels.

// Unique per block instance, the same in PHP and Vue.
$baseId = 'faq-' . substr( md5( (string) ( $block['id'] ?? wp_unique_id() ) ), 0, 8 );

$wrapperClasses = array( 'faq', $backgroundClasses[ $sectionBackground ] );
if ( '' !== $sectionIndex ) {
	$wrapperClasses[] = 'faq--has-index';
}

$islandProps = array(
	'baseId'        => $baseId,
	'questions'     => $questions,
	'openIndexes'   => $openIndexes,
	'allowMultiple' => $allowMultiple,
	'schema'        => $hasFaqSchema,
	'regionRole'    => $hasRegionRole,
);
?>
<section
	<?php echo get_block_wrapper_attributes( array( 'class' => Section::classes( $wrapperClasses ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php echo '' !== $sectionTitle ? 'aria-labelledby="' . esc_attr( $baseId . '-title' ) . '"' : ''; ?>
	<?php echo $hasFaqSchema ? 'itemscope itemtype="https://schema.org/FAQPage"' : ''; ?>
>
	<div class="faq__container">
		<?php if ( '' !== $sectionEyebrow || '' !== $sectionTitle || '' !== $sectionDescription ) : ?>
			<div class="faq__intro">
				<?php if ( '' !== $sectionEyebrow ) : ?>
					<p class="faq__eyebrow"><?php echo esc_html( $sectionEyebrow ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $sectionTitle ) : ?>
					<h2 class="faq__title" id="<?php echo esc_attr( $baseId . '-title' ); ?>"><?php echo esc_html( $sectionTitle ); ?></h2>
				<?php endif; ?>

				<?php if ( '' !== $sectionDescription ) : ?>
					<p class="faq__description"><?php echo esc_html( $sectionDescription ); ?></p>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="faq__accordion" data-vue="FaqAccordion" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
			<?php foreach ( $questions as $i => $item ) : ?>
				<?php
				$isOpen   = in_array( $i, $openIndexes, true );
				$buttonId = $baseId . '-q-' . ( $i + 1 );
				$panelId  = $baseId . '-a-' . ( $i + 1 );
				?>
				<div class="faq__item<?php echo $isOpen ? ' is-open' : ''; ?>" <?php echo $hasFaqSchema ? 'itemscope itemprop="mainEntity" itemtype="https://schema.org/Question"' : ''; ?>>
					<h3 class="faq__question">
						<button
							type="button"
							class="faq__trigger"
							id="<?php echo esc_attr( $buttonId ); ?>"
							aria-expanded="<?php echo $isOpen ? 'true' : 'false'; ?>"
							aria-controls="<?php echo esc_attr( $panelId ); ?>"
						>
							<span class="faq__question-text" <?php echo $hasFaqSchema ? 'itemprop="name"' : ''; ?>><?php echo esc_html( $item['question'] ); ?></span>
							<span class="faq__chevron" aria-hidden="true"></span>
						</button>
					</h3>
					<div
						class="faq__panel"
						id="<?php echo esc_attr( $panelId ); ?>"
						<?php echo $hasRegionRole ? 'role="region"' : ''; ?>
						aria-labelledby="<?php echo esc_attr( $buttonId ); ?>"
						<?php echo $isOpen ? '' : 'hidden="until-found"'; ?>
						<?php echo $hasFaqSchema ? 'itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer"' : ''; ?>
					>
						<div class="faq__answer" <?php echo $hasFaqSchema ? 'itemprop="text"' : ''; ?>><?php echo $item['answer']; // phpcs:ignore WordPress.Security.EscapeOutput -- Sanitised with wp_kses_post above. ?></div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>

	<?php if ( '' !== $sectionIndex ) : ?>
		<div class="fold-index" aria-hidden="true"><?php echo esc_html( $sectionIndex ); ?></div>
	<?php endif; ?>
</section>
