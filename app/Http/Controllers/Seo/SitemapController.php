<?php

namespace App\Http\Controllers\Seo;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(SeoService $seo): Response
    {
        $entries = $seo->sitemapEntries();

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($entries as $entry) {
            $loc = htmlspecialchars($entry['loc'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            if (! empty($entry['lastmod'])) {
                $lastmod = htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_COMPAT, 'UTF-8');
                $xml[] = "    <lastmod>{$lastmod}</lastmod>";
            }
            $xml[] = "    <changefreq>{$entry['changefreq']}</changefreq>";
            $xml[] = "    <priority>{$entry['priority']}</priority>";
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml)."\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
