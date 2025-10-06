<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerAssignment extends Model
{
    protected $fillable = [
        'group_id',
        'post_id',
        'employee_id',
        'manager_group_id',
        'manager_id',
        'description',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the group that owns the manager assignment.
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id', 'group_id');
    }

    /**
     * Get the manager group that owns the manager assignment.
     */
    public function managerGroup()
    {
        return $this->belongsTo(Group::class, 'manager_group_id', 'group_id');
    }

    /**
     * Get the post that owns the manager assignment.
     */
    public function post()
    {
        return $this->belongsTo(CreatePost::class, 'post_id');
    }

    /**
     * Get the employee who will be managed.
     */
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * Get the manager who will manage the employee.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get the user who created the manager assignment.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
