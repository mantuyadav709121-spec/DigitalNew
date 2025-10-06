<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TotalQuotation;
use App\Models\Quotation;
use App\Models\CompanyGst;
use App\Models\CompanyMain;
use App\Models\AddProject;
use App\Models\DirectExpense;
use App\Models\Hsn;
use App\Models\Denom;
use App\Models\AddCategory;


class QuotationShowController extends Controller
{
    public function show(Request $request)
    {
        // Check if user has permission to view quotations
        if (!auth()->user()->hasPermission('view_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to view quotations.');
        }
        
        $query = TotalQuotation::query();

        // Apply financial year filter
        if ($request->filled('financial_year')) {
            $query->whereRaw("
                CASE
                    WHEN MONTH(quotation_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(quotation_date), '-', YEAR(quotation_date) + 1)
                    WHEN MONTH(quotation_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(quotation_date) - 1, '-', YEAR(quotation_date))
                END = ?
            ", [$request->financial_year]);
        }

        // Apply invoice month filter
        if ($request->filled('invoice_month')) {
            $query->whereRaw("MONTH(quotation_date) = ?", [$request->invoice_month]);
        }

        // Get distinct financial years
        $financialYears = TotalQuotation::selectRaw("
            DISTINCT CASE
                WHEN MONTH(quotation_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(quotation_date), '-', YEAR(quotation_date) + 1)
                WHEN MONTH(quotation_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(quotation_date) - 1, '-', YEAR(quotation_date))
            END as FYYear
        ")
        ->orderBy('FYYear', 'asc')
        ->pluck('FYYear');

        // Order by id desc to show newest records first
        $quotations = $query->orderBy('id', 'desc')->paginate(25);

            $defaultFinancialYear = now()->month >= 4 
            ? now()->year . '-' . (now()->year + 1)
            : (now()->year - 1) . '-' . now()->year;

        $selectedFY = $request->get('financial_year', $defaultFinancialYear);


        return view('quotations.quotation_show', compact('quotations', 'financialYears', 'defaultFinancialYear'));

    }

    public function print($quotation_no)
    {
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
        return view('quotations.print', compact('quotation'));
    }

    public function printWithPercentage(Request $request, $quotation_no)
    {
        // Fetch quotation and related items
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
        $items = Quotation::where('quotation_no', $quotation_no)->get();

        // Modal inputs
        $percentage = $request->input('percentage');
        $selectedCompany = $request->input('option');
        $format = $request->input('format');
        $inquiry_no = $request->input('inquiry_no');
        $inquiry_date = $request->input('inquiry_date');

        // Prepare same data as PrintQuotesController::print
        $company_name = $quotation->company_name;
        $gst_code = $quotation->gst_number;
        $state_code = substr($gst_code, 0, 2);

        $project_no = $quotation->project_no;
        // $hyphen_pos = strpos($project, '-');
        // if ($hyphen_pos !== false) {
        //     $project_name = trim(substr($project, 0, $hyphen_pos));
        //     $project_no = trim(substr($project, $hyphen_pos + 1));
        // } else {
        //     $project_name = $project;
        //     $project_no = '';
        // }
        $project_value = AddProject::where('project_no', $project_no)->first();
        $project_name = $project_value->project_name;

        $company = CompanyGst::where('company_name', $selectedCompany)->first();
        
        if ($company) {
            $company_id = $company->id;
        } else {
            // Handle case when no company is found
            $company_id = null;
        }

        $client = CompanyGst::where('company_name', $quotation->company_name)
                    ->where('gst_number', $quotation->gst_number)
                    ->first();

        // dd($client->toArray());

        $department_name = '';
        $projectRecord = AddProject::where('client', $company_name)
            ->where('project_name', $project_name)
            ->where('project_no', $project_no)
            ->first();

        if ($projectRecord) {
            $hyphen_pos2 = strpos($projectRecord->department_name, '-');
            $department_name = $hyphen_pos2 !== false
                ? trim(substr($projectRecord->department_name, $hyphen_pos2 + 1))
                : $projectRecord->department_name;
        }

        // $global_data = CompanyGst::with('companyMain')->where('id', 1)->first();
        $global_data = companyMain::where('company_gst_id', $company_id)->first();
        
        // dd($global_data->toArray());

        return view('quotations.print_quotes1', compact(
            'quotation',
            'items',
            'client',
            'company',
            'company_name',
            'project_name',
            'project_no',
            'state_code',
            'department_name',
            'global_data',
            'percentage',
            'selectedCompany',
            'format',
            'inquiry_no',
            'inquiry_date'
        ));
    }

    // public function edit($quotation_no)
    // {
    //     $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
    //     return view('quotations.edit', compact('quotation'));
    // }

    public function edit($quotation_no)
    {
        // Check if user has permission to edit quotations
        if (!auth()->user()->hasPermission('edit_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to edit quotations.');
        }
        
        // Get quotation header data
        $quotation = Quotation::where('quotation_no', $quotation_no)->first();
        
        // Get all line items for this quotation
        $items = Quotation::where('quotation_no', $quotation_no)->get();
        
        // Get total quotation summary
        $totalquotation = TotalQuotation::where('quotation_no', $quotation_no)->first();
        
        // Get dropdown data
        $directExpenses = DirectExpense::where('type', 'direct')->get();
        $indirectExpenses = DirectExpense::where('type', 'indirect')->get();
        $hsnCodes = Hsn::all();
        $denoms = Denom::all();
        $categories = AddCategory::all();
        
        if (!$quotation) {
            abort(404, 'Quotation not found');
        }
        
        return view('quotations.edit', compact(
            'quotation',
            'items',
            'totalquotation',
            'directExpenses',
            'indirectExpenses',
            'hsnCodes',
            'denoms',
            'categories',
            'quotation_no'
        ));
    }
    
    public function update(Request $request, $quotation_no)
    {
        // Check if user has permission to edit quotations
        if (!auth()->user()->hasPermission('edit_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to edit quotations.');
        }
        
        // Validate the request
        $validated = $request->validate([
            'company_name_gst' => 'required',
            'invoice_date' => 'required|date',
            'project_no' => 'required',
            // Add other validation rules as needed
        ]);
        
        // Update the quotation header
        Quotation::where('quotation_no', $quotation_no)
                 ->update($validated);
        
        return redirect()->route('quotations.edit', $quotation_no)
                         ->with('success', 'Quotation updated successfully');
    }
    
    public function updateItem(Request $request, $id)
    {
        // Check if user has permission to edit quotations
        if (!auth()->user()->hasPermission('edit_quotations')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit quotations.'
            ], 403);
        }
        
        // Validate the request
        $validated = $request->validate([
            'description' => 'required',
            'quantity' => 'required|numeric',
            'selling_price' => 'required|numeric',
            // Add other validation rules as needed
        ]);
        
        // Update the item
        $item = Quotation::findOrFail($id);
        $item->description = $validated['description'];
        $item->quantity = $validated['quantity'];
        $item->selling_price = $validated['selling_price'];

        // Recalculate amount and taxes based on quotation's GST
        $item->amount = floatval($item->quantity) * floatval($item->selling_price);
        // Determine GST percent from HSN field if present (format: code-percentage)
        $gstPercent = 0;
        if ($item->hsn) {
            $parts = preg_split('/[-\s]+/', $item->hsn);
            if (isset($parts[1])) $gstPercent = floatval($parts[1]);
        }

        // Fetch quotation header gst number
        $total = TotalQuotation::where('quotation_no', $item->quotation_no)->first();
        $gstNumber = $total->gst_number ?? '';
        $stateCode = substr(trim($gstNumber), 0, 2);

        if ($stateCode === '37') {
            $item->cgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->sgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->igst = 0;
            $item->total_amount = round($item->amount + $item->cgst + $item->sgst, 2);
        } else {
            $item->igst = round(($gstPercent / 100 * $item->amount), 2);
            $item->cgst = 0;
            $item->sgst = 0;
            $item->total_amount = round($item->amount + $item->igst, 2);
        }

        // Attach total_quotation_id if header exists
        if (!empty($total)) {
            $item->total_quotation_id = $total->id;
        }

        $item->save();

        // Recalculate totals
        $this->recalculateTotals($item->quotation_no);

        return response()->json(['success' => true, 'message' => 'Item updated successfully']);
    }

