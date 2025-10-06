<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PaymentMode;
use App\Models\BankForm;
use Illuminate\Support\Facades\Auth;

class PurchaseTotalController extends Controller
{
    // Show invoices
    public function index()
    {
        $financialYears = DB::table('total_invoice')
            ->selectRaw("DISTINCT CASE
                WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)
                WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))
            END as FYYear")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');

        $companies = DB::table('total_invoice')
            ->select('company_name_gst')
            ->distinct()
            ->get();

        // Calculate current financial year
        $currentDate = now();
        $currentMonth = $currentDate->month;
        $currentYear = $currentDate->year;
        
        if ($currentMonth >= 4) {
            $currentFinancialYear = $currentYear . '-' . ($currentYear + 1);
        } else {
            $currentFinancialYear = ($currentYear - 1) . '-' . $currentYear;
        }

        // Filter invoices by current financial year by default
        $invoices = DB::table('total_invoice')
            ->whereRaw("CASE
                WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)
                WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))
            END = ?", [$currentFinancialYear])
            ->orderBy('id', 'desc')
            ->get();

        // Get payment modes for the payment modal
        $paymentModes = PaymentMode::all();

        return view('purchase.purchase_total_invoice', compact('financialYears','companies','invoices','currentFinancialYear','paymentModes'));
    }

    // Filter invoices
    public function filter(Request $request)
    {
        $query = DB::table('total_invoice')->whereRaw('1=1');

        if ($request->company_name_gst) {
            $query->where('company_name_gst', $request->company_name_gst);
        }
        if ($request->invoice_no) {
            $query->where('invoice_no', $request->invoice_no);
        }
        if ($request->invoice_date1) {
            $query->whereDate('invoice_date', '>=', $request->invoice_date1);
        }
        if ($request->invoice_date2) {
            $query->whereDate('invoice_date', '<=', $request->invoice_date2);
        }
        if ($request->financial_year) {
            $query->where('financial_year', $request->financial_year);
        }
        if ($request->invoice_month) {
            $month = date('m', strtotime($request->invoice_month));
            $query->whereRaw("MONTH(invoice_date) = ?", [$month]);
        }

        $invoices = $query->orderBy('id', 'desc')->get();

        // Reload filters
        $financialYears = DB::table('total_invoice')
            ->selectRaw("DISTINCT CASE
                WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)
                WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))
            END as FYYear")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');

        $companies = DB::table('total_invoice')
            ->select('company_name_gst')
            ->distinct()
            ->get();

        // Calculate current financial year
        $currentDate = now();
        $currentMonth = $currentDate->month;
        $currentYear = $currentDate->year;
        
        if ($currentMonth >= 4) {
            $currentFinancialYear = $currentYear . '-' . ($currentYear + 1);
        } else {
            $currentFinancialYear = ($currentYear - 1) . '-' . $currentYear;
        }

        // Get payment modes for the payment modal
        $paymentModes = PaymentMode::all();

        return view('purchase.purchase_total_invoice', compact('financialYears','companies','invoices','currentFinancialYear','paymentModes'));
    }

    // Edit invoice
    public function edit($id)
    {
        $invoice = DB::table('total_invoice')->find($id);
        return view('purchase.purchase_total_edit', compact('invoice'));
    }

    // Get purchase details for a specific invoice
    public function getPurchaseDetails($id)
    {
        try {
            // First, let's check if the total_invoice exists
            $totalInvoice = DB::table('total_invoice')->find($id);
            
            if (!$totalInvoice) {
                return response()->json(['error' => 'Invoice not found'], 404);
            }

            // Get purchase details for this invoice
            $purchaseDetails = DB::table('details_purchase_invoice')
                ->where('total_invoice_id', $id)
                ->get();

            // Log for debugging
            Log::info('Purchase details query', [
                'total_invoice_id' => $id,
                'count' => $purchaseDetails->count(),
                'data' => $purchaseDetails->toArray()
            ]);

            return response()->json($purchaseDetails);
            
        } catch (\Exception $e) {
            Log::error('Error fetching purchase details', [
                'id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json(['error' => 'Failed to fetch purchase details'], 500);
        }
    }

    // Store payment
    public function storePayment(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required|exists:total_invoice,id',
                'payment_date' => 'required|date',
                'payment_mode' => 'required|string',
                'account_holder' => 'required|string',
                'amount' => 'required|numeric|min:0.01',
                'refrence_no' => 'nullable|string',
                'remarks' => 'nullable|string',
                'upload' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
            ]);

            // Get account holder name
            $accountNumber = BankForm::where('account_holder', $request->account_holder)->first();
            $NewAccountNumber = $accountNumber ? $accountNumber->account_no : 'Unknown';

            // Handle file upload
            $photoPath = null;
            if ($request->hasFile('upload')) {
                $file = $request->file('upload');
                $photoPath = $file->store('payment_documents', 'public');
            }

            // Get current invoice details to calculate status
            $invoice = DB::table('total_invoice')->find($request->item_id);
            if (!$invoice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invoice not found'
                ], 404);
            }

            // Calculate new total paid amount
            $currentPaidAmount = $invoice->pay_amount ?? 0;
            $newPaidAmount = $currentPaidAmount + $request->amount;
            $totalAmount = $invoice->total_amount;

            // Determine status: 1 if fully paid, 0 if partially paid
            $status = ($newPaidAmount >= $totalAmount) ? 1 : 0;

            // Create transaction using direct DB query
            $transactionId = DB::table('transactions')->insertGetId([
                'payment_date' => $request->payment_date,
                'payment_mode' => $request->payment_mode,
                'account_holder' => $request->account_holder,
                'account_no' => $NewAccountNumber,
                'amount' => $request->amount,
                'refrence_no' => $request->refrence_no,
                'remarks' => $request->remarks,
                'photo' => $photoPath,
                'item_id' => $request->item_id,
                'transaction_date' => now(),
                'status' => $status,
                'created_by' => Auth::check() ? Auth::id() : 0
            ]);

            // Update total_invoice pay_amount
            DB::table('total_invoice')
                ->where('id', $request->item_id)
                ->increment('pay_amount', $request->amount);

            return response()->json([
                'success' => true,
                'message' => 'Payment recorded successfully!',
                'transaction_id' => $transactionId
            ]);

        } catch (\Exception $e) {
            Log::error('Error storing payment', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to record payment. Please try again.'
            ], 500);
        }
    }

    // Get payment details for an invoice
    public function getPaymentDetails($id)
    {
        try {
            $payments = DB::table('transactions')
                ->where('item_id', $id)
                ->orderBy('payment_date', 'desc')
                ->get();

            // Get invoice details for status calculation
            $invoice = DB::table('total_invoice')->find($id);
            
            if (!$invoice) {
                return response()->json(['error' => 'Invoice not found'], 404);
            }

            return response()->json([
                'payments' => $payments,
                'invoice' => [
                    'total_amount' => $invoice->total_amount,
                    'pay_amount' => $invoice->pay_amount ?? 0
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching payment details', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Failed to fetch payment details'], 500);
        }
    }

    // Get account holders based on payment mode
    public function getAccountHolders(Request $request)
    {
        try {
            $paymentMode = $request->get('payment_mode');
            
            // For now, return all bank accounts
            // You can modify this logic based on your business requirements
            $accounts = BankForm::select('account_no', 'account_holder', 'bank_name')
                ->get();

            return response()->json($accounts);

        } catch (\Exception $e) {
            Log::error('Error fetching account holders', [
                'error' => $e->getMessage()
            ]);

            return response()->json(['error' => 'Failed to fetch account holders'], 500);
        }
    }
}
