<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Assignment extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'group_id',
        'post_id',
        'location_id',
        'department_id', // Keep for backward compatibility
        'employee_id',
        'description',
        'created_by',
        'unassigned_at',
        'unassigned_by',
        'unassign_reason',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'unassigned_at' => 'datetime',
    ];

    /**
     * Get the group that owns the assignment.
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id', 'group_id');
    }

    /**
     * Get the post that owns the assignment.
     */
    public function post()
    {
        return $this->belongsTo(CreatePost::class, 'post_id');
    }

    /**
     * Get the location that owns the assignment.
     */
    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    /**
     * Get the department that owns the assignment (backward compatibility).
     */
    public function department()
    {
        return $this->belongsTo(NewDepartment::class, 'department_id');
    }

    /**
     * Get the departments associated with the assignment.
     */
    public function departments()
    {
        return $this->belongsToMany(NewDepartment::class, 'assignment_department', 'assignment_id', 'department_id');
    }

    /**
     * Get the wings associated with the assignment.
     */
    public function wings()
    {
        return $this->belongsToMany(Wing::class, 'assignment_wings', 'assignment_id', 'wing_id');
    }

    /**
     * Get the employee that owns the assignment.
     */
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * Get the user who created the assignment.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who unassigned the assignment.
     */
    public function unassignedBy()
    {
        return $this->belongsTo(User::class, 'unassigned_by');
    }

    /**
     * Check if assignment is currently active (not unassigned).
     */
    public function isActive()
    {
        return is_null($this->unassigned_at);
    }

    /**
     * Get assignment duration in days.
     */
    public function getDurationInDays()
    {
        if ($this->unassigned_at) {
            return $this->created_at->diffInDays($this->unassigned_at);
        }
        
        return $this->created_at->diffInDays(now());
    }
}
