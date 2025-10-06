<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TotalQuotation extends Model
{
    protected $fillable = [
        'company_name', 'gst_number', 'quotation_no', 'quotation_date', 
        'project_name_no', 'amount', 'total_amount', 'igst', 'cgst', 'sgst',
        'roundoff_amount',
        'authorized', 'financial_year', 'month', 'validity', 'delivery_days',
        'inquiry_no', 'inquiry_date', 'gst_type', 'work_order_status',
        'pbg_status', 'stage', 'project_no', 'quotation_type', 'warranty', 'created_by'
    ];
    
    public function items(): HasMany
    {
        return $this->hasMany(Quotation::class, 'total_quotation_id');
    }
}