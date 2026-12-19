<?php
/**
 * Product FAQ: the FAQ block, with the questions taken from the product.
 *
 * Placed in templates/single-product.html. Uses the FAQ block's fields
 * (acf-json/group_starter_faq_block.json: background, eyebrow, title, description,
 * behaviour), set once in the template. Questions come from the product's FAQs tab
 * (acf-json/group_starter_product_details.json, repeater `faqs`); a product without
 * any shows the block's own questions as general FAQs. Hidden when there are none.
 *
 * Markup, island (FaqAccordion.vue) and styles (_faq.scss) are the FAQ block's:
 * this file only picks the questions, then renders blocks/faq/render.php.
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Products;

defined( 'ABSPATH' ) || exit;

$productId = Products::current_id( (int) $post_id, (bool) $is_preview );

$faqRows = array();
foreach ( $productId ? (array) get_field( 'faqs', $productId ) : array() as $row ) {
	if ( '' !== trim( (string) ( $row['question'] ?? '' ) ) ) {
		$faqRows[] = $row;
	}
}

// No product questions: the general questions set on this block.
if ( ! $faqRows ) {
	$faqRows = (array) get_field( 'items' );
}

if ( ! array_filter( $faqRows ) ) {
	if ( $is_preview ) {
		echo '<p class="faq-placeholder">' . esc_html__( 'Product FAQ: add questions in the product\'s FAQs tab, or general questions in this block\'s sidebar.', 'starter' ) . '</p>';
	}
	return;
}

require dirname( __DIR__ ) . '/faq/render.php';
