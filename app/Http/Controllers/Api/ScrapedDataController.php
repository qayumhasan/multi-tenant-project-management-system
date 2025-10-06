<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ScrapedData;
use App\Models\Company;
use App\Jobs\ScrapeDataJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ScrapedDataController extends Controller
{
    /**
     * Display a listing of scraped data.
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = ScrapedData::with('company')
                ->active()
                ->orderBy('created_at', 'desc');

            // Filter by company
            if ($request->has('company_id')) {
                $query->forCompany($request->company_id);
            }

            // Filter by source site
            if ($request->has('source_site')) {
                $query->fromSite($request->source_site);
            }

            // Filter by category
            if ($request->has('category')) {
                $query->where('category', $request->category);
            }

            // Filter by date range
            if ($request->has('date_from')) {
                $query->where('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->where('created_at', '<=', $request->date_to);
            }

            // Search in title and description
            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $scrapedData = $query->paginate($perPage);

            return response()->json($scrapedData);

        } catch (\Exception $e) {
            Log::error('Failed to fetch scraped data: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to fetch scraped data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified scraped data.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $scrapedData = ScrapedData::with('company')->findOrFail($id);

            return response()->json($scrapedData);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Scraped data not found'
            ], 404);
        }
    }

    /**
     * Start scraping process for a company.
     */
    public function startScraping(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required|exists:companies,id',
            'source_site' => 'required|in:bbc.com,amazon.com,all',
            'async' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $companyId = $request->company_id;
            $sourceSite = $request->source_site;
            $async = $request->get('async', true);

            $company = Company::findOrFail($companyId);

            $sources = $this->getSourcesToScrape($sourceSite);
            $dispatchedJobs = [];

            foreach ($sources as $source) {
                if ($async) {
                    ScrapeDataJob::dispatch($companyId, $source);
                    $dispatchedJobs[] = $source;
                } else {
                    // Run synchronously
                    $job = new ScrapeDataJob($companyId, $source);
                    $job->handle();
                }
            }

            $message = $async
                ? "Scraping jobs dispatched for: " . implode(', ', $dispatchedJobs)
                : "Scraping completed for: " . implode(', ', $sources);

            return response()->json([
                'message' => $message,
                'company' => $company->name,
                'sources' => $sources,
                'async' => $async
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to start scraping: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to start scraping',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get scraping statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        try {
            $query = ScrapedData::active();

            // Filter by company if provided
            if ($request->has('company_id')) {
                $query->forCompany($request->company_id);
            }

            $stats = [
                'total_items' => $query->count(),
                'by_source' => $query->selectRaw('source_site, COUNT(*) as count')
                    ->groupBy('source_site')
                    ->get()
                    ->pluck('count', 'source_site'),
                'by_category' => $query->selectRaw('category, COUNT(*) as count')
                    ->groupBy('category')
                    ->get()
                    ->pluck('count', 'category'),
                'recent_items' => $query->recent(7)->count(),
                'with_prices' => $query->whereNotNull('price')->count(),
                'latest_scraping' => $query->max('created_at')
            ];

            return response()->json($stats);

        } catch (\Exception $e) {
            Log::error('Failed to fetch scraping statistics: ' . $e->getMessage());
            return response()->json([
                'message' => 'Failed to fetch statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get available source sites.
     */
    public function sources(): JsonResponse
    {
        $sources = [
            'bbc.com' => [
                'name' => 'BBC News',
                'description' => 'Latest news articles from BBC',
                'categories' => ['news'],
                'features' => ['title', 'url', 'description', 'published_at']
            ],
            'amazon.com' => [
                'name' => 'Amazon',
                'description' => 'Product listings from Amazon',
                'categories' => ['product'],
                'features' => ['title', 'url', 'price', 'currency', 'rating']
            ]
        ];

        return response()->json($sources);
    }

    /**
     * Archive scraped data.
     */
    public function archive(int $id): JsonResponse
    {
        try {
            $scrapedData = ScrapedData::findOrFail($id);
            $scrapedData->update(['status' => 'archived']);

            return response()->json([
                'message' => 'Scraped data archived successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to archive scraped data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete scraped data.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $scrapedData = ScrapedData::findOrFail($id);
            $scrapedData->update(['status' => 'deleted']);

            return response()->json([
                'message' => 'Scraped data deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Failed to delete scraped data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sources to scrape based on the source argument
     */
    private function getSourcesToScrape(string $source): array
    {
        return match(strtolower($source)) {
            'bbc.com' => ['bbc.com'],
            'amazon.com' => ['amazon.com'],
            'all' => ['bbc.com', 'amazon.com'],
            default => throw new \InvalidArgumentException("Invalid source. Use 'bbc.com', 'amazon.com', or 'all'.")
        };
    }
}
