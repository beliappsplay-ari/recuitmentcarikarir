<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;

echo "=== Testing Project Data for Dropdown ===\n";

// Test active projects
$activeProjects = Project::active()->orderBy('name')->get();
echo "Active projects for dropdown: " . $activeProjects->count() . "\n";

foreach($activeProjects as $project) {
    echo "- ID: {$project->id} | Name: {$project->name} | Status: {$project->status}\n";
}

echo "\n=== Test Complete ===\n";
