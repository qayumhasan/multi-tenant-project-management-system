<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Jobs\ScrapeDataJob;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ScrapeDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scrape:data
                            {company_id : The ID of the company to scrape data for}
                            {source : The source site to scrape (bbc, amazon, or all)}
                            {--async : Run scraping jobs asynchronously}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scrape data from BBC and Amazon for a specific company';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $companyId = $this->argument('company_id');
        $source = $this->argument('source');
        $async = $this->option('async');

        // Validate company
        $company = Company::find($companyId);
        if (!$company) {
            $this->error("Company with ID {$companyId} not found.");
            return 1;
        }

        $this->info("Starting scraping for company: {$company->name}");

        $sources = $this->getSourcesToScrape($source);
        $totalJobs = count($sources);

        foreach ($sources as $sourceSite) {
            $this->info("Scraping from: {$sourceSite}");

            if ($async) {
                // Dispatch job to queue
                ScrapeDataJob::dispatch($companyId, $sourceSite);
                $this->info("Job dispatched for {$sourceSite}");
            } else {
                // Run synchronously
                try {
                    $job = new ScrapeDataJob($companyId, $sourceSite);
                    $job->handle();
                    $this->info("✓ Completed scraping from {$sourceSite}");
                } catch (\Exception $e) {
                    $this->error("✗ Failed to scrape from {$sourceSite}: " . $e->getMessage());
                }
            }
        }

        if ($async) {
            $this->info("All {$totalJobs} scraping jobs have been dispatched to the queue.");
            $this->info("Run 'php artisan queue:work' to process the jobs.");
        } else {
            $this->info("Scraping completed for all sources.");
        }

        return 0;
    }

    /**
     * Get sources to scrape based on the source argument
     */
    private function getSourcesToScrape(string $source): array
    {
        return match(strtolower($source)) {
            'bbc' => ['bbc.com'],
            'amazon' => ['amazon.com'],
            'all' => ['bbc.com', 'amazon.com'],
            default => throw new \InvalidArgumentException("Invalid source. Use 'bbc', 'amazon', or 'all'.")
        };
    }
}
