<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ScrapedData extends Model
{
    protected $fillable = [
        'company_id',
        'source_site',
        'title',
        'url',
        'description',
        'price',
        'currency',
        'published_at',
        'category',
        'metadata',
        'status'
    ];

    protected $casts = [
        'metadata' => 'array',
        'published_at' => 'datetime',
        'price' => 'decimal:2'
    ];

    /**
     * Get the company that owns the scraped data.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Scope for active scraped data
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for specific source site
     */
    public function scopeFromSite($query, string $site)
    {
        return $query->where('source_site', $site);
    }

    /**
     * Scope for specific company
     */
    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope for recent data
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        if (!$this->price) {
            return 'N/A';
        }

        return $this->currency . ' ' . number_format((float) $this->price, 2);
    }

    /**
     * Get formatted published date
     */
    public function getFormattedPublishedAtAttribute(): string
    {
        if (!$this->published_at) {
            return 'N/A';
        }

        return $this->published_at->format('M d, Y H:i');
    }

    /**
     * Get source site display name
     */
    public function getSourceDisplayNameAttribute(): string
    {
        return match($this->source_site) {
            'bbc.com' => 'BBC News',
            'amazon.com' => 'Amazon',
            default => ucfirst($this->source_site)
        };
    }

    /**
     * Get category display name
     */
    public function getCategoryDisplayNameAttribute(): string
    {
        return match($this->category) {
            'news' => 'News Article',
            'product' => 'Product',
            'review' => 'Review',
            default => ucfirst($this->category ?? 'Unknown')
        };
    }
}
