<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankForm;
use App\Models\AddBank;

class BankFormController extends Controller
{
    public function index()
    {
        $banks = AddBank::pluck('bank_name');
        $data = BankForm::latest()->get();

        return view('dd_menu.bank_form', compact('banks', 'data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
        ]);

        BankForm::updateOrCreate(
            ['id' => $request->id],
            $request->only([
                'company_name',
                'bank_name',
                'account_no',
                'ifsc_code',
                'swift_code',
                'micr_code',
                'branch_name',
                'account_holder',
                'category'
            ])
        );

        return redirect()->back()->with('success', 'Bank Form saved successfully.');
    }

    public function destroy($id)
    {
        BankForm::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Bank Form deleted successfully.');
    }
}

