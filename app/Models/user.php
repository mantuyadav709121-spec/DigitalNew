<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'location_id',
        'employee_id',
        'approval_status',
        'is_active',
        'activated_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'activated_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    /**
     * The roles that belong to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        try {
            return $this->roles()->where('name', $role)->exists();
        } catch (\Exception $e) {
            // If roles table doesn't exist, return false
            return false;
        }
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        try {
            return $this->roles()->whereIn('name', $roles)->exists();
        } catch (\Exception $e) {
            // If roles table doesn't exist, return false
            return false;
        }
    }

    /**
     * Check if user has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        // Check assignment group_id for super admin groups (1 or 2)
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        if ($assignment && in_array($assignment->group_id, ['1', '2'])) {
            return true; // Super admin access - groups 1 and 2 have all permissions
        }
        
        // Check through employee role_id first (super admin check)
        // Now role_id directly stores the group_manager_id ('1' or '2' for super admins)
        if ($this->employee && $this->employee->role_id && 
            ($this->employee->role_id === '1' || $this->employee->role_id === '2')) {
            return true; // Super admin access - groups 1 and 2 have all permissions
        }

        // Check through employee role permissions (for employees assigned via assignment system)
        if ($this->employee && $this->employee->role_id) {
            // Find the role that matches this employee's role_id (group_manager_id)
            $role = \App\Models\Role::where('group_manager_id', $this->employee->role_id)->first();
            if ($role) {
                // Check if this role has the required permission
                $hasPermission = $role->permissions()->where('name', $permission)->exists();
                if ($hasPermission) {
                    return true;
                }
            }
        }

        // Check through user roles (for users assigned roles via user_roles table)
        return $this->roles()->where(function($query) use ($permission) {
            $query->whereHas('permissions', function ($permissionQuery) use ($permission) {
                $permissionQuery->where('name', $permission);
            });
        })->exists();
    }

    /**
     * Assign role to user.
     */
    public function assignRole(Role $role): void
    {
        $this->roles()->syncWithoutDetaching([$role->id]);
    }

    /**
     * Remove role from user.
     */
    public function removeRole(Role $role): void
    {
        $this->roles()->detach($role->id);
    }

    /**
     * Get all permissions for the user through roles.
     */
    public function getAllPermissions()
    {
        // Check if user has super admin groups (1 or 2) - they get all permissions
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        if ($assignment && in_array($assignment->group_id, ['1', '2'])) {
            // Super admin groups have all permissions
            return \App\Models\Permission::all();
        }
        
        // Check employee role_id for super admin groups
        if ($this->employee && $this->employee->role_id && in_array($this->employee->role_id, ['1', '2'])) {
            // Super admin groups have all permissions
            return \App\Models\Permission::all();
        }
        
        // Get all roles (including assignment-based roles)
        $allRoles = $this->getAllRoles();
        
        // Get permissions from all roles
        $permissions = collect();
        foreach ($allRoles as $role) {
            if ($role) {
                // Check if role is super admin group
                if ($role->group_manager_id && in_array($role->group_manager_id, ['1', '2'])) {
                    // Super admin groups have all permissions
                    return \App\Models\Permission::all();
                }
                
                // Load permissions if not already loaded
                if (!$role->relationLoaded('permissions')) {
                    $role->load('permissions');
                }
                
                if ($role->permissions) {
                    $permissions = $permissions->merge($role->permissions);
                }
            }
        }
        
        return $permissions->unique('id');
    }

    /**
     * Check if user can access a menu item based on permission.
     */
    public function canAccessMenu(string $permission): bool
    {
        return $this->hasPermission($permission);
    }

    /**
     * Get user's primary role name.
     */
    public function getPrimaryRole(): ?string
    {
        $role = $this->roles()->first();
        return $role ? $role->name : null;
    }

    /**
     * Get the location that the user belongs to.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the user's hierarchy record.
     */
    public function hierarchy(): HasOne
    {
        return $this->hasOne(UserHierarchy::class);
    }

    /**
     * Get all hierarchy records for this user (in case user has multiple locations).
     */
    public function hierarchies(): HasMany
    {
        return $this->hasMany(UserHierarchy::class);
    }

    /**
     * Get projects assigned to this user.
     */
    public function assignedProjects(): HasMany
    {
        return $this->hasMany(AddProject::class, 'assigned_to');
    }

    /**
     * Get all subordinates of this user.
     */
    public function subordinates(): HasMany
    {
        return $this->hasMany(UserHierarchy::class, 'manager_id', 'id');
    }

    /**
     * Get the manager of this user.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id', 'manager_id')
            ->whereHas('hierarchies', function($query) {
                $query->where('manager_id', $this->id);
            });
    }

    /**
     * Check if user is a project manager for any location.
     */
    public function isProjectManager(): bool
    {
        return $this->hierarchies()->where('position_level', 'project_manager')->exists();
    }

    /**
     * Check if user is HR manager (has access to all locations).
     */
    public function isHRManager(): bool
    {
        return $this->hierarchies()->where('position_level', 'hr_manager')->exists();
    }

    /**
     * Get user's current location ID.
     */
    public function getCurrentLocationId(): ?int
    {
        return $this->hierarchy ? $this->hierarchy->location_id : null;
    }

    /**
     * Get the employee record associated with this user.
     */
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    /**
     * Get the assignment through employee relationship.
     */
    public function assignment(): HasOne
    {
        return $this->hasOne(Assignment::class, 'employee_id')->whereNull('unassigned_at')->latest();
    }

    /**
     * Get all assignments for this user.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'employee_id');
    }

    /**
     * Get manager assignments for this user (as employee being managed).
     */
    public function managerAssignments(): HasMany
    {
        return $this->hasMany(ManagerAssignment::class, 'employee_id');
    }

    /**
     * Get assignments where this user is the manager.
     */
    public function managingAssignments(): HasMany
    {
        return $this->hasMany(ManagerAssignment::class, 'manager_id');
    }

    /**
     * Get current assignment role (from group_id in active assignment).
     */
    public function getAssignmentRole()
    {
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        if (!$assignment) {
            return null;
        }

        // Find role based on group_id (group_manager_id)
        return Role::where('group_manager_id', $assignment->group_id)->first();
    }

    /**
     * Get current assignment location.
     */
    public function getAssignmentLocation()
    {
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        return $assignment ? $assignment->location : null;
    }

    /**
     * Get current assignment departments (all departments from assignment).
     */
    public function getAssignmentDepartments()
    {
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        if (!$assignment) {
            return collect();
        }

        return $assignment->departments;
    }

    /**
     * Get current assignment wings.
     */
    public function getAssignmentWings()
    {
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        if (!$assignment) {
            return collect();
        }

        return $assignment->wings;
    }

    /**
     * Get current manager from manager assignments.
     */
    public function getAssignmentManager()
    {
        $managerAssignment = $this->managerAssignments()->latest()->first();
        if (!$managerAssignment) {
            return null;
        }

        return $managerAssignment->manager;
    }

    /**
     * Get all managers from manager assignments.
     */
    public function getAssignmentManagers()
    {
        $managerAssignments = $this->managerAssignments();
        if (!$managerAssignments || $managerAssignments->count() == 0) {
            return collect();
        }

        return $managerAssignments->get()->map(function($managerAssignment) {
            return $managerAssignment->manager;
        })->filter()->unique('id');
    }

    /**
     * Get all roles for the user (both direct assignments and employee-based roles).
     */
    public function getAllRoles()
    {
        $roles = collect($this->roles);
        
        // Add role from employee assignment if exists
        $assignmentRole = $this->getAssignmentRole();
        if ($assignmentRole && !$roles->contains('id', $assignmentRole->id)) {
            $roles->push($assignmentRole);
        }
        
        // Add role from employee record if exists
        if ($this->employee && $this->employee->role && !$roles->contains('id', $this->employee->role->id)) {
            $roles->push($this->employee->role);
        }
        
        return $roles->unique('id');
    }

    /**
     * Check if user can access data from specific location.
     */
    public function canAccessLocation(int $locationId): bool
    {
        // Admin can access all locations
        if ($this->hasRole('admin')) {
            return true;
        }

        // HR Manager can access all locations
        if ($this->isHRManager()) {
            return true;
        }

        // Others can only access their own location
        return $this->getCurrentLocationId() === $locationId;
    }

    /**
     * Check if user is pending HR approval
     */
    public function isPendingHR(): bool
    {
        return $this->approval_status === 'pending_hr';
    }

    /**
     * Check if user is pending IT approval
     */
    public function isPendingIT(): bool
    {
        return $this->approval_status === 'pending_it';
    }

    /**
     * Check if user is approved
     */
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Check if user is rejected
     */
    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    /**
     * Check if user is active and can login
     */
    public function isActive(): bool
    {
        return $this->is_active && $this->isApproved();
    }

    /**
     * Get approval status badge class
     */
    public function getApprovalStatusBadgeClass(): string
    {
        return match($this->approval_status) {
            'pending_hr' => 'badge-warning',
            'pending_it' => 'badge-info',
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get approval status display text
     */
    public function getApprovalStatusText(): string
    {
        return match($this->approval_status) {
            'pending_hr' => 'Pending HR',
            'pending_it' => 'Pending IT',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default => 'Unknown'
        };
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('approval_status', 'approved');
    }

    /**
     * Scope for pending users
     */
    public function scopePending($query)
    {
        return $query->whereIn('approval_status', ['pending_hr', 'pending_it']);
    }

    /**
     * Scope for approved users
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }
}
