<?php

declare(strict_types=1);

use App\Services\RecommendationEngine;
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
View::share('staticPreview', true);

$pages = [
    'index.html' => view('home')->render(),
    'katalog/index.html' => view('catalog', [
        'exercises' => collect(config('backtofit.exercises')),
        'filters' => [],
        'ratingSummaries' => collect(),
        'userRatings' => collect(),
    ])->render(),
    'konsultasi/index.html' => view('consultations.static-preview', ['heading' => 'Screening cedera'])->render(),
    'riwayat/index.html' => view('consultations.static-preview', ['heading' => 'Riwayat konsultasi'])->render(),
    'hasil/index.html' => view('consultations.static-preview', ['heading' => 'Hasil screening'])->render(),
    'metode/index.html' => view('consultations.method', ['example' => app(RecommendationEngine::class)->demonstrate()])->render(),
];

foreach ($pages as $filename => $html) {
    $destination = $outputPath.'/'.$filename;

    if (! is_dir(dirname($destination))) {
        mkdir(dirname($destination), 0755, true);
    }

    $html = str_replace('<html lang="id">', '<html lang="id" data-static-site data-site-root="/B2FIT/">', $html);
    file_put_contents($destination, $html);
}

file_put_contents($outputPath.'/.nojekyll', '');
copy(__DIR__.'/public/favicon.ico', $outputPath.'/favicon.ico');
copy(__DIR__.'/public/ankle-motion-openstax.png', $outputPath.'/ankle-motion-openstax.png');

$thumbnailDirectory = $outputPath.'/exercise-thumbnails';
if (! is_dir($thumbnailDirectory)) {
    mkdir($thumbnailDirectory, 0755, true);
}

foreach (glob(__DIR__.'/public/exercise-thumbnails/*.webp') as $thumbnail) {
    copy($thumbnail, $thumbnailDirectory.'/'.basename($thumbnail));
}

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
