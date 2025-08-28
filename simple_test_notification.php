<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== CREATING TEST NOTIFICATION ===\n\n";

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

// Create notification directly in database
$notificationData = [
    'title' => 'Application Status Updated - NEW TEST',
    'message' => 'Your application for Test Position has been updated to: Interview',
    'url' => 'http://pilot3.test/candidate/dashboard',
    'job_id' => 999,
    'application_id' => 999,
    'status' => 'Interview'
];

DB::table('notifications')->insert([
    'id' => \Illuminate\Support\Str::uuid(),
    'type' => 'App\Notifications\Website\Candidate\ApplicationStatusChangedNotification',
    'notifiable_type' => 'App\Models\User',
    'notifiable_id' => $userId,
    'data' => json_encode($notificationData),
    'read_at' => null,
    'created_at' => now(),
    'updated_at' => now(),
]);

echo "✅ NEW TEST NOTIFICATION CREATED!\n";
echo "- User: " . $user->name . "\n";
echo "- Title: " . $notificationData['title'] . "\n";
echo "- Status: " . $notificationData['status'] . "\n\n";

echo "=== TEST COMPLETED ===\n";
echo "Now check the notification dropdown and notifications page for user: " . $user->name . "\n";
echo "The notification should appear in both:\n";
echo "1. Header notification dropdown (bell icon)\n";
echo "2. /candidate/all/notifications page\n";
