<?php
namespace App\Services\Scraper;
use RoachPHP\Http\Response;
use RoachPHP\Spider\BasicSpider;

class ExampleScraperService extends BasicSpider
{
    /**
     * @var string[]
     */
    public array $startUrls = [
        'https://bbc.com/news'
    ];

    public function parse(Response $response): \Generator
    {
        $titles = $response->filter('h2[data-testid="card-headline"]')->each(function ($node) {
            return $node->text();
        });
        $subtitles = $response->filter('p[data-testid="card-description"]')->each(function ($node) {
             return $node->text();
        });



        for ($i = 0; $i < count($titles); $i++) {
            yield $this->item([
                'title' => $titles[$i] ?? '',
                'subtitle' => $subtitles[$i] ?? '',
            ]);
        }
    }
}
