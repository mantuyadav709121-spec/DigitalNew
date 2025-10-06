<?php

namespace App\Http\Controllers;

use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        // Calculate current financial year
        $currentFinancialYear = now()->month >= 4 
            ? now()->year . '-' . (now()->year + 1)
            : (now()->year - 1) . '-' . now()->year;

        // Start a query builder and filter out quotation rows
        $query = PurchaseDetail::whereNull('quotation_no');

        // Apply default financial year filter if no financial year is selected
        $selectedFinancialYear = $request->get('financial_year', $currentFinancialYear);
        $query->where('financial_year', $selectedFinancialYear);
        
        // Apply filters
        if ($request->filled('company_name_gst')) {
            $query->where('company_name_gst', $request->company_name_gst);
        }
        
        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', $request->invoice_number);
        }
        
        if ($request->filled('invoice_date1')) {
            $query->where('invoice_date', '>=', $request->invoice_date1);
        }
        
        if ($request->filled('invoice_date2')) {
            $query->where('invoice_date', '<=', $request->invoice_date2);
        }
        
        if ($request->filled('invoice_month')) {
            $selected_month = date('m', strtotime($request->invoice_month));
            $query->whereMonth('invoice_date', $selected_month);
        }
        
        if ($request->filled('new_category_name')) {
            $query->where('item_category', $request->new_category_name);
        }
        
        if ($request->filled('sub_category')) {
            $query->where('item_subcategory', $request->sub_category);
        }
        
        if ($request->filled('description')) {
            $query->where('description', $request->description);
        }
        
        $purchaseInvoices = $query->orderBy('id', 'desc')->get();

        // Provide additional data used by the blade
        $financialYears = PurchaseDetail::distinct()->pluck('financial_year')->filter()->sortDesc()->values()->toArray();
        $companies = PurchaseDetail::distinct()->pluck('company_name_gst')->filter()->values()->toArray();
        $projects = PurchaseDetail::distinct()->pluck('project_name')->filter()->values()->toArray();

        return view('purchase.purchase_expense', compact('purchaseInvoices', 'financialYears', 'companies', 'projects', 'currentFinancialYear', 'selectedFinancialYear'));
    }
    
    public function getExpenses(PurchaseDetail $purchaseInvoice)
    {
        $expenses = $purchaseInvoice->expenses()->with('purchaseInvoice')->get();
        
        return response()->json($expenses);
    }
}