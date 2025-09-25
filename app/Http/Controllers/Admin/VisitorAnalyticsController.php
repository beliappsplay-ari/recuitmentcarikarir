<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitorAnalytic;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VisitorAnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    /**
     * Display visitor analytics dashboard
     */
    public function index(Request $request)
    {
        $query = VisitorAnalytic::with('user');

        // Apply filters
        if ($request->filled('date_from')) {
            $query->whereDate('visited_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('visited_at', '<=', $request->date_to);
        }

        if ($request->filled('user_type')) {
            $query->byUserType($request->user_type);
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->ip_address . '%');
        }

        if ($request->filled('url')) {
            $query->where('url', 'like', '%' . $request->url . '%');
        }

        // Apply sorting
        $sortBy = $request->get('sort_by', 'visited_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['visited_at', 'ip_address', 'username', 'url', 'response_status'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'visited_at';
        }

        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'desc';
        }

        $query->orderBy($sortBy, $sortOrder);

        // Get paginated results
        $perPage = $request->get('per_page', 25);
        $analytics = $query->paginate($perPage)->appends($request->all());

        // Get summary statistics
        $stats = $this->getAnalyticsStats($request);

        return view('admin.visitor-analytics.index', compact('analytics', 'stats'));
    }

    /**
     * Export analytics data as CSV
     */
    public function export(Request $request)
    {
        $query = VisitorAnalytic::with('user');

        // Apply the same filters as index
        if ($request->filled('date_from')) {
            $query->whereDate('visited_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('visited_at', '<=', $request->date_to);
        }

        if ($request->filled('user_type')) {
            $query->byUserType($request->user_type);
        }

        if ($request->filled('ip_address')) {
            $query->where('ip_address', 'like', '%' . $request->ip_address . '%');
        }

        if ($request->filled('url')) {
            $query->where('url', 'like', '%' . $request->url . '%');
        }

        // Get all results for export (limit to prevent memory issues)
        $analytics = $query->orderBy('visited_at', 'desc')->limit(10000)->get();

        $filename = 'visitor_analytics_' . now('Asia/Jakarta')->format('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($analytics) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'Date & Time',
                'IP Address',
                'Username',
                'Role',
                'URL',
                'Method',
                'Response Status',
                'Browser',
                'Operating System',
                'Country',
                'City',
                'Referer'
            ]);

            // Add data rows
            foreach ($analytics as $analytic) {
                fputcsv($file, [
                    $analytic->visited_at->setTimezone('Asia/Jakarta')->format('Y-m-d H:i:s'),
                    $analytic->ip_address,
                    $analytic->visitor_name,
                    $analytic->user_role ?? 'Guest',
                    $analytic->url,
                    $analytic->method,
                    $analytic->response_status,
                    $analytic->browser,
                    $analytic->operating_system,
                    $analytic->country ?? 'Unknown',
                    $analytic->city ?? 'Unknown',
                    $analytic->referer ?? 'Direct'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get analytics summary statistics
     */
    private function getAnalyticsStats(Request $request): array
    {
        $baseQuery = VisitorAnalytic::query();

        // Apply same filters
        if ($request->filled('date_from')) {
            $baseQuery->whereDate('visited_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $baseQuery->whereDate('visited_at', '<=', $request->date_to);
        }

        return [
            'total_visits' => (clone $baseQuery)->count(),
            'unique_visitors' => (clone $baseQuery)->distinct('ip_address')->count('ip_address'),
            'registered_users' => (clone $baseQuery)->whereNotNull('user_id')->distinct('user_id')->count('user_id'),
            'guest_visits' => (clone $baseQuery)->whereNull('user_id')->count(),
            'today_visits' => VisitorAnalytic::whereDate('visited_at', today())->count(),
            'this_week_visits' => VisitorAnalytic::where('visited_at', '>=', now()->startOfWeek())->count(),
            'this_month_visits' => VisitorAnalytic::where('visited_at', '>=', now()->startOfMonth())->count(),
        ];
    }

    /**
     * Show detailed view of a specific visit
     */
    public function show($id)
    {
        $analytic = VisitorAnalytic::with('user')->findOrFail($id);
        return view('admin.visitor-analytics.show', compact('analytic'));
    }

    /**
     * Delete analytics records (for cleanup)
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'older_than_days' => 'required|integer|min:1'
        ]);

        $cutoffDate = now()->subDays($request->older_than_days);
        $deletedCount = VisitorAnalytic::where('visited_at', '<', $cutoffDate)->delete();

        return redirect()->back()->with('success', "Deleted {$deletedCount} records older than {$request->older_than_days} days.");
    }
}
