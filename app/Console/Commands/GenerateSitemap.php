<?php

namespace App\Console\Commands;

use App\Services\ComicScraperService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate public/sitemap.xml using spatie/laravel-sitemap';

    public function handle(ComicScraperService $scraper): int
    {
        $baseUrl = rtrim((string) config('app.url', 'https://hcomix.cc'), '/');
        if (str_starts_with($baseUrl, 'http://') && !str_contains($baseUrl, '127.0.0.1') && !str_contains($baseUrl, 'localhost')) {
            $baseUrl = 'https://' . substr($baseUrl, 7);
        }

        $sitemap = Sitemap::create()
            ->add(Url::create($baseUrl . '/')->setLastModificationDate(now())->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)->setPriority(1.0));

        $seen = [$baseUrl . '/' => true];

        try {
            $sources = config('comic.sources', [$scraper->getDefaultSourceUrl()]);
            $catalogCacheKey = 'comic_multi_p1_s' . md5('_all_' . implode(',', $sources));
            $result = Cache::get($catalogCacheKey);

            if (!is_array($result['comics'] ?? null) || empty($result['comics'])) {
                $result = $scraper->scrapeMultipleCatalogs($sources, 1, null, null);
            }

            foreach ((array) ($result['comics'] ?? []) as $comic) {
                $slug = trim((string) ($comic['slug'] ?? $scraper->getComicSlug($comic['title'] ?? '', $comic['url'] ?? '')), '/');
                if ($slug === '') {
                    continue;
                }

                $loc = $baseUrl . '/comic/' . rawurlencode($slug);
                if (isset($seen[$loc])) {
                    continue;
                }

                $seen[$loc] = true;
                $sitemap->add(
                    Url::create($loc)
                        ->setLastModificationDate(now())
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY)
                        ->setPriority(0.8)
                );
            }
        } catch (\Throwable $e) {
            $this->warn('Scrape warning: ' . $e->getMessage());
        }

        $sitemap->writeToFile(public_path('sitemap-comics.xml'));
        $this->info('Generated public/sitemap-comics.xml with ' . count($seen) . ' URLs.');

        return self::SUCCESS;
    }
}
