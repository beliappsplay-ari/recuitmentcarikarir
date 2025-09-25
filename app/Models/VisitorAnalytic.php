<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitorAnalytic extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_address',
        'user_agent',
        'url',
        'method',
        'referer',
        'user_id',
        'username',
        'user_role',
        'session_id',
        'request_data',
        'response_status',
        'country',
        'city',
        'visited_at',
    ];

    protected $casts = [
        'request_data' => 'array',
        'visited_at' => 'datetime',
    ];

    /**
     * Get the user associated with this visit
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for filtering by date range
     */
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('visited_at', [$startDate, $endDate]);
    }

    /**
     * Scope for filtering by user type
     */
    public function scopeByUserType($query, $type)
    {
        if ($type === 'guest') {
            return $query->whereNull('user_id');
        }
        return $query->where('user_role', $type);
    }

    /**
     * Get formatted browser name from user agent
     */
    public function getBrowserAttribute()
    {
        $userAgent = $this->user_agent;
        
        if (strpos($userAgent, 'Chrome') !== false) {
            return 'Chrome';
        } elseif (strpos($userAgent, 'Firefox') !== false) {
            return 'Firefox';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            return 'Safari';
        } elseif (strpos($userAgent, 'Edge') !== false) {
            return 'Edge';
        } elseif (strpos($userAgent, 'Opera') !== false) {
            return 'Opera';
        }
        
        return 'Unknown';
    }

    /**
     * Get formatted operating system from user agent
     */
    public function getOperatingSystemAttribute()
    {
        $userAgent = $this->user_agent;
        
        if (strpos($userAgent, 'Windows') !== false) {
            return 'Windows';
        } elseif (strpos($userAgent, 'Mac') !== false) {
            return 'macOS';
        } elseif (strpos($userAgent, 'Linux') !== false) {
            return 'Linux';
        } elseif (strpos($userAgent, 'Android') !== false) {
            return 'Android';
        } elseif (strpos($userAgent, 'iPhone') !== false || strpos($userAgent, 'iPad') !== false) {
            return 'iOS';
        }
        
        return 'Unknown';
    }

    /**
     * Check if visitor is a guest
     */
    public function getIsGuestAttribute()
    {
        return $this->user_id === null;
    }

    /**
     * Get display name for visitor
     */
    public function getVisitorNameAttribute()
    {
        return $this->is_guest ? 'Guest' : $this->username;
    }

    /**
     * Get visited_at in Asia/Jakarta timezone
     */
    public function getVisitedAtJakartaAttribute()
    {
        return $this->visited_at ? $this->visited_at->setTimezone('Asia/Jakarta') : null;
    }

    /**
     * Get formatted visited_at for display (Asia/Jakarta timezone)
     */
    public function getFormattedVisitedAtAttribute()
    {
        return $this->visited_at_jakarta ? $this->visited_at_jakarta->format('Y-m-d H:i:s') : '';
    }

    /**
     * Get short formatted visited_at for table display (Asia/Jakarta timezone)
     */
    public function getShortFormattedVisitedAtAttribute()
    {
        return $this->visited_at_jakarta ? $this->visited_at_jakarta->format('M j, H:i') : '';
    }
}
