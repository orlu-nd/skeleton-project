<?php declare(strict_types=1);

/*
 * Copyright (c) Digital Claim Solutions B.V.- All rights reserved
 * Unauthorized copying of this file, via any medium is strictly prohibited
 * Proprietary and confidential
 */

use App\Kernel;

require_once __DIR__.'/../vendor/autoload_runtime.php';

return static function (array $context) {
    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};
