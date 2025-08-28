<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;

echo "=== Checking Users Table Columns ===\n";

$columns = Schema::getColumnListing('users');
echo "Users table columns:\n";
foreach($columns as $column) {
    echo "- {$column}\n";
}

// Check if project_id exists
if (in_array('project_id', $columns)) {
    echo "\n✅ project_id column exists in users table\n";
} else {
    echo "\n❌ project_id column does NOT exist in users table\n";
    echo "Need to create migration to add project_id column\n";
}

echo "\n=== Check Complete ===\n";
