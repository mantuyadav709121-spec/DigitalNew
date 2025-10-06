<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    protected $table = 'details_purchase_invoice';

    protected $fillable = [
        'description',
        'capacity',
        'hsn',
        'denom',
        'quantity',
        'sell_quantity',
        'stock_balance',
        'created_invoice_qty',
        'cost_price',
        'igst',
        'cgst',
        'sgst',
        'amount',
        'total_amount',
        'mrp',
        'selling_price',
        'item_category',
        'item_subcategory',
        'brand',
        'company_name_gst',
        'expiry_date',
        'item_serial_no',
        'additional_remarks',
        'project_name',
        'purchase_type',
        'expense_type',
        'sub_expense_type',
        'invoice_number',
        'invoice_date',
        'pdf_file_path',
        'financial_year',
        'invoice_month',
        'location',
        'address',
        'project_expense',
        'quotation_no',
        'additional',
        'include',
        'inquiry_no',
        'inquiry_date',
        'validity',
        'delivery_day',
        'gst_type',
        'total_invoice_id',
    ];
}
