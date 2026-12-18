<?php
declare(strict_types=1);

namespace Starter\Core;

/**
 * Built-in line icons (24x24, currentColor) for blocks such as Certificates
 * and the site footer.
 * The markup is a theme constant, so it is safe to print and to pass to Vue's v-html.
 * Add an icon here and to the matching select field in acf-json to offer it.
 */
final class Icons {

	private const SVG_OPEN = '<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';

	private const PATHS = array(
		'award'        => '<circle cx="12" cy="9" r="6"/><path d="M8.6 13.9 7.5 21.5 12 19l4.5 2.5-1.1-7.6"/><path d="m9.6 9 1.6 1.6 3.2-3.2"/>',
		'users'        => '<circle cx="12" cy="7.5" r="3"/><circle cx="5" cy="10" r="2.2"/><circle cx="19" cy="10" r="2.2"/><path d="M6.5 20v-1a5.5 5.5 0 0 1 11 0v1"/><path d="M2 20v-.5a3.3 3.3 0 0 1 4.2-3.2"/><path d="M22 20v-.5a3.3 3.3 0 0 0-4.2-3.2"/>',
		'shield'       => '<circle cx="12" cy="12" r="9.5"/><path d="M12 6.5 7.8 8v3.4c0 2.7 1.8 4.8 4.2 5.8 2.4-1 4.2-3.1 4.2-5.8V8Z" fill="currentColor"/>',
		'wind'         => '<path d="M3 8h11.5a2.5 2.5 0 1 0-2.5-2.5"/><path d="M3 12.5h15.5a2.5 2.5 0 1 1-2.5 2.5"/><path d="M3 17h7"/><path d="m13.5 19 2 2 4-4"/>',
		'check'        => '<circle cx="12" cy="12" r="9.5"/><path d="m8 12.2 2.7 2.7L16 9.6"/>',
		'star'         => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3l-5.6 2.9 1.1-6.2L3 9.6l6.2-.9Z"/>',
		// Contact icons (site footer).
		'phone'        => '<path d="M5 3.5h3.2l1.6 4-2.1 1.3a11 11 0 0 0 5.5 5.5l1.3-2.1 4 1.6V17a2.5 2.5 0 0 1-2.5 2.5A14 14 0 0 1 2.5 6 2.5 2.5 0 0 1 5 3.5Z"/>',
		'mail'         => '<rect x="3" y="5" width="18" height="14" rx="1.5"/><path d="m3.5 6 8.5 7 8.5-7"/>',
		'pin'          => '<path d="M12 21.5s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9.5" r="2.5"/>',
		// UI icons (breadcrumbs, dropdowns).
		'home'         => '<path d="M3.5 10.5 12 3.5l8.5 7"/><path d="M5.5 9v11h13V9"/><path d="M10 20v-5.5h4V20"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'info'         => '<circle cx="12" cy="12" r="9.5"/><path d="M12 11v5.5"/><path d="M12 7.5h.01"/>',
	);

	/**
	 * Returns an icon's SVG markup, or '' for an unknown name.
	 *
	 * @param string $name Icon name, e.g. 'award'.
	 */
	public static function svg( string $name ): string {
		return isset( self::PATHS[ $name ] ) ? self::SVG_OPEN . self::PATHS[ $name ] . '</svg>' : '';
	}
}
