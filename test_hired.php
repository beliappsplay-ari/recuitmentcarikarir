<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Candidate;
use App\Models\User;

echo "=== Testing Hired Candidates Data ===\n";

// Test hired candidates (application_group_id = 5)
$hiredCandidates = Candidate::whereHas('appliedJobModels', function ($query) {
    $query->where('application_group_id', 5);
})
->with(['user', 'appliedJobModels.job.project'])
->get();

echo "Hired candidates: " . $hiredCandidates->count() . "\n\n";

foreach($hiredCandidates as $candidate) {
    echo "Candidate: {$candidate->user->name}\n";
    
    foreach($candidate->appliedJobModels->where('application_group_id', 5) as $applied) {
        $job = $applied->job;
        echo "  - Hired as: {$job->title}\n";
        if($job->project) {
            echo "    Project: {$job->project->name}\n";
        } else {
            echo "    Project: No project assigned to job\n";
        }
        echo "    Job ID: {$job->id}\n";
    }
    echo "\n";
}

echo "=== Test Complete ===\n";
