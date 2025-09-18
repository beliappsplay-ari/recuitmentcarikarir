<?php

namespace App\Http\Middleware;

use App\Models\VisitorAnalytic;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VisitorAnalyticsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Skip tracking for certain routes/files
        if ($this->shouldSkipTracking($request)) {
            return $response;
        }

        try {
            $user = Auth::user();
            
            // Get visitor location data (basic implementation)
            $ipAddress = $this->getClientIP($request);
            $locationData = $this->getLocationData($ipAddress);

            VisitorAnalytic::create([
                'ip_address' => $ipAddress,
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'referer' => $request->header('referer'),
                'user_id' => $user ? $user->id : null,
                'username' => $user ? $user->name : null,
                'user_role' => $user ? $user->role : null,
                'session_id' => $request->session()->getId(),
                'request_data' => $this->getRequestData($request),
                'response_status' => $response->getStatusCode(),
                'country' => $locationData['country'] ?? null,
                'city' => $locationData['city'] ?? null,
                'visited_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Log error but don't break the application
            \Log::error('Visitor Analytics Error: ' . $e->getMessage());
        }

        return $response;
    }

    /**
     * Determine if tracking should be skipped for this request
     */
    private function shouldSkipTracking(Request $request): bool
    {
        $url = $request->url();
        $path = $request->path();

        // Skip tracking for:
        // - Asset files (CSS, JS, images)
        // - API calls that are too frequent
        // - Admin routes that are internal
        // - File uploads
        $skipPatterns = [
            '/\.(css|js|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$/i',
            '/^api\//',
            '/livewire/',
            '/telescope/',
            '/_ignition/',
            '/horizon/',
            '/debugbar/',
        ];

        foreach ($skipPatterns as $pattern) {
            if (preg_match($pattern, $path)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get client IP address
     */
    private function getClientIP(Request $request): string
    {
        $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR'];
        
        foreach ($ipKeys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                    return $ip;
                }
            }
        }
        
        return $request->ip();
    }

    /**
     * Get basic location data (you can integrate with services like GeoIP2, MaxMind, etc.)
     */
    private function getLocationData(string $ip): array
    {
        // Basic implementation - you can integrate with GeoIP services
        // For now, return empty data
        // In production, you might use: geoip()->getLocation($ip)
        
        try {
            // Check if it's a local IP
            if ($ip === '127.0.0.1' || $ip === '::1' || strpos($ip, '192.168.') === 0 || strpos($ip, '10.') === 0) {
                return [
                    'country' => 'Local',
                    'city' => 'Local Environment'
                ];
            }

            // You can implement GeoIP lookup here
            // For example with geoip2/geoip2 package:
            // $reader = new Reader('/path/to/GeoLite2-City.mmdb');
            // $record = $reader->city($ip);
            // return [
            //     'country' => $record->country->name,
            //     'city' => $record->city->name
            // ];

            return [
                'country' => null,
                'city' => null
            ];
        } catch (\Exception $e) {
            return [
                'country' => null,
                'city' => null
            ];
        }
    }

    /**
     * Get sanitized request data
     */
    private function getRequestData(Request $request): ?array
    {
        // Only capture GET parameters and basic POST data (no sensitive info)
        $data = [];

        if ($request->isMethod('GET')) {
            $data['query'] = $request->query->all();
        }

        if ($request->isMethod('POST')) {
            $post = $request->all();
            
            // Remove sensitive fields
            $sensitiveFields = ['password', 'password_confirmation', 'token', '_token', 'api_key', 'secret'];
            foreach ($sensitiveFields as $field) {
                unset($post[$field]);
            }
            
            $data['post'] = $post;
        }

        return empty($data) ? null : $data;
    }
}
