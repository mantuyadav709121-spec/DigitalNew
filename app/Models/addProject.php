<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AddProject extends Model
{
    protected $table = 'add_project';

    protected $fillable = [
        'selecte_date', 'project_no', 'client', 'gst',
        'department', 'officer_name', 'department_name', // optional
        'project_name', 'start_date', 'end_date', 'value',
        'file_name', 'created_by', 'financial_year'
    ];
    

    public $timestamps = true;


    /**
     * Get the user who created this project.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
