<?php
/**
 * Admin view: Appearance > Theme Settings
 *
 * @var array<string, mixed> $props Passed to the Vue island.
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="wrap">
	<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
	<div data-vue="SettingsPanel" data-props="<?php echo esc_attr( wp_json_encode( $props ) ); ?>"></div>
</div>
