<?php
declare(strict_types=1);

namespace Starter\Core;

final class Setup implements Module {

	public function register(): void {
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
	}

	public function setup(): void {
		load_theme_textdomain( 'starter', get_template_directory() . '/languages' );

		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'editor-styles' );
		add_theme_support(
			'custom-logo',
			array(
				'flex-width'  => true,
				'flex-height' => true,
			)
		);

		// Used by the site header and footer (blocks/site-header, blocks/site-footer).
		// Edit under Appearance > Menus. An empty footer menu falls back to the main navigation.
		register_nav_menus(
			array(
				'primary' => __( 'Primary navigation', 'starter' ),
				'footer'  => __( 'Footer navigation', 'starter' ),
			)
		);

		add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	}
}
