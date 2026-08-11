<?php

// Paksa Laravel menggunakan folder /tmp untuk menyimpan cache serverless Vercel
$_ENV['APP_CONFIG_CACHE']   = '/tmp/config.php';
$_ENV['APP_EVENTS_CACHE']   = '/tmp/events.php';
$_ENV['APP_PACKAGES_CACHE'] = '/tmp/packages.php';
$_ENV['APP_SERVICES_CACHE'] = '/tmp/services.php';
$_ENV['APP_ROUTES_CACHE']   = '/tmp/routes.php';
$_ENV['VIEW_COMPILED_PATH'] = '/tmp/views';

// Buat folder temporary views jika belum ada
if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

// Forward request ke public/index.php
require __DIR__ . '/../public/index.php';