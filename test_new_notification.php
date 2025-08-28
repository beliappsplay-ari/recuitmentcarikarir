<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTING APPLICATION STATUS NOTIFICATION ===\n\n";

// Find a candidate user who has notifications
$userWithNotifications = DB::table('notifications')
    ->where('type', 'App\Notifications\Website\Candidate\ApplicationStatusChangedNotification')
    ->latest()
    ->first();

if (!$userWithNotifications) {
    echo "No existing status change notifications found.\n";
    exit;
}

$userId = $userWithNotifications->notifiable_id;
$user = \App\Models\User::find($userId);

if (!$user) {
    echo "User not found.\n";
    exit;
}

echo "Found user: " . $user->name . " (ID: " . $user->id . ")\n\n";

// Create a simple test notification directly
$notificationData = [
    'title' => 'Application Status Updated',
    'message' => 'Your application for Test Job has been updated to: Interview',
    'url' => 'http://pilot3.test/candidate/dashboard',
    'job_id' => 999,
    'application_id' => 999,
    'status' => 'Interview'
];

// Create notification using Laravel's notification system
$user->notify(new \App\Notifications\Website\Candidate\ApplicationStatusChangedNotification(
    (object)[
        'candidate' => (object)['user' => $user],
        'job' => (object)['title' => 'Test Job', 'company' => (object)['name' => 'Test Company']],
        'application_group_id' => 3
    ],
    'Interview',
    'Applied'
));

echo "✅ NEW TEST NOTIFICATION CREATED!\n";

// Check the latest notification
$latestNotification = DB::table('notifications')
    ->where('notifiable_id', $userId)
    ->orderBy('created_at', 'desc')
    ->first();

if ($latestNotification) {
    echo "- Created: " . $latestNotification->created_at . "\n";
    echo "- Data: " . $latestNotification->data . "\n";
}

echo "\n=== TEST COMPLETED ===\n";
echo "Now check the notification dropdown in the browser for user: " . $user->name . "\n";
