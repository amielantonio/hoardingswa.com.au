<?php
/**
 * Contact block: eyebrow, title, description, contact details and closing text on
 * the left; a dark panel with a number, a title and the enquiry form on the right.
 *
 * Fields: acf-json/group_starter_contact_block.json (+ Section: Borders).
 * Phone, email and address come from Site Options > Contact
 * (office_contact, site_email, office_address, office_map_url). Without a map
 * link, the address opens a Google Maps search for it.
 * The form is any shortcode (Ninja Forms: [ninja_form id=1]); in the editor it is
 * only named, not rendered.
 *
 * The left column is the Vue island src/frontend/components/ContactDetails.vue,
 * with the same markup below as the no-JS / editor fallback. The form panel stays
 * in PHP because its HTML comes from the shortcode.
 * Styles: src/styles/blocks/_contact.scss.
 *
 * @package Starter
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Icons;
use Starter\Core\Section;

defined( 'ABSPATH' ) || exit;

$siteOption = static fn( string $name ): string => trim( (string) get_field( $name, 'option' ) );

$sectionEyebrow     = trim( (string) get_field( 'eyebrow' ) );
$sectionTitle       = trim( (string) get_field( 'heading' ) );
$sectionDescription = trim( (string) get_field( 'description' ) );
$sectionClosing     = trim( (string) get_field( 'closing' ) );
$addressLabel       = trim( (string) get_field( 'address_label' ) );
$formIndex          = trim( (string) get_field( 'form_index' ) );
$formTitle          = trim( (string) get_field( 'form_title' ) );
$formShortcode      = trim( (string) get_field( 'form_shortcode' ) );

// Contact details. Phone is highlighted; the address links to the map when set.
$contacts = array();

$phoneNumber = $siteOption( 'office_contact' );
if ( '' !== $phoneNumber ) {
	$contacts[] = array(
		'label'     => __( 'Phone', 'starter' ),
		'value'     => $phoneNumber,
		'href'      => 'tel:' . preg_replace( '/[^0-9+]/', '', $phoneNumber ),
		'iconSvg'   => Icons::svg( 'phone' ),
		'highlight' => true,
		'external'  => false,
	);
}

$siteEmail = sanitize_email( $siteOption( 'site_email' ) );
if ( '' !== $siteEmail ) {
	$contacts[] = array(
		'label'     => __( 'Email', 'starter' ),
		'value'     => $siteEmail,
		'href'      => 'mailto:' . $siteEmail,
		'iconSvg'   => Icons::svg( 'mail' ),
		'highlight' => false,
		'external'  => false,
	);
}

$officeAddress = $siteOption( 'office_address' );
if ( '' !== $officeAddress ) {
	// Site Options map link, else a Google Maps search for the address.
	$mapUrl = esc_url_raw( $siteOption( 'office_map_url' ) );
	$mapUrl = '' !== $mapUrl ? $mapUrl : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $officeAddress );

	$contacts[] = array(
		'label'     => '' !== $addressLabel ? $addressLabel : __( 'Address', 'starter' ),
		'value'     => $officeAddress,
		'href'      => $mapUrl,
		'iconSvg'   => Icons::svg( 'pin' ),
		'highlight' => false,
		'external'  => true,
	);
}

// Title is required; show a hint in the editor until it is set.
if ( '' === $sectionTitle ) {
	if ( $is_preview ) {
		echo '<p class="contact-placeholder">' . esc_html__( 'Contact: add a title in the block sidebar.', 'starter' ) . '</p>';
	}
	return;
}

$islandProps = array(
	'sectionEyebrow'     => $sectionEyebrow,
	'sectionTitle'       => $sectionTitle,
	'sectionDescription' => $sectionDescription,
	'sectionClosing'     => $sectionClosing,
	'contacts'           => $contacts,
);

$wrapper = array( 'class' => Section::classes( array( 'contact' ) ) );
?>
<section <?php echo get_block_wrapper_attributes( $wrapper ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="contact__container">
		<div class="contact__intro" data-vue="ContactDetails" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
			<?php if ( '' !== $sectionEyebrow ) : ?>
				<p class="contact__eyebrow"><?php echo esc_html( $sectionEyebrow ); ?></p>
			<?php endif; ?>

			<h2 class="contact__title"><?php echo esc_html( $sectionTitle ); ?></h2>

			<?php if ( '' !== $sectionDescription ) : ?>
				<p class="contact__description"><?php echo esc_html( $sectionDescription ); ?></p>
			<?php endif; ?>

			<?php if ( $contacts ) : ?>
				<ul class="contact__list">
					<?php foreach ( $contacts as $contact ) : ?>
						<li class="contact__item">
							<span class="contact__icon" aria-hidden="true"><?php echo $contact['iconSvg']; // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant SVG from inc/Core/Icons.php. ?></span>
							<span class="contact__label"><?php echo esc_html( $contact['label'] ); ?></span>
							<?php if ( '' !== $contact['href'] ) : ?>
								<a
									class="<?php echo esc_attr( $contact['highlight'] ? 'contact__value contact__value--highlight' : 'contact__value' ); ?>"
									href="<?php echo esc_url( $contact['href'], array( 'tel', 'mailto', 'http', 'https' ) ); ?>"
									<?php if ( $contact['external'] ) : ?>
										target="_blank" rel="noopener noreferrer"
									<?php endif; ?>
								><?php echo esc_html( $contact['value'] ); ?></a>
							<?php else : ?>
								<span class="contact__value"><?php echo esc_html( $contact['value'] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php if ( '' !== $sectionClosing ) : ?>
				<p class="contact__closing"><?php echo esc_html( $sectionClosing ); ?></p>
			<?php endif; ?>
		</div>

		<div class="contact__panel">
			<?php if ( '' !== $formIndex ) : ?>
				<p class="contact__index"><?php echo esc_html( $formIndex ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $formTitle ) : ?>
				<h3 class="contact__form-title"><?php echo esc_html( $formTitle ); ?></h3>
			<?php endif; ?>

			<div class="contact__form">
				<?php if ( '' === $formShortcode ) : ?>
					<?php if ( $is_preview ) : ?>
						<p class="contact__form-placeholder"><?php esc_html_e( 'Add the form shortcode in the block sidebar (Form tab).', 'starter' ); ?></p>
					<?php endif; ?>
				<?php elseif ( $is_preview ) : ?>
					<p class="contact__form-placeholder">
						<?php
						/* translators: %s: the form shortcode. */
						echo esc_html( sprintf( __( 'Form: %s (shown on the live page).', 'starter' ), $formShortcode ) );
						?>
					</p>
				<?php else : ?>
					<?php echo do_shortcode( $formShortcode ); // phpcs:ignore WordPress.Security.EscapeOutput -- Shortcode output is escaped by its plugin. ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
