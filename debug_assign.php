<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Candidate;
use App\Models\Job;

echo "=== Testing Assign Function Data ===\n";

// Get hired candidate
$hiredCandidate = Candidate::whereHas('appliedJobModels', function ($query) {
    $query->where('application_group_id', 5);
})
->with(['user', 'appliedJobModels.job.project'])
->first();

if ($hiredCandidate) {
    echo "Candidate ID: {$hiredCandidate->id}\n";
    echo "User ID: {$hiredCandidate->user->id}\n";
    echo "User Name: {$hiredCandidate->user->name}\n";
    echo "Current project_id: " . ($hiredCandidate->user->project_id ?? 'NULL') . "\n";
    
    $appliedJob = $hiredCandidate->appliedJobModels->where('application_group_id', 5)->first();
    if ($appliedJob) {
        $job = $appliedJob->job;
        echo "Job ID: {$job->id}\n";
        echo "Job Title: {$job->title}\n";
        echo "Job project_id: " . ($job->project_id ?? 'NULL') . "\n";
        if ($job->project) {
            echo "Project Name: {$job->project->name}\n";
        }
    }
} else {
    echo "No hired candidate found\n";
}

echo "\n=== Test Complete ===\n";
