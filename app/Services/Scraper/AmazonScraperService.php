<?php

namespace App\Services\Scraper;

use DOMDocument;
use DOMXPath;
use Exception;
use Illuminate\Support\Facades\Log;

class AmazonScraperService extends BaseScraperService
{
    protected string $sourceSite = 'amazon.com';

    /**
     * Get URLs to scrape from Amazon
     */
    protected function getUrlsToScrape(): array
    {
        return [
            'https://www.amazon.com/s?k=laptop&ref=sr_pg_1',
            'https://www.amazon.com/s?k=smartphone&ref=sr_pg_1',
            'https://www.amazon.com/s?k=headphones&ref=sr_pg_1',
            'https://www.amazon.com/s?k=tablet&ref=sr_pg_1'
        ];
    }

    /**
     * Extract data from Amazon HTML content
     */
    protected function extractData(string $html): array
    {
        $dom = new DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        $products = [];

        try {
            // Amazon product selectors
            $productNodes = $xpath->query('//div[contains(@class, "s-result-item")] | //div[contains(@class, "s-search-result")]');

            foreach ($productNodes as $node) {
                $product = $this->extractProductData($xpath, $node);
                if ($product && $this->isValidProduct($product)) {
                    $products[] = $product;
                }
            }

        } catch (Exception $e) {
            Log::error("Amazon scraping error: " . $e->getMessage());
        }

        return $products;
    }

    /**
     * Extract individual product data
     */
    private function extractProductData(DOMXPath $xpath, $node): ?array
    {
        try {
            // Try multiple selectors for product title
            $title = $this->extractText($xpath, $node, [
                'h2 a span',
                '.s-size-mini .s-link-style .s-color-base',
                '.s-color-base',
                'h2 span',
                '.a-size-medium',
                'h3 span'
            ]);

            if (!$title) return null;

            // Try multiple selectors for product link
            $link = $this->extractLink($xpath, $node, [
                'h2 a',
                '.s-link-style',
                'a[href*="/dp/"]',
                'a[href*="/gp/product/"]'
            ]);

            if (!$link) return null;

            // Make sure link is absolute
            if (strpos($link, 'http') !== 0) {
                $link = 'https://www.amazon.com' . $link;
            }

            // Try multiple selectors for price
            $priceText = $this->extractText($xpath, $node, [
                '.a-price-whole',
                '.a-price .a-offscreen',
                '.a-price-range',
                '.a-price-symbol + .a-price-whole',
                '.a-size-base.a-color-price'
            ]);

            $price = null;
            $currency = 'USD';

            if ($priceText) {
                $price = $this->extractPrice($priceText);
                $currency = $this->extractCurrency($priceText);
            }

            // Try multiple selectors for rating
            $rating = $this->extractText($xpath, $node, [
                '.a-icon-alt',
                '.a-icon-star-small',
                '.a-icon-star'
            ]);

            // Try multiple selectors for review count
            $reviewCount = $this->extractText($xpath, $node, [
                '.a-size-base',
                '.a-link-normal'
            ]);

            // Try multiple selectors for image
            $image = $this->extractImage($xpath, $node);

            return [
                'title' => $this->cleanText($title),
                'url' => $link,
                'description' => $this->cleanText($title), // Use title as description for products
                'price' => $price,
                'currency' => $currency,
                'category' => 'product',
                'metadata' => [
                    'source' => 'Amazon',
                    'scraped_at' => now()->toISOString(),
                    'rating' => $rating ? $this->cleanText($rating) : null,
                    'review_count' => $reviewCount ? $this->cleanText($reviewCount) : null,
                    'image' => $image,
                    'original_title' => $title
                ]
            ];

        } catch (Exception $e) {
            Log::warning("Failed to extract Amazon product data: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Extract text using multiple selectors
     */
    private function extractText(DOMXPath $xpath, $node, array $selectors): ?string
    {
        foreach ($selectors as $selector) {
            $elements = $xpath->query($selector, $node);
            if ($elements->length > 0) {
                $text = $elements->item(0)->textContent;
                if (trim($text)) {
                    return trim($text);
                }
            }
        }
        return null;
    }

    /**
     * Extract link using multiple selectors
     */
    private function extractLink(DOMXPath $xpath, \DOMElement $node, array $selectors): ?string
    {
        foreach ($selectors as $selector) {
            $elements = $xpath->query($selector, $node);
            if ($elements->length > 0) {
                $element = $elements->item(0);
                if ($element && $element->hasAttribute('href')) {
                    $link = $element->getAttribute('href');
                    if ($link) {
                        return $link;
                    }
                }
            }
        }
        return null;
    }

    /**
     * Extract image URL
     */
    private function extractImage(DOMXPath $xpath, \DOMElement $node): ?string
    {
        $selectors = [
            'img',
            '.s-image',
            'img[data-src]',
            'img[src]'
        ];

        foreach ($selectors as $selector) {
            $elements = $xpath->query($selector, $node);
            if ($elements->length > 0) {
                $img = $elements->item(0);
                if ($img && $img->hasAttribute('data-src')) {
                    $src = $img->getAttribute('data-src');
                } elseif ($img && $img->hasAttribute('src')) {
                    $src = $img->getAttribute('src');
                } else {
                    continue;
                }

                if ($src) {
                    return $src;
                }
            }
        }
        return null;
    }

    /**
     * Validate if product has required data
     */
    private function isValidProduct(array $product): bool
    {
        return !empty($product['title']) &&
               !empty($product['url']) &&
               strlen($product['title']) > 5 && // Filter out very short titles
               !str_contains(strtolower($product['title']), 'sponsored'); // Filter out sponsored content
    }
}
