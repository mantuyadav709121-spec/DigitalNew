<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== DEBUGGING GROUPS ===\n";
echo "Groups count: " . App\Models\Group::count() . "\n";

if (App\Models\Group::count() > 0) {
    echo "\nGroups data:\n";
    App\Models\Group::all()->each(function($group) {
        echo "- ID: {$group->id}, Group ID: {$group->group_id}, Name: {$group->name}\n";
        echo "  Posts count: " . $group->posts->count() . "\n";
    });
} else {
    echo "\nNo groups found in database!\n";
}

echo "\n=== DEBUGGING STATS ===\n";
echo "Total groups from stats: " . App\Models\Group::count() . "\n";
echo "Total posts: " . App\Models\CreatePost::count() . "\n";
echo "Total assignments: " . App\Models\Assignment::whereNull('unassigned_at')->count() . "\n";

echo "\n=== DEBUGGING COMPLETE ===\n";
