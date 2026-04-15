<?php

namespace App\Services;

use App\Models\Messenger;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class MessageCountService
{
    /**
     * Get unread message count with optimized caching
     *
     * @param int $userId
     * @return int
     */
    public function getUnreadCount(int $userId): int
    {
        $cacheKey = "unread_messages_user_{$userId}";
        
        // Use Redis cache if available, fallback to file cache
        if (config('cache.default') === 'redis') {
            return $this->getUnreadCountWithRedis($userId, $cacheKey);
        }
        
        return $this->getUnreadCountWithFileCache($userId, $cacheKey);
    }

    /**
     * Get unread count using Redis with optimized queries
     */
    private function getUnreadCountWithRedis(int $userId, string $cacheKey): int
    {
        return Cache::remember($cacheKey, 60, function() use ($userId) {
            return $this->getUnreadCountFromDatabase($userId);
        });
    }

    /**
     * Get unread count using file cache
     */
    private function getUnreadCountWithFileCache(int $userId, string $cacheKey): int
    {
        return Cache::remember($cacheKey, 30, function() use ($userId) {
            return $this->getUnreadCountFromDatabase($userId);
        });
    }

    /**
     * Optimized database query for unread count
     */
    private function getUnreadCountFromDatabase(int $userId): int
    {
        return Messenger::where('to', $userId)
            ->where('read', 0)
            ->count();
    }

    /**
     * Clear cache when message is read
     *
     * @param int $userId
     * @return void
     */
    public function clearUnreadCountCache(int $userId): void
    {
        $cacheKey = "unread_messages_user_{$userId}";
        Cache::forget($cacheKey);
    }

    /**
     * Increment unread count cache when new message arrives
     *
     * @param int $userId
     * @return void
     */
    public function incrementUnreadCount(int $userId): void
    {
        $cacheKey = "unread_messages_user_{$userId}";
        
        if (Cache::has($cacheKey)) {
            $currentCount = Cache::get($cacheKey, 0);
            Cache::put($cacheKey, $currentCount + 1, 60);
        }
    }

    /**
     * Decrement unread count cache when message is marked as read
     *
     * @param int $userId
     * @return void
     */
    public function decrementUnreadCount(int $userId): void
    {
        $cacheKey = "unread_messages_user_{$userId}";
        
        if (Cache::has($cacheKey)) {
            $currentCount = Cache::get($cacheKey, 0);
            $newCount = max(0, $currentCount - 1);
            Cache::put($cacheKey, $newCount, 60);
        }
    }

    /**
     * Bulk clear cache for multiple users (for admin operations)
     *
     * @param array $userIds
     * @return void
     */
    public function clearMultipleUsersCache(array $userIds): void
    {
        foreach ($userIds as $userId) {
            $this->clearUnreadCountCache($userId);
        }
    }

    /**
     * Get cached count without database hit (returns null if not cached)
     *
     * @param int $userId
     * @return int|null
     */
    public function getCachedUnreadCount(int $userId): ?int
    {
        $cacheKey = "unread_messages_user_{$userId}";
        return Cache::get($cacheKey);
    }

    /**
     * Warm up cache for active users (can be run via scheduler)
     *
     * @param array $activeUserIds
     * @return void
     */
    public function warmUpCache(array $activeUserIds): void
    {
        foreach ($activeUserIds as $userId) {
            $this->getUnreadCount($userId);
        }
    }
}
