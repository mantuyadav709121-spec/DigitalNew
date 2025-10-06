<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\CompanyGst;
use App\Models\TotalDc;
use App\Models\DetailDc;

class PurchaseDcController extends Controller
{
    // Show consumption data
    public function index()
    {
        // Get financial years from detail_item_consumption table
        $financialYears = DB::table('detail_item_consumption')
            ->selectRaw("DISTINCT CASE
                WHEN MONTH(date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(date), '-', YEAR(date)+1)
                WHEN MONTH(date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(date)-1, '-', YEAR(date))
            END as FYYear")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');

        // Get companies from detail_item_consumption table
        $companies = DB::table('detail_item_consumption')
            ->select('company_name')
            ->distinct()
            ->orderBy('company_name')
            ->pluck('company_name');

        // Get projects from detail_item_consumption table
        $projects = DB::table('detail_item_consumption')
            ->select('project_name')
            ->distinct()
            ->orderBy('project_name')
            ->pluck('project_name');

        // Calculate current financial year
        $currentDate = now();
        $currentMonth = $currentDate->month;
        $currentYear = $currentDate->year;
        
        if ($currentMonth >= 4) {
            $currentFinancialYear = $currentYear . '-' . ($currentYear + 1);
        } else {
            $currentFinancialYear = ($currentYear - 1) . '-' . $currentYear;
        }

        // Get consumption data with current financial year by default
        $consumptionData = DB::table('detail_item_consumption as dic')
            ->leftJoin('details_purchase_invoice as dpi', 'dic.purchase_invoice_id', '=', 'dpi.id')
            ->leftJoin('total_invoice as ti', 'dpi.total_invoice_id', '=', 'ti.id')
            ->select(
                'dic.id',
                'dic.company_name',
                'dic.project_name',
                'dic.project_no',
                'dic.quantity',
                'dic.rate',
                'dic.amount',
                'dic.total',
                'dic.date',
                'dic.delivery_challan',
                'dic.hsn_code',
                'dic.denom',
                'dic.project_expense',
                'dic.dc_status',
                'ti.invoice_no',
                'ti.invoice_date',
                'ti.company_name_gst'
            )
            ->whereRaw("CASE
                WHEN MONTH(dic.date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(dic.date), '-', YEAR(dic.date)+1)
                WHEN MONTH(dic.date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(dic.date)-1, '-', YEAR(dic.date))
            END = ?", [$currentFinancialYear])
            ->orderBy('dic.date', 'desc')
            ->get();

        return view('purchase.purchase_dc_page', compact('financialYears', 'companies', 'projects', 'consumptionData', 'currentFinancialYear'));
    }

    // Filter consumption data
    public function filter(Request $request)
    {
        $query = DB::table('detail_item_consumption as dic')
            ->leftJoin('details_purchase_invoice as dpi', 'dic.purchase_invoice_id', '=', 'dpi.id')
            ->leftJoin('total_invoice as ti', 'dpi.total_invoice_id', '=', 'ti.id')
            ->select(
                'dic.id',
                'dic.company_name',
                'dic.project_name',
                'dic.project_no',
                'dic.quantity',
                'dic.rate',
                'dic.amount',
                'dic.total',
                'dic.date',
                'dic.delivery_challan',
                'dic.hsn_code',
                'dic.denom',
                'dic.project_expense',
                'dic.dc_status',
                'ti.invoice_no',
                'ti.invoice_date',
                'ti.company_name_gst'
            );

        // Apply filters
        if ($request->company_name) {
            $query->where('dic.company_name', 'like', '%' . $request->company_name . '%');
        }

        if ($request->project_name) {
            $query->where('dic.project_name', 'like', '%' . $request->project_name . '%');
        }

        if ($request->date_from) {
            $query->whereDate('dic.date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('dic.date', '<=', $request->date_to);
        }

        if ($request->financial_year) {
            $query->whereRaw("CASE
                WHEN MONTH(dic.date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(dic.date), '-', YEAR(dic.date)+1)
                WHEN MONTH(dic.date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(dic.date)-1, '-', YEAR(dic.date))
            END = ?", [$request->financial_year]);
        }

        $consumptionData = $query->orderBy('dic.date', 'desc')->get();

        // Reload filters
        $financialYears = DB::table('detail_item_consumption')
            ->selectRaw("DISTINCT CASE
                WHEN MONTH(date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(date), '-', YEAR(date)+1)
                WHEN MONTH(date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(date)-1, '-', YEAR(date))
            END as FYYear")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');

        $companies = DB::table('detail_item_consumption')
            ->select('company_name')
            ->distinct()
            ->orderBy('company_name')
            ->pluck('company_name');

        $projects = DB::table('detail_item_consumption')
            ->select('project_name')
            ->distinct()
            ->orderBy('project_name')
            ->pluck('project_name');

        // Calculate current financial year
        $currentDate = now();
        $currentMonth = $currentDate->month;
        $currentYear = $currentDate->year;
        
        if ($currentMonth >= 4) {
            $currentFinancialYear = $currentYear . '-' . ($currentYear + 1);
        } else {
            $currentFinancialYear = ($currentYear - 1) . '-' . $currentYear;
        }

        return view('purchase.purchase_dc_page', compact('financialYears', 'companies', 'projects', 'consumptionData', 'currentFinancialYear'));
    }

    // View in draft - handle selected items
    public function viewInDraft(Request $request)
    {
        $selectedIds = $request->input('selected_items', []);
        
        // Handle JSON string input
        if (is_string($selectedIds)) {
            $selectedIds = json_decode($selectedIds, true);
        }
        
        if (empty($selectedIds) || !is_array($selectedIds)) {
            return redirect()->back()->with('error', 'Please select at least one item to view in draft.');
        }

        // Get the selected consumption data
        $selectedData = DB::table('detail_item_consumption as dic')
            ->leftJoin('details_purchase_invoice as dpi', 'dic.purchase_invoice_id', '=', 'dpi.id')
            ->leftJoin('total_invoice as ti', 'dpi.total_invoice_id', '=', 'ti.id')
            ->select(
                'dic.id',
                'dic.company_name',
                'dic.project_name',
                'dic.project_no',
                'dic.quantity',
                'dic.description',
                'dic.rate',
                'dic.cgst',
                'dic.sgst',
                'dic.igst',
                'dic.amount',
                'dic.total',
                'dic.date',
                'dic.delivery_challan',
                'dic.hsn_code',
                'dic.denom',
                'dic.project_expense',
                'ti.invoice_no',
                'ti.invoice_date',
                'ti.company_name_gst'
            )
            ->whereIn('dic.id', $selectedIds)
            ->orderBy('dic.date', 'desc')
            ->get();

        // Redirect to draft page with selected data
        return redirect()->route('purchase.dc.draft')->with('selected_data', $selectedData);
    }

    // Show draft page
    public function draft()
    {
        $selectedData = session('selected_data', collect());
        
        if ($selectedData->isEmpty()) {
            return redirect()->route('purchase.dc.index')->with('error', 'No items selected for draft view.');
        }

        // Get company details from CompanyGst model (assuming ID = 1 is your company)
        $yourCompany = CompanyGst::find(1);
        
        // Get unique company names from selected data
        $companyNames = $selectedData->pluck('company_name')->unique();
        
        // Get company details for each company in the selected data
        $companyDetails = CompanyGst::whereIn('company_name', $companyNames)->get()->keyBy('company_name');

        // Calculate totals
        $totalAmount = $selectedData->sum('amount');
        $totalQuantity = $selectedData->sum('quantity');
        
        // Group by company for better organization
        $groupedData = $selectedData->groupBy('company_name');

        return view('purchase.purchase_dc_draft', compact('selectedData', 'groupedData', 'totalAmount', 'totalQuantity', 'yourCompany', 'companyDetails'));
    }

    // Store DC data
    public function store(Request $request)
    {
        try {
            $dcDate = $request->input('dc_date');
            $selectedItems = $request->input('selected_items', []);
            
            if (empty($dcDate) || empty($selectedItems)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Date and selected items are required.'
                ]);
            }

            // Calculate financial year from date
            $date = \Carbon\Carbon::parse($dcDate);
            $year = $date->year;
            $month = $date->month;
            
            if ($month >= 4) {
                $financialYear = $year;
            } else {
                $financialYear = $year - 1;
            }

            // Generate DC number with financial year format (e.g., 2526 for 2025-26)
            $dcNumber = $this->generateDcNumber($financialYear);

            // Get selected consumption data
            $selectedData = DB::table('detail_item_consumption as dic')
                ->leftJoin('details_purchase_invoice as dpi', 'dic.purchase_invoice_id', '=', 'dpi.id')
                ->leftJoin('total_invoice as ti', 'dpi.total_invoice_id', '=', 'ti.id')
                ->select(
                    'dic.id',
                    'dic.company_name',
                    'dic.project_name',
                    'dic.project_no',
                    'dic.quantity',
                    'dic.description',
                    'dic.rate',
                    'dic.cgst',
                    'dic.sgst',
                    'dic.igst',
                    'dic.amount',
                    'dic.total',
                    'dic.date',
                    'dic.delivery_challan',
                    'dic.hsn_code',
                    'dic.denom',
                    'dic.project_expense',
                    'ti.invoice_no',
                    'ti.invoice_date',
                    'ti.company_name_gst'
                )
                ->whereIn('dic.id', $selectedItems)
                ->get();

            // Calculate totals
            $grandAmount = $selectedData->sum('amount');
            $grandCgst = $selectedData->sum('cgst');
            $grandSgst = $selectedData->sum('sgst');
            $grandIgst = $selectedData->sum('igst');
            $grandTotal = $selectedData->sum('total');

            // Start database transaction
            DB::beginTransaction();

            // Create total_dc record
            $totalDc = TotalDc::create([
                'dc_number' => $dcNumber,
                'grand_igst' => $grandIgst,
                'grand_cgst' => $grandCgst,
                'grand_sgst' => $grandSgst,
                'grand_amount' => $grandAmount,
                'grand_total' => $grandTotal,
                'created_date' => $date,
                'created_by' => Auth::check() ? Auth::user()->id : 1
            ]);

            // Get delivery address data if provided
            $deliveryAddress = $request->input('delivery_address');
            $deliveryAddressId = $request->input('delivery_address_id');

            // Create detail_dc records and update dc_status
            foreach ($selectedData as $item) {
                DetailDc::create([
                    'total_dc_id' => $totalDc->id,
                    'dc_number' => $dcNumber,
                    'company_name' => $item->company_name,
                    'item_description' => $item->description,
                    'hsn_code' => $item->hsn_code,
                    'denom' => $item->denom,
                    'rate' => $item->rate,
                    'quantity' => $item->quantity,
                    'amount' => $item->amount,
                    'cgst' => $item->cgst,
                    'sgst' => $item->sgst,
                    'igst' => $item->igst,
                    'total' => $item->total,
                    'delivery_address' => $deliveryAddress,
                    'delivery_address_id' => $deliveryAddressId,
                    'created_date' => $date,
                    'created_by' => Auth::check() ? Auth::user()->id : 1
                ]);

                // Update dc_status to 1 in detail_item_consumption table
                DB::table('detail_item_consumption')
                    ->where('id', $item->id)
                    ->update(['dc_status' => 1]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'DC created successfully.',
                'dc_number' => $dcNumber,
                'redirect_url' => route('purchase.dc.created', $totalDc->id)
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error creating DC: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error creating DC: ' . $e->getMessage()
            ]);
        }
    }

    // Generate DC number based on financial year
    private function generateDcNumber($financialYear)
    {
        // Convert financial year to short format (e.g., 2025 -> 2526)
        $shortFinancialYear = substr($financialYear, 2) . substr($financialYear + 1, 2);
        
        // Get the last DC number for this financial year
        $lastDc = TotalDc::where('dc_number', 'like', 'DEE' . $shortFinancialYear . '-%')
            ->orderByRaw('CAST(SUBSTRING(dc_number, LOCATE("-", dc_number) + 1) AS UNSIGNED) DESC')
            ->first();

        Log::info('Last DC found: ' . ($lastDc ? $lastDc->dc_number : 'None'));

        if ($lastDc) {
            // Extract the number part after the hyphen and increment
            $dcNumberParts = explode('-', $lastDc->dc_number);
            $lastNumber = (int) end($dcNumberParts);
            $newNumber = $lastNumber + 1;
            
            Log::info('DC Number parts: ' . json_encode($dcNumberParts));
            Log::info('Last number: ' . $lastNumber . ', New number: ' . $newNumber);
        } else {
            // First DC for this financial year
            $newNumber = 1;
            Log::info('No existing DC found, starting with: ' . $newNumber);
        }

        $newDcNumber = 'DEE' . $shortFinancialYear . '-' . $newNumber;
        Log::info('Generated DC Number: ' . $newDcNumber);
        
        return $newDcNumber;
    }

    // Show created DC
    public function created($id)
    {
        $totalDc = TotalDc::with('detailDcs')->findOrFail($id);
        
        return view('purchase.purchase_created_dc', compact('totalDc'));
    }

    // Print created DC
    public function print($id)
    {
        $totalDc = TotalDc::with('detailDcs')->findOrFail($id);
        
        // Get company details
        $yourCompany = CompanyGst::find(1);
        
        // Get unique company names from detail DCs
        $companyNames = $totalDc->detailDcs->pluck('company_name')->unique();
        
        // Get company details for each company
        $companyDetails = CompanyGst::whereIn('company_name', $companyNames)->get()->keyBy('company_name');
        
        // Group detail DCs by company
        $groupedData = $totalDc->detailDcs->groupBy('company_name');
        
        return view('purchase.purchase_dc_print', compact('totalDc', 'groupedData', 'yourCompany', 'companyDetails'));
    }

    // Show all created DCs for current financial year
    public function totalCreated(Request $request)
    {
        // Calculate current financial year
        $currentDate = now();
        $currentMonth = $currentDate->month;
        $currentYear = $currentDate->year;
        
        if ($currentMonth >= 4) {
            $currentFinancialYear = $currentYear;
        } else {
            $currentFinancialYear = $currentYear - 1;
        }

        // Get selected financial year from request or use current
        $selectedFinancialYear = $request->input('financial_year', $currentFinancialYear);
        
        // Convert selected financial year to short format for DC number search
        $shortFinancialYear = substr($selectedFinancialYear, 2) . substr($selectedFinancialYear + 1, 2);
        
        // Get all DCs for selected financial year
        $totalDcs = TotalDc::with('detailDcs')
            ->where('dc_number', 'like', 'DEE' . $shortFinancialYear . '-%')
            ->orderBy('dc_number', 'desc')
            ->get();

        // Get available financial years from existing DCs
        $availableFinancialYears = TotalDc::selectRaw("DISTINCT CASE
            WHEN SUBSTRING(dc_number, 4, 2) = SUBSTRING(dc_number, 6, 2) THEN CONCAT('20', SUBSTRING(dc_number, 4, 2))
            ELSE CONCAT('20', SUBSTRING(dc_number, 4, 2))
        END as financial_year")
        ->orderBy('financial_year', 'desc')
        ->pluck('financial_year')
        ->map(function($year) {
            return (int)$year;
        })
        ->unique()
        ->sort()
        ->values();

        // If no DCs exist, add current financial year
        if ($availableFinancialYears->isEmpty()) {
            $availableFinancialYears = collect([$currentFinancialYear]);
        }

        return view('purchase.total_created_dc', compact('totalDcs', 'currentFinancialYear', 'selectedFinancialYear', 'availableFinancialYears'));
    }

    // Upload file for DC
    public function uploadFile(Request $request, $id)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240' // 10MB max
            ]);

            $totalDc = TotalDc::findOrFail($id);

            // Delete existing file if any
            if ($totalDc->file_name && Storage::disk('public')->exists('dc/' . $totalDc->file_name)) {
                Storage::disk('public')->delete('dc/' . $totalDc->file_name);
            }

            // Store the file
            $file = $request->file('file');
            $fileName = 'DC_' . $totalDc->dc_number . '_' . time() . '.' . $file->getClientOriginalExtension();
            
            $file->storeAs('dc', $fileName, 'public');

            // Update the database
            $totalDc->update(['file_name' => $fileName]);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully.',
                'file_name' => $fileName
            ]);

        } catch (\Exception $e) {
            Log::error('Error uploading file: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file: ' . $e->getMessage()
            ], 500);
        }
    }
}
