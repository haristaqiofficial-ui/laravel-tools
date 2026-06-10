<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ShortLink extends Model
{
    protected $fillable = [
        'original_url',
        'slug',
        'title',
        'clicks',
        'expires_at',
        'password',
        'created_ip',    // NEW: Track who created it
        'is_banned',     // NEW: Admin kill switch
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'clicks'     => 'integer',
        'is_banned'  => 'boolean', // NEW: Cast to bool
    ];

    /**
     * Check if this link has expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Full short URL - uses APP_URL from .env so it works on live domain
     */
    public function shortUrl(): string
    {
        return config('app.url') . '/s/' . $this->slug;
    }

    /**
     * Get clicks: DB value + cached increments
     * This prevents DB from dying on high traffic
     */
    public function getClicksAttribute($value): int
    {
        $cached = Cache::get('link_clicks_total:' . $this->id, 0);
        return (int) $value + (int) $cached;
    }

    /**
     * Scope: Only active links
     */
    public function scopeActive($query)
    {
        return $query->where('is_banned', false)
                     ->where(function ($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                     });
    }

    /**
     * Scope: Expired links for cleanup
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<', now());
    }
}