<?php
declare(strict_types=1);

namespace Starter;

/**
 * Wires up modules. Admin and front-end code never load in the same request.
 */
final class Theme {

	public static function boot(): void {
		$modules = array(
			Core\Setup::class,
			Core\Blocks::class,
			Core\Acf::class,
			Core\Products::class,
		);

		$modules = array_merge(
			$modules,
			is_admin()
				? array( Admin\Notices::class, Admin\SettingsPage::class, Admin\EditorAssets::class )
				: array( Frontend\Assets::class, Frontend\Head::class )
		);

		foreach ( $modules as $module ) {
			( new $module() )->register();
		}
	}
}
