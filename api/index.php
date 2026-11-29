<?php

// Paksa HTTPS di lingkungan serverless Vercel
$_SERVER['HTTPS'] = 'on';

// Pastikan direktori storage di /tmp dibuat saat serverless lambda menyala
$storageDirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/storage/app/public',
    '/tmp/storage/fonts',
];

foreach ($storageDirs as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

// Forward request ke public/index.php
require __DIR__ . '/../public/index.php';
