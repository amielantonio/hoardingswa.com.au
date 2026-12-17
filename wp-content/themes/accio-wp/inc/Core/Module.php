<?php
declare(strict_types=1);

namespace Starter\Core;

interface Module {
	public function register(): void;
}
