<?php

declare(strict_types=1);

namespace Deployer;

use RuntimeException;

require 'recipe/laravel.php';

$site = require __DIR__.'/metator.production.php';

set('application', $site['site_id']);
set('repository', 'https://github.com/'.$site['repository'].'.git');
set('branch', $site['branch']);
set('keep_releases', 5);
set('bin/php', '/usr/bin/php'.$site['php_version']);
set('http_user', 'www-data');
set('writable_dirs', ['bootstrap/cache']);

host('production')
    ->setHostname($site['ssh']['host'])
    ->setRemoteUser($site['deploy_user'])
    ->setDeployPath('/var/www/'.$site['site_id']);

add('shared_files', ['database/database.sqlite', 'config/cors.php']);
add('shared_dirs', ['database/db']);

task('deploy:check-shared-state', function (): void {
    if (! test('[ -s {{deploy_path}}/shared/.env ] && [ -s {{deploy_path}}/shared/config/cors.php ] && [ -s {{deploy_path}}/shared/database/database.sqlite ] && [ -d {{deploy_path}}/shared/database/db ] && [ -d {{deploy_path}}/shared/storage ]')) {
        throw new RuntimeException('Prepare the shared production environment, CORS configuration, SQLite databases, and storage before the first release.');
    }
});

task('deploy:build-assets', function (): void {
    within('{{release_path}}', function (): void {
        run('{{bin/php}} artisan tailwindcss:download --no-interaction');
        run('{{bin/php}} artisan tailwindcss:build --prod --no-interaction');
        run('{{bin/php}} artisan importmap:optimize --no-interaction');
    });
});

task('deploy:migrate-tenants', function (): void {
    within('{{release_path}}', function (): void {
        run('{{bin/php}} artisan app:migrate-tenant-databases --no-interaction');
        run('DB_DATABASE={{release_path}}/database/template.sqlite {{bin/php}} artisan migrate --database=sqlite --force --no-interaction');
    });
});

task('deploy:cache', function (): void {
    within('{{release_path}}', function (): void {
        run('mkdir -p bootstrap/cache/views');
        run('VIEW_COMPILED_PATH={{release_path}}/bootstrap/cache/views {{bin/php}} artisan optimize --except=views --no-interaction');
    });
});

task('deploy', [
    'deploy:prepare',
    'deploy:vendors',
    'deploy:build-assets',
    'artisan:storage:link',
    'artisan:migrate',
    'deploy:migrate-tenants',
    'deploy:cache',
    'deploy:publish',
]);

before('deploy:release', 'deploy:check-shared-state');
after('deploy:failed', 'deploy:unlock');
