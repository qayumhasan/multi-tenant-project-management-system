<?php

namespace App\Services\Scraper;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Exception;

abstract class BaseScraperService
{
    protected string $sourceSite;
    protected int $maxRetries = 3;
    protected int $retryDelay = 2; // seconds
    protected int $rateLimitDelay = 1; // seconds between requests
    protected array $headers = [
        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
        'Accept-Language' => 'en-US,en;q=0.5',
        'Accept-Encoding' => 'gzip, deflate',
        'Connection' => 'keep-alive',
        'Upgrade-Insecure-Requests' => '1',
    ];

    /**
     * Fetch content from URL with rate limiting and retries
     */
    protected function fetchContent(string $url): ?string
    {
        $cacheKey = 'scraper_' . md5($url);

        // Check cache first (5 minutes)
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        for ($attempt = 1; $attempt <= $this->maxRetries; $attempt++) {
            try {
                Log::info("Scraping attempt {$attempt} for URL: {$url}");

                // Rate limiting
                if ($attempt > 1) {
                    sleep($this->retryDelay);
                }

                $response = Http::withHeaders($this->headers)
                    ->timeout(30)
                    ->get($url);

                if ($response->successful()) {
                    $content = $response->body();

                    // Cache successful response
                    Cache::put($cacheKey, $content, 300); // 5 minutes

                    Log::info("Successfully scraped URL: {$url}");
                    return $content;
                }

                Log::warning("HTTP error {$response->status()} for URL: {$url}");

            } catch (Exception $e) {
                Log::error("Scraping error for URL: {$url}, Attempt: {$attempt}, Error: " . $e->getMessage());

                if ($attempt === $this->maxRetries) {
                    throw $e;
                }
            }

            // Rate limiting between retries
            sleep($this->rateLimitDelay);
        }

        return null;
    }

    /**
     * Extract data from HTML content
     */
    abstract protected function extractData(string $html): array;

    /**
     * Get the source site name
     */
    public function getSourceSite(): string
    {
        return $this->sourceSite;
    }

    /**
     * Scrape data from the configured source
     */
    public function scrape(): array
    {
        $urls = $this->getUrlsToScrape();
        $results = [];

        foreach ($urls as $url) {
            try {
                $html = $this->fetchContent($url);

                if ($html) {
                    $data = $this->extractData($html);
                    $results = array_merge($results, $data);
                }

                // Rate limiting between requests
                sleep($this->rateLimitDelay);

            } catch (Exception $e) {
                Log::error("Failed to scrape URL: {$url}, Error: " . $e->getMessage());
                continue;
            }
        }

        return $results;
    }

    /**
     * Get URLs to scrape (implemented by child classes)
     */
    abstract protected function getUrlsToScrape(): array;

    /**
     * Clean and normalize text
     */
    protected function cleanText(string $text): string
    {
        return trim(preg_replace('/\s+/', ' ', strip_tags($text)));
    }

    /**
     * Extract price from text
     */
    protected function extractPrice(string $text): ?float
    {
        // Match various price formats: $10.99, £5.50, €15.00, 10.99 USD, etc.
        if (preg_match('/[\$£€]?(\d+(?:\.\d{2})?)/', $text, $matches)) {
            return (float) $matches[1];
        }

        return null;
    }

    /**
     * Extract currency from text
     */
    protected function extractCurrency(string $text): string
    {
        if (strpos($text, '$') !== false) return 'USD';
        if (strpos($text, '£') !== false) return 'GBP';
        if (strpos($text, '€') !== false) return 'EUR';

        return 'USD'; // Default
    }

    /**
     * Parse date string to Carbon instance
     */
    protected function parseDate(string $dateString): ?\Carbon\Carbon
    {
        try {
            return \Carbon\Carbon::parse($dateString);
        } catch (Exception $e) {
            Log::warning("Failed to parse date: {$dateString}");
            return null;
        }
    }
}
