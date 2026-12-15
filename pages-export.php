<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$siteUrl = 'https://fauzitrih.github.io/B2FIT';
$outputPath = __DIR__.'/public/pages-output';

config(['app.url' => $siteUrl, 'app.asset_url' => $siteUrl]);
URL::forceRootUrl($siteUrl);
URL::forceScheme('https');
View::share('errors', new ViewErrorBag);

$pages = [
    'index.html' => view('home')->render(),
    'katalog/index.html' => view('catalog', [
        'exercises' => collect(config('backtofit.exercises')),
        'area' => null,
        'phase' => null,
    ])->render(),
    'konsultasi/index.html' => view('consultations.create')->render(),
    'riwayat/index.html' => view('layouts.app', ['title' => 'Riwayat sesi'])->render(),
    'hasil/index.html' => view('layouts.app', ['title' => 'Hasil konsultasi'])->render(),
];

foreach ($pages as $filename => $html) {
    $destination = $outputPath.'/'.$filename;

    if (! is_dir(dirname($destination))) {
        mkdir(dirname($destination), 0755, true);
    }

    $html = str_replace('<html lang="id">', '<html lang="id" data-static-site data-site-root="/B2FIT/">', $html);
    file_put_contents($destination, $html);
}

file_put_contents($outputPath.'/pages-data.json', json_encode(config('backtofit'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
file_put_contents($outputPath.'/.nojekyll', '');
copy(__DIR__.'/public/favicon.ico', $outputPath.'/favicon.ico');

$buildSource = __DIR__.'/public/build';
$buildDestination = $outputPath.'/build';

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($buildSource, FilesystemIterator::SKIP_DOTS));

foreach ($files as $file) {
    $relativePath = substr($file->getPathname(), strlen($buildSource) + 1);
    $destination = $buildDestination.'/'.$relativePath;

    if (! is_dir(dirname($destination))) {
        mkdir(dirname($destination), 0755, true);
    }

    copy($file->getPathname(), $destination);
}

echo "GitHub Pages export ready: {$outputPath}\n";
