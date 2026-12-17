<?php
declare(strict_types=1);

namespace Starter\Frontend;

use Starter\Core\Module;

/** Front-end <head> clean-up. */
final class Head implements Module {

	public function register(): void {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_generator' );
	}
}
