<?php
declare(strict_types=1);

namespace Starter\Admin;

use Starter\Core\Module;
use Starter\Core\Vite;

/** Loads Tailwind (and later, editor-only TS) into the block / site editor canvas. */
final class EditorAssets implements Module {

	public function register(): void {
		add_action( 'enqueue_block_assets', array( $this, 'enqueue' ) );
	}

	public function enqueue(): void {
		if ( ! is_admin() ) {
			return;
		}
		// CSS only in production; the dev server delivers CSS through the JS module.
		Vite::enqueue( 'src/editor/editor.ts', 'starter-editor', false );
	}
}
