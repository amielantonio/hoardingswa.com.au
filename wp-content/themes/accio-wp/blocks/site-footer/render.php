<?php
/**
 * Site Footer. Used by parts/footer.html, whose template part is the <footer> element.
 *
 * Content: Site Options (acf-json/group_6a625cc628f09.json):
 *   Contact tab: office_contact (phone), site_email, office_address, office_map_url.
 *   Footer tab:  footer_title, footer_description, footer_wordmark, footer_copyright, footer_links.
 * Menu: Appearance > Menus, location "Footer navigation" (falls back to the main navigation).
 * The title, description, menu and contact details are the Vue island
 * src/frontend/components/SiteFooter.vue, with the same markup below as the
 * no-JS / editor fallback. Styles: src/styles/blocks/_site-footer.scss.
 *
 * The footer is marked up as a schema.org Organization (microdata): name, url,
 * telephone, email and address.
 *
 * @package Starter
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */

use Starter\Core\Button;
use Starter\Core\Icons;
use Starter\Core\Menu;

defined( 'ABSPATH' ) || exit;

$siteOption = static fn( string $name ): string => trim( (string) get_field( $name, 'option' ) );

$siteName = (string) get_bloginfo( 'name' );
$homeUrl  = home_url( '/' );

$sectionTitle    = $siteOption( 'footer_title' );
$sectionSubtitle = $siteOption( 'footer_description' );

$footerWordmark = $siteOption( 'footer_wordmark' );
$footerWordmark = '' !== $footerWordmark ? $footerWordmark : $siteName;

// "{year}" in the copyright text becomes the current year.
$footerCopyright = $siteOption( 'footer_copyright' );
$footerCopyright = '' !== $footerCopyright ? $footerCopyright : '© {year} ' . $siteName . '.';
$footerCopyright = str_replace( '{year}', wp_date( 'Y' ), $footerCopyright );

// Footer menu: top-level items only.
$menuItems = array();
foreach ( Menu::tree( 'footer' ) as $item ) {
	$menuItems[] = array(
		'id'      => $item['id'],
		'title'   => $item['title'],
		'url'     => $item['url'],
		'target'  => $item['target'],
		'current' => $item['current'],
	);
}

// Contact details. itemprop names the schema.org Organization property.
$contacts = array();

$phoneNumber = $siteOption( 'office_contact' );
if ( '' !== $phoneNumber ) {
	$contacts[] = array(
		'label'    => $phoneNumber,
		'href'     => 'tel:' . preg_replace( '/[^0-9+]/', '', $phoneNumber ),
		'itemprop' => 'telephone',
		'iconSvg'  => Icons::svg( 'phone' ),
		'external' => false,
	);
}

$siteEmail = sanitize_email( $siteOption( 'site_email' ) );
if ( '' !== $siteEmail ) {
	$contacts[] = array(
		'label'    => $siteEmail,
		'href'     => 'mailto:' . $siteEmail,
		'itemprop' => 'email',
		'iconSvg'  => Icons::svg( 'mail' ),
		'external' => false,
	);
}

$officeAddress = $siteOption( 'office_address' );
if ( '' !== $officeAddress ) {
	// Site Options map link, else a Google Maps search for the address.
	$mapUrl = esc_url_raw( $siteOption( 'office_map_url' ) );
	$mapUrl = '' !== $mapUrl ? $mapUrl : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $officeAddress );

	$contacts[] = array(
		'label'    => $officeAddress,
		'href'     => $mapUrl,
		'itemprop' => 'address',
		'iconSvg'  => Icons::svg( 'pin' ),
		'external' => true,
	);
}

// Links on the right of the copyright bar, e.g. Terms and Conditions.
$footerLinks = array();
foreach ( (array) get_field( 'footer_links', 'option' ) as $row ) {
	$footerLink = Button::link( $row['link'] ?? null );
	if ( $footerLink ) {
		$footerLinks[] = $footerLink;
	}
}

$islandProps = array(
	'sectionTitle'    => $sectionTitle,
	'sectionSubtitle' => $sectionSubtitle,
	'items'           => $menuItems,
	'contacts'        => $contacts,
);
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'site-footer' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?> itemscope itemtype="https://schema.org/Organization">
	<meta itemprop="name" content="<?php echo esc_attr( $siteName ); ?>">
	<link itemprop="url" href="<?php echo esc_url( $homeUrl ); ?>">

	<div class="site-footer__main">
		<div class="site-footer__content" data-vue="SiteFooter" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
			<?php if ( '' !== $sectionTitle ) : ?>
				<h2 class="site-footer__title"><?php echo esc_html( $sectionTitle ); ?></h2>
			<?php endif; ?>

			<?php if ( '' !== $sectionSubtitle ) : ?>
				<p class="site-footer__description"><?php echo esc_html( $sectionSubtitle ); ?></p>
			<?php endif; ?>

			<?php if ( $menuItems ) : ?>
				<nav class="site-footer__nav" aria-label="<?php esc_attr_e( 'Footer', 'starter' ); ?>">
					<ul class="site-footer__menu">
						<?php foreach ( $menuItems as $item ) : ?>
							<li class="site-footer__menu-item">
								<a
									class="site-footer__menu-link"
									href="<?php echo esc_url( $item['url'] ); ?>"
									<?php echo $item['current'] ? 'aria-current="page"' : ''; ?>
									<?php echo $item['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
								><?php echo esc_html( $item['title'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<?php if ( $contacts ) : ?>
				<address class="site-footer__contact">
					<ul class="site-footer__contact-list">
						<?php foreach ( $contacts as $contact ) : ?>
							<li class="site-footer__contact-item">
								<?php if ( '' !== $contact['href'] ) : ?>
									<a
										class="site-footer__contact-link"
										href="<?php echo esc_url( $contact['href'], array( 'tel', 'mailto', 'http', 'https' ) ); ?>"
										<?php echo $contact['external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
									>
										<span class="site-footer__contact-icon"><?php echo $contact['iconSvg']; // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant SVG from inc/Core/Icons.php. ?></span>
										<span class="site-footer__contact-text" itemprop="<?php echo esc_attr( $contact['itemprop'] ); ?>"><?php echo esc_html( $contact['label'] ); ?></span>
									</a>
								<?php else : ?>
									<span class="site-footer__contact-link">
										<span class="site-footer__contact-icon"><?php echo $contact['iconSvg']; // phpcs:ignore WordPress.Security.EscapeOutput -- Theme constant SVG from inc/Core/Icons.php. ?></span>
										<span class="site-footer__contact-text" itemprop="<?php echo esc_attr( $contact['itemprop'] ); ?>"><?php echo esc_html( $contact['label'] ); ?></span>
									</span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</address>
			<?php endif; ?>
		</div>

		<p class="site-footer__wordmark" aria-hidden="true"><?php echo esc_html( $footerWordmark ); ?></p>
	</div>

	<div class="site-footer__bar">
		<p class="site-footer__copyright"><small><?php echo esc_html( $footerCopyright ); ?></small></p>

		<?php if ( $footerLinks ) : ?>
			<nav class="site-footer__legal" aria-label="<?php esc_attr_e( 'Legal', 'starter' ); ?>">
				<ul class="site-footer__legal-list">
					<?php foreach ( $footerLinks as $footerLink ) : ?>
						<li>
							<a
								class="site-footer__legal-link"
								href="<?php echo esc_url( $footerLink['url'] ); ?>"
								<?php echo $footerLink['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
							><?php echo esc_html( $footerLink['title'] ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
	</div>
</div>
