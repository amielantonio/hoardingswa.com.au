<?php
declare(strict_types=1);

namespace Starter\Frontend;

use Starter\Core\Module;
use Starter\Core\Vite;

final class Assets implements Module {

	public function register(): void {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue' ) );
	}

	public function enqueue(): void {
		Vite::enqueue( 'src/frontend/main.ts', 'starter-frontend' );

		// Typed on the TS side in src/shared/globals.d.ts
		wp_add_inline_script(
			'starter-frontend',
			'window.starterTheme = ' . wp_json_encode(
				array(
					'restUrl' => esc_url_raw( rest_url() ),
					'homeUrl' => home_url( '/' ),
				)
			) . ';',
			'before'
		);
	}
}
