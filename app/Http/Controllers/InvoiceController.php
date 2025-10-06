<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\CompanyGst;
use App\Models\CompanyMain;
use App\Models\AddProject;
use App\Models\PaymentMode;
use App\Models\InvoicePaymentDetail;
use App\Models\TotalSellInvoice;
use App\Models\AmountType;
use App\Models\TotalQuotation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class InvoiceController extends Controller
{
    public function create(Request $request)
    {
        // Get project_no from the request
        $project_no = $request->get('project_no');
        
        if (!$project_no) {
            return redirect()->back()->with('error', 'Project number is required');
        }
        
        // Build the query
        $query = DB::table('detail_item_consumption')
            ->where('project_no', $project_no);

        // Apply filters if they exist
        if ($request->filled('company_name_gst')) {
            $query->where('company_name_gst', $request->company_name_gst);
        }
        
        if ($request->filled('quotation_no')) {
            $query->where('quotation_no', $request->quotation_no);
        }
        
        if ($request->filled('item_type')) {
            if ($request->item_type == 'additional') {
                $query->where('additional', 1);
            } elseif ($request->item_type == 'include') {
                $query->where('include', 1);
            }
        }
        
        // Fetch the items
        $items = $query->get();
            
        // Pass project_no instead of project_name
        return view('invoice.create_invoice', compact('items', 'project_no'));
    }

    public function draft(Request $request)
    {
        // Selected rows come from JSON string in query
        $selectedRows = json_decode($request->get('selectedRows'), true);

        if (!$selectedRows || !is_array($selectedRows)) {
            return redirect()->back()->with('error', 'Invalid data passed');
        }

        $items = [];
        $amount = 0;
        $gstAmount = 0;
        $arrayOfObjects = [];

        foreach ($selectedRows as $row) {
            $id = $row['id'];
            $quantity = (int) $row['quantity'];
        
            $item = DB::table('detail_item_consumption')->where('id', $id)->first();
            if (!$item) continue;
        
            // Step 1: Get company gst_number from company_gst table
            $companyData = CompanyGst::where('company_name', $item->company_name)->first();
            $gstNumber = $companyData->gst_number ?? null;
        
            // Default GST % = from HSN (e.g. "8409-18")
            $hsn = $item->hsn_code;
            $parts = explode('-', $hsn);
            $gstPercentage = $parts[1] ?? 0;
        
            // Step 2: Identify state code from gst_number
            $stateCode = $gstNumber ? substr($gstNumber, 0, 2) : null;
        
            $igst = $cgst = $sgst = 0;
            if ($stateCode === '37') {
                // Intra-state → CGST + SGST
                $cgst = (($gstPercentage / 100) * ($item->rate * $quantity)) / 2;
                $sgst = $cgst;
            } else {
                // Inter-state → IGST
                $igst = ($gstPercentage / 100) * ($item->rate * $quantity);
            }
        
            $itemData = [
                'id'        => $item->id,
                'description' => $item->description,
                'denom'     => $item->denom,
                'quantity'  => $quantity,
                'rate'      => $item->rate,
                'amount'    => $item->rate * $quantity,
                'hsn'       => $hsn,
                'igst'      => $igst,
                'cgst'      => $cgst,
                'sgst'      => $sgst,
                'gst_number'=> $gstNumber, // extra info if you want to show in draft
            ];
        
            $items[] = $itemData;
            $amount += $itemData['amount'];
            $gstAmount += $igst + $cgst + $sgst;
            $arrayOfObjects[] = [
                'hsn'  => $hsn,
                'igst' => $igst,
                'cgst' => $cgst,
                'sgst' => $sgst
            ];
        }
        

        $totalAmount = $amount + $gstAmount;

        // Prepare HSN/GST summary expected by the view
        $hsnGstDetails = $arrayOfObjects;
        $totalGst = $gstAmount;

        // Example: company info
        $firstItem = DB::table('detail_item_consumption')->find($selectedRows[0]['id']);
        $companyName = $firstItem->company_name;
        $companyData = CompanyGst::where('company_name', $companyName)->first();
        $company_id = $companyData->id;
        $gst_value = $companyData->gst_number;
        $gst_code = substr($gst_value, 0, 2);

        // Fetch gst_type from total_quotations table using quotation_no and project_no
        $gst_type = null;
        if (!empty($firstItem->quotation_no) && !empty($firstItem->project_no)) {
            $quotationRecord = DB::table('total_quotations')
                ->where('quotation_no', $firstItem->quotation_no)
                ->where('project_no', $firstItem->project_no)
                ->first();
            
            if ($quotationRecord) {
                $gst_type = $quotationRecord->gst_type;
            }
        }

        // $department_name = '';
        $projectRecord = AddProject::where('client', $companyName)
            // ->where('project_name', $firstItem->project_name)
            ->where('project_no', $firstItem->project_no)
            ->first();

        if ($projectRecord) {
            $department_name = $projectRecord->officer_name;
            $project_name = $projectRecord->project_name;
        }
        
        // Build global_data array expected by the view
        $global_data = CompanyGst::with('companyMain')->where('id', 1)->first();

        // Convert amount to words (using controller helper)
        $amountInWords = $this->convertNumberToWord($totalAmount);

        return view('invoice.draft', compact(
            'items',
            'amount',
            'gstAmount',
            'totalAmount',
            'arrayOfObjects',
            'hsnGstDetails',
            'totalGst',
            'companyData',
            'firstItem',
            'global_data',
            'amountInWords',
            'department_name',
            'project_name',
            'gst_code',
            'gst_type'
        ));
    }

    // Save invoice into DB
    public function generateInvoiceNo($invoiceDate)
{
    // Financial year calculation (Apr-Mar)
    $year = date('Y', strtotime($invoiceDate));
    $month = date('m', strtotime($invoiceDate));

    if ($month >= 4) {
        $fy = substr($year, -2) . substr($year + 1, -2); // e.g. 2025 -> 2526
    } else {
        $fy = substr($year - 1, -2) . substr($year, -2); // e.g. Jan 2025 -> 2425
    }

    // Get last invoice for this FY
    $lastInvoice = DB::table('invoices')
        ->where('invoice_no', 'like', 'DEE' . $fy . '%')
        ->orderBy('invoice_no', 'desc')
        ->first();

    if ($lastInvoice) {
        $lastSeq = (int) substr($lastInvoice->invoice_no, -3);
        $nextSeq = str_pad($lastSeq + 1, 3, '0', STR_PAD_LEFT);
    } else {
        $nextSeq = '001';
    }

    return 'DEE' . $fy . $nextSeq;
}

public function storeDraft(Request $request)
{
    $items = $request->input('items'); // expected array

    if (!is_array($items) || count($items) === 0) {
        return response()->json(['status' => 'error', 'message' => 'Invalid or empty items array.']);
    }

    // Top-level fields (may be provided or present inside first item)
    $top_invoice_date = $request->input('invoice_date');
    $top_company_name = $request->input('company_name') ?? $request->input('companyName');
    $top_quotation_no = $request->input('quotation_no') ?? $request->input('quotationNo');
    $top_project_no = $request->input('project_no') ?? $request->input('projectNo');

    // Top-level address fallback
    $top_address = $request->input('address');
    $top_address2 = $request->input('address2');
    $kind_attention = $request->input('kind_attn');
    $projectName = $request->input('project_name');

    // Use first item for defaults if top-level not provided
    $firstItem = $items[0];

    $companyName = $top_company_name ?? ($firstItem['companyName'] ?? null);
    $invoice_date = $top_invoice_date ?? ($firstItem['invoice_date'] ?? date('Y-m-d'));
    $quotation_no = $top_quotation_no ?? ($firstItem['quotation_no'] ?? null);
    $project_no = $top_project_no ?? ($firstItem['project_no'] ?? null);

    // Fetch gst_type from total_quotations table using quotation_no and project_no
    $gst_type = null;
    $gst_number = null;
    if (!empty($quotation_no) && !empty($project_no)) {
        $quotationRecord = DB::table('total_quotations')
            ->where('quotation_no', $quotation_no)
            ->where('project_no', $project_no)
            ->first();
        
        if ($quotationRecord) {
            $gst_type = $quotationRecord->gst_type;
            $gst_number = $quotationRecord->gst_number;
        }
    }

    // Financial year calculation
    $invoiceYear = date('Y', strtotime($invoice_date));
    $invoiceMonth = date('F', strtotime($invoice_date));
    $fy_start = (strtotime($invoice_date) < strtotime("$invoiceYear-04-01")) ? $invoiceYear - 1 : $invoiceYear;
    $fy_end = $fy_start + 1;
    $financial_year = $fy_start . '-' . $fy_end;

    // Generate invoice number like DEE2526101
    $prefix = 'DEE';
    $fy_short = substr((string)$fy_start, -2) . substr((string)$fy_end, -2); // e.g. 25 + 26 => 2526

    // Determine sequence number for this financial year
    $lastInvoice = DB::table('total_sell_invoice')
        ->where('financial_year', $financial_year)
        ->where('invoice_no', 'like', $prefix . $fy_short . '%')
        ->orderByDesc('id')
        ->first();

    if ($lastInvoice && !empty($lastInvoice->invoice_no)) {
        // extract trailing numeric part
        $lastInvoiceNo = $lastInvoice->invoice_no;
        $seqPart = substr($lastInvoiceNo, strlen($prefix . $fy_short)); // numeric part
        $lastSeq = intval($seqPart);
        $nextSeq = $lastSeq + 1;
    } else {
        // start at 101 as in your old code
        $nextSeq = 101;
    }

    $invoice_no = $prefix . $fy_short . $nextSeq;

    // Totals
    $totalInserted = 0;
    $total_igst = 0.0;
    $total_cgst = 0.0;
    $total_sgst = 0.0;
    $new_amount = 0.0;
    $new_gst = 0.0;

    DB::beginTransaction();

    try {
        foreach ($items as $item) {
            // Normalize fields with fallbacks
            $itemCompany = $item['companyName'] ?? $companyName;
            $address = $item['address'] ?? $top_address ?? null;
            $address2 = $item['address2'] ?? $top_address2 ?? null;
            $kind_atten =  $kind_attention ?? null;
            $subject = $projectName ?? null;
            $item_invoice_date = $item['invoice_date'] ?? $invoice_date;
            $description = $item['description'] ?? null;
            $denom = $item['denom'] ?? null;
            $quantity = isset($item['quantity']) ? (int)$item['quantity'] : 0;
            $unitPrice = isset($item['unitPrice']) ? (float)$item['unitPrice'] : (isset($item['rate']) ? (float)$item['rate'] : 0.0);
            $igst = isset($item['igst']) ? (float)$item['igst'] : 0.0;
            $cgst = isset($item['cgst']) ? (float)$item['cgst'] : 0.0;
            $sgst = isset($item['sgst']) ? (float)$item['sgst'] : 0.0;
            $amount = isset($item['amount']) ? (float)$item['amount'] : ($unitPrice * $quantity);
            $new_total_amount = $item['new_total_amount'] ?? ($amount + $igst + $cgst + $sgst); // note: fixed variable below
            // note: above line had a typo (ig st) — fix below:

            // compute row total (ensure numeric)
            $row_total = $item['new_total_amount'] ?? ($amount + $igst + $cgst + $sgst);

            $hsn = $item['hsn'] ?? null;
            $gst_code = $item['gst_code'] ?? null;
            $purchase_id = $item['id'] ?? null;

            // Insert into details_sell_invoice
            DB::table('details_sell_invoice')->insert([
                'client_name'     => $itemCompany,
                'address'         => $address,
                'address2'        => $address2,
                'kind_atten'      => $kind_atten,
                'invoice_no'      => $invoice_no,
                'invoice_date'    => $item_invoice_date,
                'item_description'=> $description,
                'denom'           => $denom,
                'quantity'        => $quantity,
                'unit_price'      => $unitPrice,
                'igst'            => $igst,
                'cgst'            => $cgst,
                'sgst'            => $sgst,
                'total'           => $row_total,
                'hsn_gst'         => $hsn,
                'gst_code'        => $gst_code,
                'purchase_id'     => $purchase_id,
                'subject'         => $subject ?? null,
                'quotation_no'    => $quotation_no,
                'project_no'      => $project_no,
                'gst_type'        => $gst_type,
                'gst_number'      => $gst_number,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            $totalInserted++;

            // Update detail_item_consumption created_invoice_qty exactly as before
            if ($purchase_id) {
                DB::table('detail_item_consumption')
                    ->where('id', $purchase_id)
                    ->update([
                        'created_invoice_qty' => DB::raw('COALESCE(created_invoice_qty,0) + ' . (int)$quantity)
                    ]);
            }

            // accumulate totals
            $total_igst += $igst;
            $total_cgst += $cgst;
            $total_sgst += $sgst;
            $new_amount += $amount;
            $new_gst += ($igst + $cgst + $sgst);        
        }

        $new_total_amount = $new_amount + $new_gst;

        // Insert summary into total_sell_invoice
        DB::table('total_sell_invoice')->insert([
            'company_name' => $companyName,
            'invoice_no'   => $invoice_no,
            'invoice_date' => $invoice_date,
            'amount'       => $new_amount,
            'gst_amount'   => $new_gst,
            'total_amount' => $new_total_amount,
            'created_by'   => Auth::id() ?? 0,
            'created_date' => now(),
            'financial_year' => $financial_year,
            'invoice_month'  => $invoiceMonth,
            'total_igst'   => $total_igst,
            'total_cgst'   => $total_cgst,
            'total_sgst'   => $total_sgst,
            'gstr_financial_year' => null, // if needed
            'gstr_quarter' => null, // compute if you need
            'quotation_no' => $quotation_no,
            'project_no'   => $project_no,
            'gst_type'     => $gst_type,
            'gst_number'   => $gst_number,
            'updated_at'   => now(),
        ]);

        DB::commit();

        return response()->json([
            'status' => 'success',
            'message' => 'Invoice created successfully',
            'invoice_no' => $invoice_no,
            'totalInserted' => $totalInserted,
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        // Log error if desired: \Log::error($e->getMessage());
        return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

    /**
     * Convert a number to words (Rupees ... Only)
     * Copied from the blade helper to make it available in controller.
     */
    private function convertNumberToWord($number)
    {
        $no = round($number);
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            '0' => '', '1' => 'One', '2' => 'Two', '3' => 'Three', '4' => 'Four', '5' => 'Five',
            '6' => 'Six', '7' => 'Seven', '8' => 'Eight', '9' => 'Nine', '10' => 'Ten',
            '11' => 'Eleven', '12' => 'Twelve', '13' => 'Thirteen', '14' => 'Fourteen',
            '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen', '18' => 'Eighteen',
            '19' => 'Nineteen', '20' => 'Twenty', '30' => 'Thirty', '40' => 'Forty',
            '50' => 'Fifty', '60' => 'Sixty', '70' => 'Seventy', '80' => 'Eighty', '90' => 'Ninety'
        );
        $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');

        while ($i < $digits_1) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
                $str[] = ($number < 21) ? $words[$number] . " " . $digits[$counter] . $plural . " " . $hundred :
                    $words[floor($number / 10) * 10] . " " . $words[$number % 10] . " " . $digits[$counter] . $plural . " " . $hundred;
            } else $str[] = null;
        }
        
        $str = array_reverse($str);
        $result = implode('', $str);
        
        return "Rupees " . $result . "Only";
    }

    public function index(Request $request)
    {
        // Get current financial year
        $currentYear = date('Y');
        $currentMonth = date('n');
        $currentFinancialYear = ($currentMonth >= 4) ? $currentYear . '-' . ($currentYear + 1) : ($currentYear - 1) . '-' . $currentYear;
        
        // Get financial years from database based on invoice_date
        $financialYearsFromDB = DB::table('total_sell_invoice')
            ->select(DB::raw('
                CASE 
                    WHEN MONTH(invoice_date) >= 4 THEN CONCAT(YEAR(invoice_date), "-", YEAR(invoice_date) + 1)
                    ELSE CONCAT(YEAR(invoice_date) - 1, "-", YEAR(invoice_date))
                END as financial_year
            '))
            ->distinct()
            ->orderBy('financial_year', 'desc')
            ->pluck('financial_year')
            ->toArray();
        
        // If no data exists, use current financial year
        $financialYears = !empty($financialYearsFromDB) ? $financialYearsFromDB : [$currentFinancialYear];

        // Use query builder (don't call ->get() until after applying filters)
        $query = DB::table('total_sell_invoice');

        // Financial year filter
        $selectedFinancialYear = $request->get('financial_year', $currentFinancialYear);
        if ($selectedFinancialYear) {
            $startYear = (int)substr($selectedFinancialYear, 0, 4);
            $endYear = $startYear + 1;
            $query->whereBetween('invoice_date', [
                $startYear . '-04-01',
                $endYear . '-03-31'
            ]);
        }

        // Date filter (if provided, override financial year filter)
        if ($request->filled('from_date')) {
            $query->whereDate('invoice_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('invoice_date', '<=', $request->to_date);
        }

        // Restrict by user (admins see all, others only their own)
        $user = Auth::user();
        if (!in_array($user->id, [1, 2])) {
            $query->where('created_by', $user->id);
        }

        // Fetch records
        $invoices = $query->orderBy('created_date', 'desc')->get();

        // Totals
        $totalAmount = $invoices->sum('amount');
        $totalGst    = $invoices->sum('gst_amount');
        $grandTotal  = $invoices->sum('total_amount');
        $totalPaid   = $invoices->sum('pay_amount');
        $totalDue    = $grandTotal - $totalPaid;

        // Get payment modes and amount types for the payment modal
        $paymentModes = PaymentMode::all();
        $amountTypes = AmountType::all();

        return view('invoice.invoice_show', compact('invoices', 'totalAmount', 'totalGst', 'grandTotal', 'totalPaid', 'totalDue', 'paymentModes', 'amountTypes', 'financialYears', 'currentFinancialYear', 'selectedFinancialYear'));
    }

    /**
     * Store payment for invoice
     */
    public function storePayment(Request $request)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'payment_mode' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'reference_no' => 'nullable|string',
            'remarks' => 'nullable|string',
            'item_id' => 'required|exists:total_sell_invoice,id',
            'project_no' => 'nullable|string',
            'tds_amount' => 'nullable|numeric|min:0',
            'other_amount' => 'nullable|numeric|min:0',
            'amount_type' => 'nullable|exists:amount_types,id',
            'upload' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            DB::beginTransaction();

            // Get invoice details
            $invoice = TotalSellInvoice::findOrFail($request->item_id);
            
            // Validate payment amount
            $totalPaid = $invoice->pay_amount ?? 0;
            $remainingAmount = $invoice->total_amount - $totalPaid;
            
            if ($request->amount > $remainingAmount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment amount cannot exceed remaining amount of ₹' . number_format($remainingAmount, 2)
                ]);
            }

            // Handle file upload
            $fileName = null;
            if ($request->hasFile('upload')) {
                $file = $request->file('upload');
                $fileName = date('YmdHis') . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/uploads/payments', $fileName);
            }

            // Create payment record
            $payment = InvoicePaymentDetail::create([
                'payment_date' => $request->payment_date,
                'payment_mode' => $request->payment_mode,
                'account_no' => $request->account_no,
                'amount' => $request->amount,
                'reference_no' => $request->reference_no,
                'remarks' => $request->remarks,
                'photo' => $fileName,
                'item_id' => $request->item_id,
                'created_by' => Auth::id(), // Store user ID instead of name
            'project_no' => $invoice->project_no, // Get project_no from invoice
            'tds_amount' => $request->tds_amount ?? 0,
            'other_amount' => $request->other_amount ?? 0,
            'amount_type' => $request->amount_type,
            ]);

            // Update invoice pay_amount
            $invoice->update([
                'pay_amount' => ($invoice->pay_amount ?? 0) + $request->amount
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment recorded successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to record payment: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get payment details for an invoice
     */
    public function getPaymentDetails($invoiceId)
    {
        try {
            $invoice = TotalSellInvoice::findOrFail($invoiceId);
            $payments = InvoicePaymentDetail::with('amountType')
                ->where('item_id', $invoiceId)
                ->orderBy('payment_date', 'desc')
                ->get();

            return response()->json([
                'payments' => $payments,
                'invoice' => $invoice
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch payment details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download payment file
     */
    public function downloadPaymentFile($filename)
    {
        try {
            $filePath = storage_path('app/public/uploads/payments/' . $filename);
            
            if (!file_exists($filePath)) {
                abort(404, 'File not found');
            }

            return response()->download($filePath);
        } catch (\Exception $e) {
            abort(404, 'File not found');
        }
    }

}
