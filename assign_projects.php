<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Job;
use App\Models\Project;

echo "=== Testing Jobs with Projects ===\n";

// Test jobs
$jobsWithProjects = Job::whereNotNull('project_id')->with('project')->get();
echo "Jobs with projects: " . $jobsWithProjects->count() . "\n";

if ($jobsWithProjects->count() == 0) {
    echo "No jobs have projects assigned. Let's assign some...\n";
    
    // Get first few jobs and assign random projects
    $jobs = Job::limit(3)->get();
    $projects = Project::active()->get();
    
    foreach($jobs as $index => $job) {
        if($projects->count() > 0) {
            $project = $projects[$index % $projects->count()];
            $job->project_id = $project->id;
            $job->save();
            echo "Assigned project '{$project->name}' to job '{$job->title}'\n";
        }
    }
} else {
    foreach($jobsWithProjects as $job) {
        echo "- Job: {$job->title} - Project: {$job->project->name}\n";
    }
}

echo "\n=== Test Complete ===\n";
