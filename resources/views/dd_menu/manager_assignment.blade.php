@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">Assign Manager to Employee</div>
                <div class="card-body">
                    <form action="{{ route('manager_assignment.store') }}" method="POST" id="manager_assignment_form">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-2">
                                <label class="small mb-1">Employee Group</label>
                                <select name="group_id" id="group_id" class="form-control" required>
                                    <option value="">Select Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->group_id }}" {{ old('group_id') == $group->group_id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Employee</label>
                                <select name="employee_id" id="employee_id" class="form-control" required disabled>
                                    <option value="">Select Employee</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Manager Group</label>
                                <select name="manager_group_id" id="manager_group_id" class="form-control" required>
                                    <option value="">Select Manager Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->group_id }}" {{ old('manager_group_id') == $group->group_id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Manager</label>
                                <select name="manager_id" id="manager_id" class="form-control" required disabled>
                                    <option value="">Select Manager</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" value="{{ old('description') }}">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Assign">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Manager Assignment List --}}
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>Employee Group</th>
                                <th>Employee</th>
                                <th>Manager Group</th>
                                <th>Manager</th>
                                <th>Description</th>
                                <th>Created By</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($managerAssignments as $assignment)
                            <tr id="row_{{ $assignment->id }}">
                                <td><span id="group_{{ $assignment->id }}">{{ $assignment->group->name ?? 'N/A' }}</span></td>
                                <td><span id="employee_{{ $assignment->id }}">{{ $assignment->employee->name ?? 'N/A' }} ({{ $assignment->employee->employee->employee_id ?? 'N/A' }})</span></td>
                                <td><span id="manager_group_{{ $assignment->id }}">{{ $assignment->managerGroup->name ?? 'N/A' }}</span></td>
                                <td><span id="manager_{{ $assignment->id }}">{{ $assignment->manager->name ?? 'N/A' }} ({{ $assignment->manager->employee->employee_id ?? 'N/A' }})</span></td>
                                <td><span id="description_{{ $assignment->id }}">{{ $assignment->description }}</span></td>
                                <td>{{ $assignment->creator->name ?? 'N/A' }}</td>
                                <td>{{ $assignment->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $assignment->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="{{ route('manager_assignment.destroy', $assignment->id) }}"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this manager assignment?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8">No manager assignments found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentId = null;

    // Load employees when employee group is selected
    $('#group_id').change(function() {
        var groupId = $(this).val();
        var employeeSelect = $('#employee_id');
        
        employeeSelect.empty().append('<option value="">Select Employee</option>').prop('disabled', true);
        
        if (groupId) {
            employeeSelect.prop('disabled', false);
            
            $.ajax({
                url: '/manager_assignment/get-employees-by-group',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    group_id: groupId
                },
                success: function(employees) {
                    $.each(employees, function(index, employee) {
                        employeeSelect.append('<option value="' + employee.id + '">' + employee.name + ' (' + (employee.employee ? employee.employee.employee_id : 'N/A') + ')</option>');
                    });
                }
            });

            // Load parent groups for manager group dropdown
            $.ajax({
                url: '/manager_assignment/get-parent-group',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_group_id: groupId
                },
                success: function(parentGroups) {
                    var managerGroupSelect = $('#manager_group_id');
                    managerGroupSelect.empty().append('<option value="">Select Manager Group</option>');
                    
                    $.each(parentGroups, function(index, group) {
                        managerGroupSelect.append('<option value="' + group.group_id + '">' + group.name + '</option>');
                    });
                    
                    // Clear manager dropdown when manager group changes
                    $('#manager_id').empty().append('<option value="">Select Manager</option>').prop('disabled', true);
                }
            });
        }
    });

    // Load managers when manager group is selected
    $('#manager_group_id').change(function() {
        var groupId = $(this).val();
        var managerSelect = $('#manager_id');
        
        managerSelect.empty().append('<option value="">Select Manager</option>').prop('disabled', true);
        
        if (groupId) {
            managerSelect.prop('disabled', false);
            
            $.ajax({
                url: '/manager_assignment/get-managers-by-group',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    group_id: groupId
                },
                success: function(managers) {
                    $.each(managers, function(index, manager) {
                        managerSelect.append('<option value="' + manager.id + '">' + manager.name + ' (' + (manager.employee ? manager.employee.employee_id : 'N/A') + ')</option>');
                    });
                }
            });
        }
    });

    function updatetodatabase(e) {
        e.preventDefault();

        let group_id_ = $('#group_id').val();
        let employee_id_ = $('#employee_id').val();
        let manager_group_id_ = $('#manager_group_id').val();
        let manager_id_ = $('#manager_id').val();
        let description_ = $('#description').val();

        $.ajax({
            url: '/manager_assignment/update/' + currentId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                group_id: group_id_,
                employee_id: employee_id_,
                manager_group_id: manager_group_id_,
                manager_id: manager_id_,
                description: description_
            },
            success: function (response) {
                if (response === true || response.success) {
                    // Update display values
                    let groupName = $('#group_id option:selected').text();
                    let employeeName = $('#employee_id option:selected').text();
                    let managerGroupName = $('#manager_group_id option:selected').text();
                    let managerName = $('#manager_id option:selected').text();
                    
                    $(`#group_${currentId}`).html(groupName);
                    $(`#employee_${currentId}`).html(employeeName);
                    $(`#manager_group_${currentId}`).html(managerGroupName);
                    $(`#manager_${currentId}`).html(managerName);
                    $(`#description_${currentId}`).html(description_);

                    // Clear form
                    $('#group_id').val("");
                    $('#employee_id').val("").prop('disabled', true);
                    $('#manager_group_id').val("");
                    $('#manager_id').val("").prop('disabled', true);
                    $('#description').val("");

                    $('#save-btn').val("Assign").off('click');
                    $('#manager_assignment_form').attr('action', '{{ route("manager_assignment.store") }}');
                    currentId = null; // Reset edit mode
                }
            },
            error: function(xhr) {
                if (xhr.status === 400) {
                    alert(xhr.responseJSON.error);
                }
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            // Get current values from the row
            let groupName = $(`#group_${id}`).text();
            let employeeName = $(`#employee_${id}`).text();
            let managerGroupName = $(`#manager_group_${id}`).text();
            let managerName = $(`#manager_${id}`).text();
            let description = $(`#description_${id}`).text();

            // Set form values
            $('#group_id').val($('#group_id option:contains("' + groupName + '")').val());
            $('#manager_group_id').val($('#manager_group_id option:contains("' + managerGroupName + '")').val());
            $('#description').val(description);

            // Trigger group changes to load employees and managers
            $('#group_id').trigger('change');
            $('#manager_group_id').trigger('change');
            
            // Set employee and manager after they are loaded
            setTimeout(function() {
                $('#employee_id').val($('#employee_id option:contains("' + employeeName + '")').val());
                $('#manager_id').val($('#manager_id option:contains("' + managerName + '")').val());
            }, 500);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#manager_assignment_form').attr('action', '');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection
