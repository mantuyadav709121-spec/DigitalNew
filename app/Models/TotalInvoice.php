<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TotalInvoice extends Model
{
    use HasFactory;

    protected $table = 'total_invoice';

    protected $fillable = [
        'company_name_gst',
        'invoice_no',
        'invoice_date',
        'expense_type',
        'sub_expense',
        'igst',
        'cgst',
        'sgst',
        'total_gst',
        'amount',
        'total_amount',
        'pdf_file_path',
        'payment_status',
        'pay_amount',
        'financial_year',
        'invoice_month',
        'input_igst',
        'input_cgst',
        'input_sgst',
        'input_date',
        'input_gst_payment_status',
        'gst_received_amount',
        'created_by',
    ];
}
