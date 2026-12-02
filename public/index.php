<?php

declare(strict_types=1);

// FrankenPHP serves the public directory. Forward application routes
// to the existing PHP front controller and router.
require dirname(__DIR__) . '/api/index.php';
