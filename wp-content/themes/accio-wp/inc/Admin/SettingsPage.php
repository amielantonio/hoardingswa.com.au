<?php
declare(strict_types=1);

namespace Starter\Admin;

use Starter\Core\Module;
use Starter\Core\View;
use Starter\Core\Vite;

/** Example admin screen rendered by PHP and enhanced by a Vue island. */
final class SettingsPage implements Module {

	private const SLUG = 'starter-settings';

	public function register(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'assets' ) );
	}

	public function menu(): void {
		add_theme_page(
			__( 'Theme Settings', 'starter' ),
			__( 'Theme Settings', 'starter' ),
			'manage_options',
			self::SLUG,
			array( $this, 'render' )
		);
	}

	public function assets( string $hook ): void {
		if ( 'appearance_page_' . self::SLUG !== $hook ) {
			return;
		}
		Vite::enqueue( 'src/admin/main.ts', 'starter-admin' );
	}

	public function render(): void {
		View::render(
			'admin/settings',
			array(
				'props' => array(
					'version'     => STARTER_VERSION,
					'environment' => wp_get_environment_type(),
				),
			)
		);
	}
}
