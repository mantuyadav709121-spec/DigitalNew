<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BankForm extends Model
{
    use HasFactory;

    protected $table = 'bank_form';

    protected $fillable = [
        'company_name',
        'bank_name',
        'account_no',
        'ifsc_code',
        'swift_code',
        'micr_code',
        'branch_name',
        'account_holder',
        'category',
    ];
}
