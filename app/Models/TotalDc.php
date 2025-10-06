<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TotalDc extends Model
{
    protected $table = 'total_dc';
    
    protected $fillable = [
        'dc_number',
        'grand_igst',
        'grand_cgst', 
        'grand_sgst',
        'grand_amount',
        'grand_total',
        'file_name',
        'created_date',
        'created_by'
    ];

    public $timestamps = false;

    public function detailDcs(): HasMany
    {
        return $this->hasMany(DetailDc::class, 'total_dc_id');
    }
}
