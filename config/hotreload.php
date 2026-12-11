<?php

declare(strict_types=1);

return [
    'enabled' => env('HOTRELOAD_ENABLED', env('APP_ENV') === 'local'),
];
