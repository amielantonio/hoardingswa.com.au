<?php
declare(strict_types=1);

namespace Starter\Admin;

use Starter\Core\Module;
use Starter\Core\Vite;

final class Notices implements Module {

	public function register(): void {
		add_action( 'admin_notices', array( $this, 'render' ) );
	}

	public function render(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		// ACF and Secure Custom Fields both expose the ACF class.
		if ( ! class_exists( 'ACF' ) ) {
			$this->notice( 'warning', __( 'Starter Theme blocks need Advanced Custom Fields or Secure Custom Fields. Run <code>npm run plugins:install</code> and activate it.', 'starter' ) );
		}

		if ( ! Vite::is_ready() ) {
			$this->notice( 'error', __( 'Theme assets are not built. Run <code>npm install && npm run build</code> in the theme folder.', 'starter' ) );
		}
	}

	private function notice( string $type, string $message ): void {
		printf(
			'<div class="notice notice-%1$s"><p>%2$s</p></div>',
			esc_attr( $type ),
			wp_kses( $message, array( 'code' => array() ) )
		);
	}
}
