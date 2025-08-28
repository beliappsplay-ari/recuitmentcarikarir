<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;

echo "Creating sample projects...\n";

// Create sample projects
$projects = [
    [
        'name' => 'E-Commerce Platform',
        'description' => 'Online shopping platform development with modern UI/UX',
        'status' => 'active'
    ],
    [
        'name' => 'Mobile App Development',
        'description' => 'Cross-platform mobile application for iOS and Android',
        'status' => 'active'
    ],
    [
        'name' => 'Data Analytics System',
        'description' => 'Business intelligence and reporting dashboard',
        'status' => 'active'
    ],
    [
        'name' => 'Legacy System Migration',
        'description' => 'Modernizing old systems to new technology stack',
        'status' => 'inactive'
    ]
];

foreach ($projects as $projectData) {
    $project = Project::create($projectData);
    echo "✅ Created project: " . $project->name . "\n";
}

echo "\n🎉 All sample projects created successfully!\n";
echo "\nTotal projects: " . Project::count() . "\n";
echo "Active projects: " . Project::where('status', 'active')->count() . "\n";
