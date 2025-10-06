<?php

namespace App\Jobs;

use App\Models\ScrapedData;
use App\Models\Company;
use App\Services\Scraper\BbcScraperService;
use App\Services\Scraper\AmazonScraperService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Exception;
use RoachPHP\Roach;

class ScrapeDataJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $companyId;
    protected string $sourceSite;
    protected int $maxTries = 3;
    protected int $timeout = 300; // 5 minutes

    /**
     * Create a new job instance.
     */
    public function __construct(int $companyId, string $sourceSite)
    {
        $this->companyId = $companyId;
        $this->sourceSite = $sourceSite;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info("Starting scraping job for company {$this->companyId} from {$this->sourceSite}");

            $scraper = $this->getScraperService();
            // Execute the scraper based on type
            if ($this->sourceSite === 'bbc.com') {
                // For RoachPHP spiders, we need to run them differently
                $items = Roach::collectSpider(BbcScraperService::class);
                $results = [];

                // Convert RoachPHP items to array format
                if ($items && count($items) > 0) {
                    foreach ($items as $item) {
                        if (method_exists($item, 'all')) {
                            $results[] = $item->all();
                        } else {
                            $results[] = (array) $item;
                        }
                    }
                }

                $this->saveScrapedData($results);
            } else {
                // For other scrapers that extend BaseScraperService
                $results = $scraper->scrape();
                $this->saveScrapedData($results);
            }

        } catch (Exception $e) {
            Log::error("Scraping job failed for company {$this->companyId} from {$this->sourceSite}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get the appropriate scraper service
     */
    private function getScraperService()
    {
        return match($this->sourceSite) {
            'bbc.com' => BbcScraperService::class, // Return class name for RoachPHP
            'amazon.com' => new AmazonScraperService(),
            default => null
        };
    }

    /**
     * Save scraped data to database
     */
    private function saveScrapedData($results): void
    {
        if (empty($results)) {
            Log::warning("No data scraped for company {$this->companyId}");
            return;
        }

        $company = Company::find($this->companyId);
        if (!$company) {
            throw new Exception("Company not found with ID: {$this->companyId}");
        }


        $insertData = [];
        foreach ($results as $data) {
            $insertData[] = [
                'company_id' => $this->companyId,
                'source_site' => $this->sourceSite,
                'title' => $data['title'] ?? '',
                'subtitle' => $data['subtitle'] ?? '',
                'content' => $data['content'] ?? '',
                'url' => $data['url'] ?? '',
                'scraped_at' => now(),
            ];
        }
        if (!empty($insertData)) {
            ScrapedData::insert($insertData);
        }

        Log::info("Saved " . count($results) . " scraped items for company {$this->companyId}");
    }

    /**
     * Handle a job failure.
     */
    public function failed(Exception $exception): void
    {
        Log::error("Scraping job permanently failed for company {$this->companyId} from {$this->sourceSite}: " . $exception->getMessage());
    }
}
