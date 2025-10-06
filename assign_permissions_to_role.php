<?php

require_once __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Role;
use App\Models\Permission;

echo "=== Assign Permissions to Role ===\n";

try {
    // Get the group ID from command line argument or use 6 as default
    $groupId = $argv[1] ?? '6';
    
    echo "Assigning permissions to roles for group ID: {$groupId}\n\n";
    
    // Find role with this group_manager_id
    $role = Role::where('group_manager_id', $groupId)->first();
    
    if (!$role) {
        echo "❌ No role found with group_manager_id: {$groupId}\n";
        echo "Available roles:\n";
        $allRoles = Role::all();
        foreach ($allRoles as $r) {
            echo "  - Role: {$r->name} (ID: {$r->id}, Group: {$r->group_manager_id})\n";
        }
        exit;
    }
    
    echo "Found role: {$role->name} (ID: {$role->id})\n";
    echo "Current permissions: " . $role->permissions->count() . "\n";
    
    // Get all available permissions
    $allPermissions = Permission::all();
    echo "Available permissions: " . $allPermissions->count() . "\n";
    
    // Assign all permissions to this role
    $permissionIds = $allPermissions->pluck('id')->toArray();
    $role->syncPermissions($permissionIds);
    
    echo "✅ Assigned " . count($permissionIds) . " permissions to role: {$role->name}\n";
    
    // Verify the assignment
    $role->refresh();
    echo "Verification - Role now has: " . $role->permissions->count() . " permissions\n";
    
    foreach ($role->permissions as $permission) {
        echo "  - {$permission->name}\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Done ===\n";
echo "Usage: php assign_permissions_to_role.php [GROUP_ID]\n";
echo "Example: php assign_permissions_to_role.php 6\n";
