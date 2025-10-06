@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    <!-- Financial Year Dropdown -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <form method="GET" action="{{ route('total.item.consumption') }}">
                <label for="financial_year" class="me-2">Financial Year</label>
                <select name="financial_year" id="financial_year" class="form-control d-inline w-auto"
                        onchange="this.form.submit()">
                    <option value="">Select Financial Year</option>
                    @foreach($financialYears as $fy)
                        <option value="{{ $fy }}" {{ $financialYear == $fy ? 'selected' : '' }}>
                            {{ $fy }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-body">
            <table id="itemsTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Company Name</th>
                        <th>Project Name</th>
                        <th>Total Amount</th>
                        <th>View</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->company_name }}</td>
                        <td>{{ $item->project_name }}</td>
                        <td>{{ number_format($item->total_amount, 2) }}</td>
                        <td>
    <a href="{{ route('invoice.create', ['project_no' => $item->project_no]) }}" class="btn btn-sm btn-primary">
        View
    </a>
</td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal">Edit</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No data found</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
@endpush

@push('scripts')
<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#itemsTable').DataTable({
        "pageLength": 10,       // default rows per page
        "lengthMenu": [5, 10, 25, 50, 100],
        // Preserve server-side ordering (id desc). Disable client-side initial ordering.
        "order": [],
        "ordering": true,
    });
});
</script>
@endpush
