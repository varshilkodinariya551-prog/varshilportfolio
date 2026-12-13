<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Export the portfolio as a static site (for GitHub Pages).
// Usage: php artisan site:export --url=https://varshilkodinariya.in --out=dist
Artisan::command('site:export {--url=https://varshilkodinariya.in} {--out=dist}', function () {
    $url = rtrim($this->option('url'), '/');
    $out = base_path($this->option('out'));

    config(['app.url' => $url]);
    \Illuminate\Support\Facades\URL::forceRootUrl($url);
    \Illuminate\Support\Facades\URL::forceScheme(parse_url($url, PHP_URL_SCHEME) ?: 'https');

    $fs = new \Illuminate\Filesystem\Filesystem;
    $fs->deleteDirectory($out);
    $fs->ensureDirectoryExists($out);

    $html = view('home', ['p' => config('portfolio'), 'static' => true, 'errors' => new \Illuminate\Support\ViewErrorBag])->render();
    $fs->put("$out/index.html", $html);

    foreach (['css', 'js', 'images'] as $dir) {
        $fs->copyDirectory(public_path($dir), "$out/$dir");
    }
    foreach (['favicon.ico', 'robots.txt'] as $file) {
        if ($fs->exists(public_path($file))) {
            $fs->copy(public_path($file), "$out/$file");
        }
    }

    $fs->put("$out/CNAME", parse_url($url, PHP_URL_HOST)."\n");
    $fs->put("$out/.nojekyll", '');

    $this->info("Static site written to $out");
})->purpose('Export the portfolio as static HTML for GitHub Pages');
