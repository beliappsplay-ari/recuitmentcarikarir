<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;

echo "=== Activating Projects ===\n";

// Activate all projects
$projects = Project::all();
foreach($projects as $project) {
    $project->status = 'active';
    $project->save();
    echo "Activated: {$project->name}\n";
}

echo "\n=== Projects Activated Successfully ===\n";
