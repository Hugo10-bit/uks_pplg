<?php

if (getenv('DB_CONNECTION') === 'sqlite') {
    $dbPath = getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
    $needsBootstrap = ! file_exists($dbPath) || filesize($dbPath) === 0;

    if ($needsBootstrap) {
        touch($dbPath);
        require __DIR__.'/../vendor/autoload.php';
        $app = require __DIR__.'/../bootstrap/app.php';
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->call('migrate', ['--force' => true, '--seed' => true]);
    }
}

require __DIR__.'/../public/index.php';
