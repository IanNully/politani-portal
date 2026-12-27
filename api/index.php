<?php

// Entry point Vercel Serverless Function (runtime vercel-php).
// Filesystem Vercel bersifat read-only kecuali /tmp, sehingga folder kompilasi
// view Blade dipastikan ada sebelum Laravel melakukan bootstrap.
$compiledViewPath = getenv('VIEW_COMPILED_PATH');
if (is_string($compiledViewPath) && $compiledViewPath !== '' && ! is_dir($compiledViewPath)) {
    mkdir($compiledViewPath, 0755, true);
}

// Teruskan permintaan HTTP ke front controller standar Laravel.
require __DIR__.'/../public/index.php';
