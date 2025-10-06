<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\SubGst;
use App\Models\CompanyGst;
use App\Models\Department;

class SubGstController extends Controller
{
    public function index()
    {
        $subGsts = SubGst::latest()->get();
        $departments = Department::orderBy('department_name')->get();
        return view('company.sub_gst', compact('subGsts', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'department' => 'required',
            'officer_name' => 'required',
            'mobile_no' => 'required',
            'remarks' => 'required',
        ]);

        $gst = CompanyGst::where('company_name', $request->company_name)->first();

        SubGst::create([
            'company_name' => $request->company_name,
            'department' => $request->department,
            'officer_name' => $request->officer_name,
            'mobile_no' => $request->mobile_no,
            'remarks' => $request->remarks,
            'gst_number' => $gst?->gst_number, // Fill from company_gst
            'created_by' => auth()->id(), // Get current logged-in user ID
        ]);

        return redirect()->back()->with('success', 'Sub GST saved successfully!');
    }

    public function toggleStatus(Request $request)
    {
        $item = SubGst::find($request->id);
        if ($item) {
            $item->status = $request->status;
            $item->save();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    public function delete($id)
    {
        SubGst::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Deleted successfully!');
    }

    public function fetchCompanies()
    {
        return response()->json(
            CompanyGst::pluck('company_name')
        );
    }
}
