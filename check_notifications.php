<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CHECKING NOTIFICATIONS ===\n\n";

// Get total count
$total = DB::table('notifications')->count();
echo "Total notifications: " . $total . "\n\n";

// Get latest 5 notifications
$notifications = DB::table('notifications')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->select('type', 'notifiable_id', 'data', 'read_at', 'created_at')
    ->get();

echo "Latest 5 notifications:\n";
foreach ($notifications as $notification) {
    echo "- Type: " . $notification->type . "\n";
    echo "  User ID: " . $notification->notifiable_id . "\n";
    echo "  Created: " . $notification->created_at . "\n";
    echo "  Read: " . ($notification->read_at ? $notification->read_at : 'Unread') . "\n";
    echo "  Data: " . substr($notification->data, 0, 100) . "...\n";
    echo "  ---\n";
}

// Check if we have any ApplicationStatusChanged notifications
$statusNotifications = DB::table('notifications')
    ->where('type', 'App\\Notifications\\Website\\Candidate\\ApplicationStatusChangedNotification')
    ->count();

echo "\nApplication Status Change notifications: " . $statusNotifications . "\n";

// Check for candidate hired notifications
$hiredNotifications = DB::table('notifications')
    ->where('type', 'App\\Notifications\\Website\\Candidate\\CandidateHiredNotification')
    ->count();

echo "Candidate Hired notifications: " . $hiredNotifications . "\n";

// Get detailed data for latest status change notification
$latestStatus = DB::table('notifications')
    ->where('type', 'App\\Notifications\\Website\\Candidate\\ApplicationStatusChangedNotification')
    ->orderBy('created_at', 'desc')
    ->first();

if ($latestStatus) {
    echo "\nLatest Status Change Notification Details:\n";
    echo "User ID: " . $latestStatus->notifiable_id . "\n";
    echo "Created: " . $latestStatus->created_at . "\n";
    echo "Data: " . $latestStatus->data . "\n";
}
