<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AddProject;
use App\Models\CompanyGst;
use App\Models\SubGst;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AddProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Check if user has permission to view projects
        if (!$user->hasPermission('view_projects')) {
            abort(403, 'Unauthorized access. You do not have permission to view projects.');
        }
        
        // Get all projects (no location filtering needed)
        $projects = AddProject::orderBy('id', 'desc')->get();
        
        return view('company.add_project', compact('projects'));
    }

    

    public function destroy($id)
    {
        $user = Auth::user();
        
        // Check if user has permission to delete projects
        if (!$user->hasPermission('delete_projects')) {
            abort(403, 'Unauthorized access. You do not have permission to delete projects.');
        }
        
        AddProject::findOrFail($id)->delete();
        return back()->with('success', 'Project deleted successfully.');
    }


    public function store(Request $request)
{
    $user = Auth::user();
    
    // Check if user has permission to create projects
    if (!$user->hasPermission('create_projects')) {
        abort(403, 'Unauthorized access. You do not have permission to create projects.');
    }
    
    // Step 1: Validate form inputs (excluding project_no since it will be auto-generated)
    $request->validate([
        'company_name' => 'required',
        'gst_number' => 'required',
        'department' => 'required',
        'officer_name' => 'required',
        'project_name' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date',
        'value' => 'required|numeric',
        'select_date' => 'required|date',  // Used to determine financial year
        'file_name' => 'nullable|file|mimes:pdf,doc,docx,xlsx,jpg,jpeg,png|max:2048',
    ]);

    // Step 2: Parse the select_date
    $date = Carbon::parse($request->select_date);

    // Step 3: Determine financial year start and end (e.g. 2025-2026)
    $fy_start = $date->month < 4 ? $date->year - 1 : $date->year;
    $fy_end = $fy_start + 1;
    $financial_year = $fy_start . '-' . $fy_end;

    // Step 4: Create short code for project_no (e.g. 2526)
    $fy_code = substr($fy_start, -2) . substr($fy_end, -2);

    // Step 5: Find last project_no for this financial year
    $latest = AddProject::where('project_no', 'like', "PN{$fy_code}-%")
        ->orderByDesc('id')
        ->first();

    // Step 6: Determine next project number
    $next_number = 1;
    if ($latest) {
        $last_no_part = (int) substr($latest->project_no, strpos($latest->project_no, '-') + 1);
        $next_number = $last_no_part + 1;
    }

    // Step 7: Generate project_no like PN2526-1
    $project_no = "PN{$fy_code}-{$next_number}";

    $fileName = null;
    if ($request->hasFile('file_name')) {
        $file = $request->file('file_name');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/projects'), $fileName);
    }

    // Step 8: Store the project in the database
    $project = AddProject::create([
        'client' => $request->company_name,
        'gst' => $request->gst_number,
        'department' => $request->department,
        'officer_name' => $request->officer_name,
        'department_name' => $request->department . ' - ' . $request->officer_name,
        'project_no' => $project_no,
        'project_name' => $request->project_name,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
        'value' => $request->value,
        'select_date' => $request->select_date,
        'financial_year' => $financial_year,
        'created_by' => Auth::user()->id,
        'file_name' => $fileName,
    ]);
    
    // Insert into total_item_consumption table
    \App\Models\TotalItemConsumption::create([
        'company_name' => $request->company_name,
        'gst_number' => $request->gst_number,
        'project_name' => $request->project_name,
        'project_no' => $project_no,
        'add_project_id' => $project->id,
    ]);

    // Step 9: Redirect back with success message
    return redirect()->back()->with('success', 'Project Added Successfully! Project No: ' . $project_no);
}

    public function autocompleteCompany(Request $request)
{
    $search = $request->query('term');

    $results = CompanyGst::where('company_name', 'LIKE', "%{$search}%")
        ->orWhere('gst_number', 'LIKE', "%{$search}%")
        ->get()
        ->map(function ($company) {
            return [
                'label' => $company->company_name . ' - ' . $company->gst_number,
                'value' => $company->company_name,
                'gst' => $company->gst_number,
            ];
        });

    return response()->json($results);
}

    /**
     * Return projects for a selected company (used by expense/project selection)
     */
    public function projectsByCompany(Request $request)
{
    $company = $request->query('company_name');

    if (!$company) {
        return response()->json([]);
    }

    $projects = AddProject::where('client', 'LIKE', "%{$company}%")
        ->orderBy('project_name')
        ->get(['project_name', 'project_no', 'gst'])
        ->map(function ($proj) {
            return [
                'project_name' => $proj->project_name,
                'project_no'   => $proj->project_no,
                'gst'          => $proj->gst,
            ];
        })
        ->unique('project_no')
        ->values()
        ->all();

    return response()->json($projects);
}


public function getDepartmentOfficers(Request $request)
{
    if (!$request->has('company_name') || !$request->has('gst_number')) {
        return response()->json([], 400); // Bad request
    }

    $companyName = $request->company_name;
    $gstNumber = $request->gst_number;

    $data = SubGst::where('company_name', $companyName)
        ->where('gst_number', $gstNumber)
        ->where('status', 1)
        ->get()
        ->map(function ($item) {
            return [
                'department' => $item->department,
                'officer_name' => $item->officer_name,
            ];
        });

    return response()->json($data);
}


}