    public function addItem(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'quotation_no' => 'required',
            'description' => 'required',
            'quantity' => 'required|numeric',
            'selling_price' => 'required|numeric',
            // other optional fields can be validated as needed
        ]);

        // Create new item
        $item = new Quotation();
        $item->quotation_no = $request->input('quotation_no');
        $item->description = $request->input('description');
        $item->capacity = $request->input('capacity');
        $item->hsn = $request->input('hsn');
        $item->denom = $request->input('denom');
        $item->quantity = $request->input('quantity');
        $item->selling_price = $request->input('selling_price');
        $item->amount = floatval($item->quantity) * floatval($item->selling_price);

        // Determine GST percent from provided HSN (expected format: code-percentage)
        $gstPercent = 0;
        if ($item->hsn) {
            $parts = preg_split('/[-\s]+/', $item->hsn);
            if (isset($parts[1])) $gstPercent = floatval($parts[1]);
        }

        // Get GST number from TotalQuotation header (more reliable than client input)
        $total = TotalQuotation::where('quotation_no', $item->quotation_no)->first();
        $gstNumber = $total->gst_number ?? '';
        $stateCode = substr(trim($gstNumber), 0, 2);

        if ($stateCode === '37') {
            $item->cgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->sgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->igst = 0;
            $item->total_amount = round($item->amount + $item->cgst + $item->sgst, 2);
        } else {
            $item->igst = round(($gstPercent / 100 * $item->amount), 2);
            $item->cgst = 0;
            $item->sgst = 0;
            $item->total_amount = round($item->amount + $item->igst, 2);
        }
        // Attach total_quotation_id if header exists
        if (!empty($total)) {
            $item->total_quotation_id = $total->id;
        }

        $item->item_category = $request->input('item_category');
        $item->item_subcategory = $request->input('item_subcategory');
        $item->brand = $request->input('brand');
        $item->additional_remarks = $request->input('additional_remarks');
        $item->expense_type = $request->input('expense_type') ?? ($total->expense_type ?? null);
        $item->sub_expense_type = $request->input('sub_expense_type') ?? ($total->sub_expense_type ?? null);

        // Populate header-related fields from TotalQuotation when available
        if ($total) {
            $item->company_name = $total->company_name ?? $request->input('company_name_gst');
            $item->gst_number = $total->gst_number ?? $request->input('gst_number');
            $item->project_name = $total->project_name_no ?? $request->input('project_no');
            $item->project_number = $total->project_no ?? $request->input('project_no');
            $item->invoice_date = $total->quotation_date ?? $request->input('invoice_date');
            $item->validity = $total->validity ?? $request->input('validity');
            $item->delivery_day = $total->delivery_days ?? $request->input('delivery_days');
            $item->inquiry_no = $total->inquiry_no ?? $request->input('inquiry_no');
            $item->inquiry_date = $total->inquiry_date ?? $request->input('inquiry_date');
            $item->gst_type = $total->gst_type ?? $request->input('gst_type');
        } else {
            // fallback to request values
            $item->company_name = $request->input('company_name_gst');
            $item->gst_number = $request->input('gst_number');
            $item->project_number = $request->input('project_no');
            $item->invoice_date = $request->input('invoice_date');
            $item->validity = $request->input('validity');
            $item->delivery_day = $request->input('delivery_days');
            $item->inquiry_no = $request->input('inquiry_no');
            $item->inquiry_date = $request->input('inquiry_date');
            $item->gst_type = $request->input('gst_type');
        }
        $item->save();

        // Recalculate totals
        $this->recalculateTotals($item->quotation_no);

        return response()->json(['success' => true, 'message' => 'Item added successfully', 'item' => $item]);
    }
    
    public function deleteItem($id)
    {
        $item = Quotation::findOrFail($id);
        $quotation_no = $item->quotation_no;
        $item->delete();
        
        // Recalculate totals
        $this->recalculateTotals($quotation_no);
        
        return response()->json(['success' => true, 'message' => 'Item deleted successfully']);
    }
    
    private function recalculateTotals($quotation_no)
    {
        // Get all items for this quotation
        $items = Quotation::where('quotation_no', $quotation_no)->get();
        
        // Calculate totals
        $totalAmount = $items->sum('amount');
        $totalIgst = $items->sum('igst');
        $totalCgst = $items->sum('cgst');
        $totalSgst = $items->sum('sgst');
        $totalActual = $items->sum('total_amount');
        
        // Compute round off and final total (round to nearest integer)
        $roundedTotal = round($totalActual);
        $roundoff = round($roundedTotal - $totalActual, 2);

        // Update or create total quotation record
        TotalQuotation::updateOrCreate(
            ['quotation_no' => $quotation_no],
            [
                'amount' => $totalAmount,
                'igst' => $totalIgst,
                'cgst' => $totalCgst,
                'sgst' => $totalSgst,
                // 'roundoff_amount' => $roundoff,
                'total_amount' => $roundedTotal
            ]
        );
    }
    
   
    
    

    public function destroy($quotation_no)
    {
        // Check if user has permission to delete quotations
        if (!auth()->user()->hasPermission('delete_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to delete quotations.');
        }
        
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
        $quotation->delete();

        return redirect()->route('quotations.show')
            ->with('success', 'Quotation deleted successfully');
    }

    public function searchOptions(Request $request)
    {
        $type = $request->query_type;
        $search = $request->search;

        $results = [];

        switch ($type) {
            case 'company_name_gst':
                $results = TotalQuotation::where('company_name_gst', 'like', "%$search%")
                    ->distinct()
                    ->pluck('company_name_gst');
                break;

            case 'description':
                $results = TotalQuotation::where('description', 'like', "%$search%")
                    ->distinct()
                    ->pluck('description');
                break;

            case 'item_subcategory':
                $results = TotalQuotation::where('item_subcategory', 'like', "%$search%")
                    ->distinct()
                    ->pluck('item_subcategory');
                break;
        }

        return response()->json($results);
    }
}
