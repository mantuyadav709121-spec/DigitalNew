<?php

namespace App\Http\Controllers;

use App\Models\CompanyGst;
use App\Models\CompanyMain;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\State;
use Illuminate\Support\Facades\DB;

class CompanyGstController extends Controller
{
    public function index()
    {
        $companyGsts = CompanyGst::with('companyMain')->latest()->get();
        $states = State::all();
        return view('company.company_gst', compact('companyGsts', 'states'));
    }

    public function create()
    {
        $states = State::all();
        return view('company.company_gst', compact('states'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'gst_state_code' => 'required|numeric',
            'gst_number' => 'required|unique:company_gst,gst_number',
            'company_name' => 'required',
            'pan_no' => 'nullable|regex:/^[A-Z]{5}\d{4}[A-Z]{1}$/',
            'mobile_no' => 'required|digits:10',
            'state_name' => 'required',
            'email_id' => 'required|email',
            'pin_code' => 'required',
            'company_address' => 'required',
            'company_established' => 'required|date',
            'designation' => 'required',
            'company_gst_type' => 'required|in:GST,NON GST',
            'logo'   => 'nullable|image|max:15360',
            'header' => 'nullable|image|max:15360',
            'footer' => 'nullable|image|max:15360',
        ]);

        DB::beginTransaction();
        try {
            $companyGst = CompanyGst::create([
                'gst_state_code' => $request->gst_state_code,
                'gst_number' => $request->gst_number,
                'company_name' => $request->company_name,
                'pan_no' => $request->pan_no,
                'tan_no' => $request->tan_no,
                'mobile_no' => $request->mobile_no,
                'state_name' => $request->state_name,
                'email_id' => $request->email_id,
                'deals_in' => $request->deals,
                'pin_code' => $request->pin_code,
                'address' => $request->company_address,
                'remarks' => $request->remarks,
                'company_established' => $request->company_established,
                'designation' => $request->designation,
                'time_attension' => $request->time_attension,
                'city' => $request->city,
                'company_gst_type' => $request->company_gst_type,
            ]);

            $additionalData = [
                'mobile_no2' => $request->modal_mobile_no,
                'color' => $request->modal_color,
            ];

            // ✅ Save files
            if ($request->hasFile('logo')) {
                $additionalData['logo'] = $request->file('logo')->store('logos', 'public');
            }
            if ($request->hasFile('header')) {
                $additionalData['header'] = $request->file('header')->store('headers', 'public');
            }
            if ($request->hasFile('footer')) {
                $additionalData['footer'] = $request->file('footer')->store('footers', 'public');
            }

            $companyGst->companyMain()->create($additionalData);

            DB::commit();
            return redirect()->route('company-gst.index')->with('success', 'Company GST created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error creating company: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $companyGst = CompanyGst::with('companyMain')->findOrFail($id);
        $states = State::all();
        $companyGsts = CompanyGst::with('companyMain')->latest()->get();
        return view('company.company_gst', compact('companyGst', 'states', 'companyGsts'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gst_state_code' => 'required|numeric',
            'gst_number' => 'required|unique:company_gst,gst_number,' . $id,
            'company_name' => 'required',
            'pan_no' => 'nullable|regex:/^[A-Z]{5}\d{4}[A-Z]{1}$/',
            'mobile_no' => 'required|digits:10',
            'state_name' => 'required',
            'email_id' => 'required|email',
            'pin_code' => 'required',
            'company_address' => 'required',
            'company_established' => 'required|date',
            'designation' => 'required',
            'company_gst_type' => 'required|in:GST,NON GST',
            'logo'   => 'nullable|image|max:15360',
            'header' => 'nullable|image|max:15360',
            'footer' => 'nullable|image|max:15360',
        ]);

        DB::beginTransaction();
        try {
            $companyGst = CompanyGst::findOrFail($id);

            $companyGst->update([
                'gst_state_code' => $request->gst_state_code,
                'gst_number' => $request->gst_number,
                'company_name' => $request->company_name,
                'pan_no' => $request->pan_no,
                'tan_no' => $request->tan_no,
                'mobile_no' => $request->mobile_no,
                'state_name' => $request->state_name,
                'email_id' => $request->email_id,
                'deals_in' => $request->deals,
                'pin_code' => $request->pin_code,
                'address' => $request->company_address,
                'remarks' => $request->remarks,
                'company_established' => $request->company_established,
                'designation' => $request->designation,
                'time_attension' => $request->time_attension,
                'city' => $request->city,
                'company_gst_type' => $request->company_gst_type,
            ]);

            $additionalData = [
                'mobile_no2' => $request->modal_mobile_no,
                'color' => $request->modal_color,
            ];

            // ✅ File replace logic
            if ($request->hasFile('logo')) {
                if ($companyGst->companyMain && $companyGst->companyMain->logo) {
                    Storage::disk('public')->delete($companyGst->companyMain->logo);
                }
                $additionalData['logo'] = $request->file('logo')->store('logos', 'public');
            }

            if ($request->hasFile('header')) {
                if ($companyGst->companyMain && $companyGst->companyMain->header) {
                    Storage::disk('public')->delete($companyGst->companyMain->header);
                }
                $additionalData['header'] = $request->file('header')->store('headers', 'public');
            }

            if ($request->hasFile('footer')) {
                if ($companyGst->companyMain && $companyGst->companyMain->footer) {
                    Storage::disk('public')->delete($companyGst->companyMain->footer);
                }
                $additionalData['footer'] = $request->file('footer')->store('footers', 'public');
            }

            if ($companyGst->companyMain) {
                $companyGst->companyMain->update($additionalData);
            } else {
                $companyGst->companyMain()->create($additionalData);
            }

            DB::commit();
            return redirect()->route('company-gst.index')->with('success', 'Company GST updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error updating company: ' . $e->getMessage());
        }
    }


    private function uploadFile($file, $folder)
    {
        if (!$file) {
            return null;
        }

        $filename = Str::random(20) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('public/' . $folder, $filename);
        
        return str_replace('public/', '', $path);
    }
}