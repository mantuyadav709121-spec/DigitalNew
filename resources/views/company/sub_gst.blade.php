@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('sub_gst.store') }}">
        @csrf
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Company Name</label>
                <input class="form-control" list="company_list" name="company_name" id="company_name" placeholder="Search Company" required>
                <datalist id="company_list"></datalist>
            </div>

            <div class="col-md-3">
                <label>Department</label>
                <select class="form-control" name="department" required>
                    <option value="">Select Department</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->department_name }}">{{ $dept->department_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label>Officer Name</label>
                <input class="form-control" name="officer_name" placeholder="Officer Name" required>
            </div>

            <div class="col-md-3">
                <label>Mobile Number</label>
                <input class="form-control" name="mobile_no" placeholder="Mobile Number" required>
            </div>

            <div class="col-md-3">
                <label>Remarks</label>
                <input class="form-control" name="remarks" placeholder="Remarks" required>
            </div>

            <div class="col-md-3 mt-3">
                <button type="submit" class="btn btn-primary w-100">Save</button>
            </div>
        </div>
    </form>

    <hr>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Company</th>
                <th>Department</th>
                <th>Officer</th>
                <th>Mobile Number</th>
                <th>GST Number</th>
                <th>Remarks</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($subGsts as $item)
            <tr>
                <td>{{ $item->company_name }}</td>
                <td>{{ $item->department }}</td>
                <td>{{ $item->officer_name }}</td>
                <td>{{ $item->mobile_no }}</td>
                <td>{{ $item->gst_number }}</td>
                <td>{{ $item->remarks }}</td>
                <td>
                    <input type="checkbox" class="status-toggle" data-id="{{ $item->id }}" {{ $item->status ? 'checked' : '' }}>
                </td>
                <td>
                    <form method="POST" action="{{ route('sub_gst.delete', $item->id) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('company_name').addEventListener('input', function(event) {
    let inputValue = event.target.value.trim().toLowerCase();
    let companyList = document.getElementById('company_list');
    companyList.innerHTML = '';

    fetch('{{ route("sub_gst.fetch_companies") }}')
    .then(res => res.json())
    .then(companies => {
        companies.forEach(company => {
            if (company.toLowerCase().includes(inputValue)) {
                let option = document.createElement('option');
                option.value = company;
                companyList.appendChild(option);
            }
        });
    });
});

// Toggle status
$(document).on('change', '.status-toggle', function() {
    let id = $(this).data('id');
    let status = $(this).prop('checked') ? 1 : 0;

    $.post('{{ route("sub_gst.toggle_status") }}', {
        _token: '{{ csrf_token() }}',
        id: id,
        status: status
    });
});
</script>
@endpush
