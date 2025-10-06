@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            {{ isset($companyGst) ? 'Edit Company GST' : 'Add New Company GST' }}
        </div>
        <div class="card-body">
            <form action="{{ isset($companyGst) ? route('company-gst.update', $companyGst->id) : route('company-gst.store') }}" 
                  method="POST" id="gst_form" enctype="multipart/form-data">
                @csrf
                @if(isset($companyGst))
                    @method('PUT')
                @endif

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">GST State Code</label>
                        <select class="form-control" name="gst_state_code" id="new_category" required>
                            <option value="">Select GST code</option>
                            @foreach($states as $state)
                                <option value="{{ $state->state_gst }}" 
                                        data-state="{{ $state->state_name }}"
                                        @selected(isset($companyGst) && $companyGst->gst_state_code == $state->state_gst)>
                                    {{ $state->state_gst }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">GST Number</label>
                        <input class="form-control" id="gst_number" type="text" 
                               name="gst_number" value="{{ $companyGst->gst_number ?? old('gst_number') }}" 
                               placeholder="GST number" required>
                        <p id="gstNumber" class="text-danger d-none">Invalid GST number</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Company Name</label>
                        <input class="form-control" id="company_name" type="text" 
                               name="company_name" value="{{ $companyGst->company_name ?? old('company_name') }}" 
                               placeholder="Company name" required>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">PAN Number</label>
                        <input class="form-control" id="pan_no" type="text" 
                               name="pan_no" value="{{ $companyGst->pan_no ?? old('pan_no') }}" 
                               placeholder="PAN number">
                        <p id="panNumber" class="text-danger d-none">Invalid PAN number</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">TAN Number</label>
                        <input class="form-control" id="tan_no" type="text" 
                               name="tan_no" value="{{ $companyGst->tan_no ?? old('tan_no') }}" 
                               placeholder="TAN number">
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Mobile Number</label>
                        <input class="form-control" id="mobile_no" type="text" 
                               name="mobile_no" value="{{ $companyGst->mobile_no ?? old('mobile_no') }}" 
                               placeholder="Mobile number" required>
                        <p id="mobileNumber" class="text-danger d-none">Invalid mobile number</p>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">State Name</label>
                        <input class="form-control" id="state_name" type="text" 
                               name="state_name" value="{{ $companyGst->state_name ?? old('state_name') }}" 
                               placeholder="State name" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Email</label>
                        <input class="form-control" id="email" type="email" 
                               name="email_id" value="{{ $companyGst->email_id ?? old('email_id') }}" 
                               placeholder="Email" required>
                        <p id="emailError" class="text-danger d-none">Invalid email</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Pin Code</label>
                        <input class="form-control" id="pin_code" type="text" 
                               name="pin_code" value="{{ $companyGst->pin_code ?? old('pin_code') }}" 
                               placeholder="Pin code" required>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-6">
                        <label class="small mb-1">Company Address</label>
                        <textarea class="form-control" id="address" name="company_address" 
                                  placeholder="Company address" required>{{ $companyGst->address ?? old('company_address') }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="small mb-1">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" 
                                  placeholder="Remarks">{{ $companyGst->remarks ?? old('remarks') }}</textarea>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">Company Established</label>
                        <input class="form-control" id="company_established" type="date" 
                               name="company_established" value="{{ $companyGst->company_established ?? old('company_established') }}" 
                               required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">City</label>
                        <input class="form-control" id="designation" type="text" 
                               name="designation" value="{{ $companyGst->designation ?? old('designation') }}" 
                               placeholder="Designation" required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">GST Type</label>
                        <select class="form-control" id="company_gst_type" name="company_gst_type" required>
                            <option value="GST" @selected(isset($companyGst) && $companyGst->company_gst_type == 'GST')>GST</option>
                            <option value="NON GST" @selected(isset($companyGst) && $companyGst->company_gst_type == 'NON GST')>NON GST</option>
                        </select>
                    </div>
                </div>

                <div class="form-group text-end mt-4">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#additionalModal">
                        Open Additional Info
                    </button>
                    <button type="submit" class="btn btn-primary" id="save-btn">
                        {{ isset($companyGst) ? 'Update' : 'Save' }}
                    </button>
                    @if(isset($companyGst))
                        <a href="{{ route('company-gst.index') }}" class="btn btn-secondary">Cancel</a>
                    @endif
                </div>

                <!-- Additional Info Modal -->
                <div class="modal fade" id="additionalModal" tabindex="-1" aria-labelledby="additionalModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="additionalModalLabel">Additional Info</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="mobileNo">Secondary Mobile No:</label>
                                    <input type="text" class="form-control" id="mobileNo" name="modal_mobile_no" 
                                           value="{{ $companyGst->companyMain->mobile_no2 ?? old('modal_mobile_no') }}">
                                </div>
                                <div class="form-group">
                                    <label for="color">Color:</label>
                                    <input type="text" class="form-control" id="color" name="modal_color" 
                                           value="{{ $companyGst->companyMain->color ?? old('modal_color') }}">
                                </div>
                                <div class="form-group">
                                    <label for="logo">Logo:</label>
                                    <input type="file" class="form-control" id="logo" name="logo">
                                    @if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->logo)
                                        <small>Current: {{ basename($companyGst->companyMain->logo) }}</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="header">Header:</label>
                                    <input type="file" class="form-control" id="header" name="header">
                                    @if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->header)
                                        <small>Current: {{ basename($companyGst->companyMain->header) }}</small>
                                    @endif
                                </div>
                                <div class="form-group">
                                    <label for="footer">Footer:</label>
                                    <input type="file" class="form-control" id="footer" name="footer">
                                    @if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->footer)
                                        <small>Current: {{ basename($companyGst->companyMain->footer) }}</small>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(count($companyGsts) > 0)
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>GST No</th>
                        <th>Company Name</th>
                        <th>State</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($companyGsts as $company)
                    <tr>
                        <td>{{ $company->gst_number }}</td>
                        <td>{{ $company->company_name }}</td>
                        <td>{{ $company->state_name }}</td>
                        <td>{{ $company->mobile_no }}</td>
                        <td>{{ $company->email_id }}</td>
                        <td>
                            <a href="{{ route('company-gst.edit', $company->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('company-gst.destroy', $company->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Check if in edit mode and trigger change event
        // var isEditMode = {{ isset($companyGst) ? 'true' : 'false' }};
        var isEditMode = true; // or false
        if (isEditMode) {
            $('#new_category').trigger('change');
        }

        // State code change handler
        $('#new_category').change(function() {
            const selectedOption = $(this).find('option:selected');
            const stateName = selectedOption.data('state');
            $('#state_name').val(stateName);
        });

        // Form validation
        $('#gst_form').submit(function(e) {
            let isValid = true;
            
            // GST number validation
            const gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}[Z]{1}[0-9A-Z]{1}$/;
            if (!gstRegex.test($('#gst_number').val())) {
                $('#gstNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#gstNumber').addClass('d-none');
            }

            // PAN validation
            const panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
            if ($('#pan_no').val() && !panRegex.test($('#pan_no').val())) {
                $('#panNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#panNumber').addClass('d-none');
            }

            // Mobile validation
            const mobileRegex = /^[6-9]\d{9}$/;
            if (!mobileRegex.test($('#mobile_no').val())) {
                $('#mobileNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#mobileNumber').addClass('d-none');
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test($('#email').val())) {
                $('#emailError').removeClass('d-none');
                isValid = false;
            } else {
                $('#emailError').addClass('d-none');
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection