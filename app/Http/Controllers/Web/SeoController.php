<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function __construct(private SeoService $seoService) {}

    public function sitemap(): Response
    {
        return response()
            ->view('web.sitemap', ['urls' => $this->seoService->sitemapUrls()])
            ->header('Content-Type', 'application/xml');
    }

    // Dibuat dinamis agar alamat sitemap mengikuti domain (APP_URL) tanpa diedit manual
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n")->header('Content-Type', 'text/plain');
    }
}
