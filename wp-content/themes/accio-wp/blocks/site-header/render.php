<?php
/**
 * Site Header (logo + main navigation). Used by parts/header.html.
 *
 * Menu: Appearance > Menus, location "Primary navigation" (falls back to the first menu).
 * Logo: Site Logo / Site Identity. With no logo the site title is shown as text.
 * Behaviour (scroll state, mobile menu, submenus) is the Vue island
 * src/frontend/components/SiteHeader.vue; the markup below is the same as its
 * output. Submenus open on click of the + button (needs JS).
 *
 * @var array  $block      Block settings and attributes.
 * @var string $content    Inner content (unused).
 * @var bool   $is_preview True in the editor.
 * @var int    $post_id    Current post.
 */


use Starter\Core\Menu;

defined( 'ABSPATH' ) || exit;

$siteName = (string) get_bloginfo( 'name' );
$homeUrl  = home_url( '/' );
$isHome   = is_front_page();

// Pages and the homepage open with a dark hero, so the header starts transparent.
// Everywhere else it stays white and a spacer keeps content clear of it.
$isSolid = ! ( is_front_page() || is_page() );

$logoId = (int) get_theme_mod( 'custom_logo' );
$logoId = $logoId ? $logoId : (int) get_option( 'site_logo' );
$logo   = null;
if ( $logoId ) {
	$image = wp_get_attachment_image_src( $logoId, 'full' );
	if ( $image ) {
		$logo = array(
			'src'    => esc_url_raw( $image[0] ),
			'width'  => (int) $image[1],
			'height' => (int) $image[2],
		);
	}
}

$items = Menu::tree( 'primary' );

$islandProps = array(
	'siteName' => $siteName,
	'homeUrl'  => esc_url_raw( $homeUrl ),
	'isHome'   => $isHome,
	'isSolid'  => $isSolid,
	'logo'     => $logo,
	'items'    => $items,
);
?>
<div <?php echo get_block_wrapper_attributes(); // phpcs:ignore WordPress.Security.EscapeOutput ?> data-vue="SiteHeader" data-props="<?php echo esc_attr( wp_json_encode( $islandProps ) ); ?>">
	<div class="site-header<?php echo $isSolid ? ' is-solid' : ''; ?>">
		<div class="site-header__inner">
			<a class="site-header__brand" href="<?php echo esc_url( $homeUrl ); ?>" rel="home"<?php echo $isHome ? ' aria-current="page"' : ''; ?>>
				<?php if ( $logo ) : ?>
					<img class="site-header__logo" src="<?php echo esc_url( $logo['src'] ); ?>" width="<?php echo esc_attr( (string) $logo['width'] ); ?>" height="<?php echo esc_attr( (string) $logo['height'] ); ?>" alt="<?php echo esc_attr( $siteName ); ?>">
				<?php else : ?>
					<span class="site-header__name"><?php echo esc_html( $siteName ); ?></span>
				<?php endif; ?>
			</a>

			<?php if ( $items ) : ?>
				<button class="site-header__toggle" type="button" aria-controls="site-nav" aria-expanded="false">
					<span class="sr-only"><?php esc_html_e( 'Open menu', 'starter' ); ?></span>
					<span class="site-header__toggle-bars" aria-hidden="true"></span>
				</button>

				<nav id="site-nav" class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'starter' ); ?>">
					<ul class="site-nav__list">
						<?php foreach ( $items as $item ) : ?>
							<?php $hasChildren = (bool) $item['children']; ?>
							<li class="site-nav__item<?php echo $hasChildren ? ' has-children' : ''; ?>">
								<?php if ( $hasChildren ) : ?>
									<?php // Parent items only open their submenu; they are not links. ?>
									<button class="site-nav__link site-nav__sub-toggle" type="button" aria-expanded="false" aria-controls="site-nav-sub-<?php echo esc_attr( (string) $item['id'] ); ?>">
										<?php echo esc_html( $item['title'] ); ?>
										<span class="site-nav__plus" aria-hidden="true">+</span>
									</button>
									<ul id="site-nav-sub-<?php echo esc_attr( (string) $item['id'] ); ?>" class="site-nav__submenu">
										<?php foreach ( $item['children'] as $child ) : ?>
											<li class="site-nav__subitem">
												<a
													class="site-nav__sublink"
													href="<?php echo esc_url( $child['url'] ); ?>"
													<?php echo $child['current'] ? 'aria-current="page"' : ''; ?>
													<?php echo $child['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
												><?php echo esc_html( $child['title'] ); ?></a>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php else : ?>
									<a
										class="site-nav__link"
										href="<?php echo esc_url( $item['url'] ); ?>"
										<?php echo $item['current'] ? 'aria-current="page"' : ''; ?>
										<?php echo $item['target'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
									><?php echo esc_html( $item['title'] ); ?></a>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( $isSolid ) : ?>
		<div class="site-header-spacer" aria-hidden="true"></div>
	<?php endif; ?>
</div>
