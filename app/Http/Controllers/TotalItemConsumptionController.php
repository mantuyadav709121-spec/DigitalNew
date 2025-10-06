<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TotalItemConsumption;
use App\Models\TotalInvoice;
use App\Models\TotalQuotation;
use App\Models\Quotation;
use App\Models\AddProject;
use App\Models\CompanyGst;
use App\Models\SubGst;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;



class TotalItemConsumptionController extends Controller
{
    public function index(Request $request)
    {
        $financialYear = $request->get('financial_year'); // from dropdown

        $query = DB::table('total_item_consumption')->whereRaw('1=1');

        if (!empty($financialYear)) {
            // Filter using financial year calculated from created_at
            $query->whereRaw("
                CASE
                    WHEN MONTH(created_at) BETWEEN 4 AND 12 THEN CONCAT(YEAR(created_at), '-', YEAR(created_at) + 1)
                    WHEN MONTH(created_at) BETWEEN 1 AND 3 THEN CONCAT(YEAR(created_at) - 1, '-', YEAR(created_at))
                END = ?
            ", [$financialYear]);
        }

        $items = $query->orderByDesc('id')->get();

        // ✅ Generate financial year list from created_at column in same table
        $financialYears = DB::table('total_item_consumption')
            ->selectRaw("
                DISTINCT CASE
                    WHEN MONTH(created_at) BETWEEN 4 AND 12 THEN CONCAT(YEAR(created_at), '-', YEAR(created_at) + 1)
                    WHEN MONTH(created_at) BETWEEN 1 AND 3 THEN CONCAT(YEAR(created_at) - 1, '-', YEAR(created_at))
                END as FYYear
            ")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');

        return view('invoice.total_item_consumption', compact('items', 'financialYears', 'financialYear'));
    }
}