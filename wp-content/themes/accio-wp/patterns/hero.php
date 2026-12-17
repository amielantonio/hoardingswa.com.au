<?php
/**
 * Title: Hero
 * Slug: starter/hero
 * Categories: starter
 * Keywords: hero, banner, intro
 */
?>
<!-- wp:group {"align":"full","className":"bg-primary text-surface py-24","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bg-primary text-surface py-24">
	<!-- wp:heading {"level":1,"textAlign":"center","fontSize":"2xl"} -->
	<h1 class="wp-block-heading has-text-align-center has-2-xl-font-size"><?php esc_html_e( 'A headline that earns the click', 'starter' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center"><?php esc_html_e( 'Supporting copy goes here.', 'starter' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
