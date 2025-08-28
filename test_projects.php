<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;
use App\Models\Job;

echo "=== Testing Project System ===\n";

// Test projects
$projects = Project::all();
echo "Total projects: " . $projects->count() . "\n";

foreach($projects as $project) {
    echo "- Project: {$project->name} (Status: {$project->status})\n";
}

// Test job-project relationship
$jobsWithProjects = Job::whereNotNull('project_id')->with('project')->get();
echo "\nJobs with projects: " . $jobsWithProjects->count() . "\n";

foreach($jobsWithProjects as $job) {
    echo "- Job: {$job->title} - Project: {$job->project->name}\n";
}

echo "\n=== System Test Complete ===\n";
