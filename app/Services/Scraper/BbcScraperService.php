<?php

namespace App\Services\Scraper;

use Illuminate\Support\Facades\Log;
use RoachPHP\Http\Response;
use RoachPHP\Spider\BasicSpider;

class BbcScraperService extends BasicSpider
{
    /**
     * @var string[]
     */
    public array $startUrls = [
        'https://www.bbc.com/news'
    ];


    public function parse(Response $response): \Generator
    {
        try {
            // Try primary selectors first
            $titles = $response->filter('h2[data-testid="card-headline"]')->each(function ($node) {
                return $node->text();
            });
            $subtitles = $response->filter('p[data-testid="card-description"]')->each(function ($node) {
                 return $node->text();
            });

            // Fallback selectors if primary ones don't work
            if (empty($titles)) {
                $titles = $response->filter('h2, h3')->each(function ($node) {
                    return $node->text();
                });
            }

            if (empty($subtitles)) {
                $subtitles = $response->filter('p')->each(function ($node) {
                    return $node->text();
                });
            }

            Log::info("Found " . count($titles) . " titles and " . count($subtitles) . " subtitles");

            // Ensure we have at least one title
            if (empty($titles)) {
                Log::warning("No titles found on BBC page: " . $response->getUri());
                return;
            }

            for ($i = 0; $i < count($titles); $i++) {
                yield $this->item([
                    'title' => $titles[$i] ?? '',
                    'subtitle' => $subtitles[$i] ?? '',
                    'url' => $response->getUri(),
                    'content' => $subtitles[$i] ?? '',
                ]);
            }
        } catch (\Exception $e) {
            Log::error("Error parsing BBC response: " . $e->getMessage());
        }
    }
}
