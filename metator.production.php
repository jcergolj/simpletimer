<?php

declare(strict_types=1);

return [
    'site_id' => 'simpletimer-saas',
    'ssh' => [
        'host' => '188.245.170.110',
        'user' => 'jcergolj',
    ],
    'deploy_user' => 'deployer',
    'domain' => 'simpletimerapp.com',
    'repository' => 'jcergolj/simpletimer',
    'branch' => 'master',
    'php_version' => '8.5',
    'database' => 'sqlite',
    'cloudflare' => false,
    'redis' => 'none',
    'worker' => 'none',
    'scheduler' => false,
    'node' => false,
    'steps' => [],
];
