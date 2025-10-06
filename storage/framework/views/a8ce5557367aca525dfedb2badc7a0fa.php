

<?php $__env->startSection('content'); ?>
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">Create New Assignment</div>
                <div class="card-body">
                    <form action="<?php echo e(route('assignment.store')); ?>" method="POST" id="assignment_form" onsubmit="return filterFormData(event)">
                        <?php echo csrf_field(); ?>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-2">
                                <label class="small mb-1">Select Group</label>
                                <select name="group_id" id="group_id" class="form-control" required>
                                    <option value="">Select Group</option>
                                    <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($group->group_id); ?>" <?php echo e(old('group_id') == $group->group_id ? 'selected' : ''); ?>>
                                            <?php echo e($group->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Post</label>
                                <select name="post_id" id="post_id" class="form-control" required disabled>
                                    <option value="">Select Post</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Location</label>
                                <select name="location_id" id="location_id" class="form-control" required>
                                    <option value="">Select Location</option>
                                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($location->id); ?>" <?php echo e(old('location_id') == $location->id ? 'selected' : ''); ?>>
                                            <?php echo e($location->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Wing(s)</label>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle form-control text-start" 
                                            type="button" 
                                            id="wingDropdown" 
                                            data-bs-toggle="dropdown" 
                                            aria-expanded="false">
                                        <span id="wingDropdownText">No Wing Selected</span>
                                    </button>
                                    <ul class="dropdown-menu wing-dropdown-menu" aria-labelledby="wingDropdown">
                                        <li class="px-3 py-2 border-bottom">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="select_none_wings" name="wing_ids[]" value="">
                                                <label class="form-check-label text-muted" for="select_none_wings">
                                                    No Specific Wing
                                                </label>
                                            </div>
                                        </li>
                                        <li class="px-3 py-2 border-bottom">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="select_all_wings" name="wing_ids[]" value="all">
                                                <label class="form-check-label fw-bold" for="select_all_wings">
                                                    All Wings
                                                </label>
                                            </div>
                                        </li>
                                        <?php $__currentLoopData = $wings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="px-3 py-1">
                                            <div class="form-check">
                                                <input class="form-check-input wing-checkbox" type="checkbox" 
                                                       id="wing_<?php echo e($wing->id); ?>" 
                                                       name="wing_ids[]" 
                                                       value="<?php echo e($wing->id); ?>"
                                                       <?php echo e(in_array($wing->id, old('wing_ids', [])) ? 'checked' : ''); ?>>
                                                <label class="form-check-label" for="wing_<?php echo e($wing->id); ?>">
                                                    <?php echo e($wing->name); ?>

                                                </label>
                                            </div>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                                <small class="text-muted">Leave unselected for no specific wing</small>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Department(s)</label>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary dropdown-toggle form-control text-start" 
                                            type="button" 
                                            id="departmentDropdown" 
                                            data-bs-toggle="dropdown" 
                                            aria-expanded="false">
                                        <span id="departmentDropdownText">No Department Selected</span>
                                    </button>
                                    <ul class="dropdown-menu department-dropdown-menu" aria-labelledby="departmentDropdown">
                                        <li class="px-3 py-2 border-bottom">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="select_none_departments" name="department_ids[]" value="">
                                                <label class="form-check-label text-muted" for="select_none_departments">
                                                    No Specific Department
                                                </label>
                                            </div>
                                        </li>
                                        <li class="px-3 py-2 border-bottom">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="select_all_departments" name="department_ids[]" value="all">
                                                <label class="form-check-label fw-bold" for="select_all_departments">
                                                    All Departments
                                                </label>
                                            </div>
                                        </li>
                                        <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="px-3 py-1">
                                            <div class="form-check">
                                                <input class="form-check-input department-checkbox" type="checkbox" 
                                                       id="department_<?php echo e($department->id); ?>" 
                                                       name="department_ids[]" 
                                                       value="<?php echo e($department->id); ?>"
                                                       <?php echo e(in_array($department->id, old('department_ids', [])) ? 'checked' : ''); ?>>
                                                <label class="form-check-label" for="department_<?php echo e($department->id); ?>">
                                                    <?php echo e($department->name); ?>

                                                </label>
                                            </div>
                                        </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                                <small class="text-muted">Leave unselected for no specific department</small>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Employee</label>
                                <select name="employee_id" id="employee_id" class="form-control" required disabled>
                                    <option value="">Select Employee</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" value="<?php echo e(old('description')); ?>">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="card">
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table id="assignmentTable" class="table table-bordered table-hover text-center align-middle" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Group</th>
                                    <th>Post</th>
                                    <th>Location</th>
                                    <th>Wing</th>
                                    <th>Department</th>
                                    <th>Employee</th>
                                    <th>Description</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr id="row_<?php echo e($assignment->id); ?>">
                                <td><span id="group_<?php echo e($assignment->id); ?>"><?php echo e($assignment->group->name ?? 'N/A'); ?></span></td>
                                <td><span id="post_<?php echo e($assignment->id); ?>"><?php echo e($assignment->post->user ?? 'N/A'); ?></span></td>
                                <td><span id="location_<?php echo e($assignment->id); ?>"><?php echo e($assignment->location->name ?? 'N/A'); ?></span></td>
                                <td><span id="wing_<?php echo e($assignment->id); ?>">
                                    <?php if($assignment->wings && $assignment->wings->count() > 0): ?>
                                        <?php $__currentLoopData = $assignment->wings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge bg-primary me-1"><?php echo e($wing->name); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark me-1">No Specific Wing</span>
                                    <?php endif; ?>
                                </span></td>
                                <td><span id="department_<?php echo e($assignment->id); ?>">
                                    <?php if($assignment->departments && $assignment->departments->count() > 0): ?>
                                        <?php $__currentLoopData = $assignment->departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge bg-secondary me-1"><?php echo e($dept->name); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php elseif($assignment->department_id): ?>
                                        <span class="badge bg-secondary me-1"><?php echo e($assignment->department->name ?? 'N/A'); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark me-1">No Specific Department</span>
                                    <?php endif; ?>
                                </span></td>
                                <td><span id="employee_<?php echo e($assignment->id); ?>"><?php echo e($assignment->employee->name ?? 'N/A'); ?> (<?php echo e($assignment->employee->employee->employee_id ?? 'N/A'); ?>)</span></td>
                                <td><span id="description_<?php echo e($assignment->id); ?>"><?php echo e($assignment->description); ?></span></td>
                                <td><?php echo e($assignment->created_at->format('Y-m-d')); ?></td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary edit-btn mb-1" data-id="<?php echo e($assignment->id); ?>" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-warning unassign-btn mb-1" data-id="<?php echo e($assignment->id); ?>" data-employee="<?php echo e($assignment->employee->name); ?>" data-post="<?php echo e($assignment->post->user); ?>" title="Unassign">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                    <a href="<?php echo e(route('assignment.destroy', $assignment->id)); ?>"
                                        class="btn btn-sm btn-outline-danger mb-1"
                                        title="Delete"
                                        onclick="return confirm('Are you sure you want to permanently delete this assignment? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9">No assignments found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h5 class="card-title">View Assignment History</h5>
                    <p class="card-text text-muted">Access detailed historical data of all unassigned employees with advanced filtering options.</p>
                    <a href="<?php echo e(route('assignment.history')); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-history me-2"></i>View Historical Assignments
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Unassign Modal -->
<div class="modal fade" id="unassignModal" tabindex="-1" aria-labelledby="unassignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="unassignModalLabel">Unassign Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="unassignForm" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <p>Are you sure you want to unassign <strong id="employeeName"></strong> from <strong id="postName"></strong>?</p>
                    <div class="mb-3">
                        <label for="unassign_reason" class="form-label">Reason for unassigning (optional)</label>
                        <textarea class="form-control" id="unassign_reason" name="unassign_reason" rows="3" placeholder="Enter reason for unassigning..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">Unassign Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<style>
    .wing-dropdown-menu, .department-dropdown-menu {
        max-height: 200px;
        overflow-y: auto;
        min-width: 250px;
        padding: 0;
    }
    .wing-dropdown-menu::-webkit-scrollbar, .department-dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }
    .wing-dropdown-menu::-webkit-scrollbar-track, .department-dropdown-menu::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    .wing-dropdown-menu::-webkit-scrollbar-thumb, .department-dropdown-menu::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 3px;
    }
    .wing-dropdown-menu::-webkit-scrollbar-thumb:hover, .department-dropdown-menu::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    .wing-dropdown-menu .form-check, .department-dropdown-menu .form-check {
        margin-bottom: 0;
    }
    .wing-dropdown-menu .form-check-label, .department-dropdown-menu .form-check-label {
        font-size: 0.9rem;
        cursor: pointer;
    }
    .wing-dropdown-menu li:hover, .department-dropdown-menu li:hover {
        background-color: #f8f9fa;
    }
    .wing-dropdown-menu li:first-child, .department-dropdown-menu li:first-child {
        background-color: #e9ecef;
    }
    .badge {
        font-size: 0.75em;
        white-space: nowrap;
        display: inline-block;
        margin-bottom: 2px;
    }
    #wingDropdown, #departmentDropdown {
        position: relative;
        text-align: left;
    }
    #wingDropdown::after, #departmentDropdown::after {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table td {
        vertical-align: middle;
    }
    .text-nowrap {
        white-space: nowrap;
    }
    /* DataTable Custom Styles */
    #assignmentTable_wrapper .dataTables_filter input {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
        margin-left: 0.5rem;
    }
    #assignmentTable_wrapper .dataTables_length select {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        margin: 0 0.5rem;
    }
    #assignmentTable_wrapper .dataTables_info {
        padding-top: 0.85rem;
    }
    table.dataTable thead th {
        font-weight: 600;
    }
    table.dataTable tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
<script>
    let currentId = null;

    // Filter form data before submission to remove 'all' and empty values
    function filterFormData(e) {
        // Remove all checkboxes with value 'all' or empty before submission
        $('.wing-checkbox:checked, .department-checkbox:checked').each(function() {
            let value = $(this).val();
            if (value === 'all' || value === '') {
                $(this).prop('checked', false);
            }
        });
        
        // Uncheck the special checkboxes (select_all and select_none)
        $('#select_all_wings, #select_none_wings, #select_all_departments, #select_none_departments').prop('checked', false);
        
        return true; // Allow form submission to continue
    }

    // Load posts when group is selected
    $('#group_id').change(function() {
        var groupId = $(this).val();
        var postSelect = $('#post_id');
        var isEditMode = currentId !== null;
        
        postSelect.empty().append('<option value="">Select Post</option>');
        
        if (groupId) {
            postSelect.prop('disabled', false);
            
            // Load posts
            $.ajax({
                url: '/assignment/get-posts-by-group',
                type: 'POST',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
                    group_id: groupId,
                    exclude_assigned: !isEditMode // Don't exclude assigned posts in edit mode
                },
                success: function(posts) {
                    $.each(posts, function(index, post) {
                        postSelect.append('<option value="' + post.id + '">' + post.user + '</option>');
                    });
                }
            });
        } else {
            postSelect.prop('disabled', true);
        }
    });

    // Load available employees (independent of group selection)
    function loadAvailableEmployees() {
        var employeeSelect = $('#employee_id');
        var isEditMode = currentId !== null;
        
        employeeSelect.empty().append('<option value="">Select Employee</option>');
        employeeSelect.prop('disabled', false);
        
        // Load available employees
        $.ajax({
            url: '/assignment/get-available-employees',
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                exclude_assigned: !isEditMode // Don't exclude assigned employees in edit mode
            },
            success: function(employees) {
                $.each(employees, function(index, employee) {
                    employeeSelect.append('<option value="' + employee.id + '">' + employee.name + ' (' + (employee.employee ? employee.employee.employee_id : 'N/A') + ')</option>');
                });
            }
        });
    }

    // Load employees on page load
    $(document).ready(function() {
        loadAvailableEmployees();
        
        // Handle "No Specific Wing" checkbox
        $('#select_none_wings').change(function() {
            let isChecked = $(this).is(':checked');
            if (isChecked) {
                // Uncheck all other options
                $('.wing-checkbox, #select_all_wings').prop('checked', false);
            }
            updateWingDropdownText();
        });

        // Handle "All Wings" checkbox
        $('#select_all_wings').change(function() {
            let isChecked = $(this).is(':checked');
            if (isChecked) {
                // Uncheck "No Specific Wing" and check all individual wings
                $('#select_none_wings').prop('checked', false);
                $('.wing-checkbox').prop('checked', true);
            }
            updateWingDropdownText();
        });

        // Handle individual wing checkboxes
        $('.wing-checkbox').change(function() {
            let totalWings = $('.wing-checkbox').length;
            let checkedWings = $('.wing-checkbox:checked').length;
            
            // If any wing is checked, uncheck "No Specific Wing"
            if (checkedWings > 0) {
                $('#select_none_wings').prop('checked', false);
            }
            
            // If all wings are checked, check "All Wings"
            if (checkedWings === totalWings) {
                $('#select_all_wings').prop('checked', true);
            } else {
                $('#select_all_wings').prop('checked', false);
            }
            updateWingDropdownText();
        });

        // Handle "No Specific Department" checkbox
        $('#select_none_departments').change(function() {
            let isChecked = $(this).is(':checked');
            if (isChecked) {
                // Uncheck all other options
                $('.department-checkbox, #select_all_departments').prop('checked', false);
            }
            updateDropdownText();
        });

        // Handle "All Departments" checkbox
        $('#select_all_departments').change(function() {
            let isChecked = $(this).is(':checked');
            if (isChecked) {
                // Uncheck "No Specific Department" and check all individual departments
                $('#select_none_departments').prop('checked', false);
                $('.department-checkbox').prop('checked', true);
            }
            updateDropdownText();
        });

        // Handle individual department checkboxes
        $('.department-checkbox').change(function() {
            let totalDepartments = $('.department-checkbox').length;
            let checkedDepartments = $('.department-checkbox:checked').length;
            
            // If any department is checked, uncheck "No Specific Department"
            if (checkedDepartments > 0) {
                $('#select_none_departments').prop('checked', false);
            }
            
            // If all departments are checked, check "All Departments"
            if (checkedDepartments === totalDepartments) {
                $('#select_all_departments').prop('checked', true);
            } else {
                $('#select_all_departments').prop('checked', false);
            }
            updateDropdownText();
        });

        // Function to update wing dropdown button text
        function updateWingDropdownText() {
            let checkedWings = $('.wing-checkbox:checked');
            let allChecked = $('#select_all_wings').is(':checked');
            let noneChecked = $('#select_none_wings').is(':checked');
            
            if (noneChecked) {
                $('#wingDropdownText').text('No Specific Wing');
            } else if (allChecked) {
                $('#wingDropdownText').text('All Wings');
            } else if (checkedWings.length === 0) {
                $('#wingDropdownText').text('No Wing Selected');
            } else if (checkedWings.length === 1) {
                $('#wingDropdownText').text(checkedWings.eq(0).next('label').text());
            } else {
                $('#wingDropdownText').text(checkedWings.length + ' Wings Selected');
            }
        }

        // Function to update department dropdown button text
        function updateDropdownText() {
            let checkedDepartments = $('.department-checkbox:checked');
            let allChecked = $('#select_all_departments').is(':checked');
            let noneChecked = $('#select_none_departments').is(':checked');
            
            if (noneChecked) {
                $('#departmentDropdownText').text('No Specific Department');
            } else if (allChecked) {
                $('#departmentDropdownText').text('All Departments');
            } else if (checkedDepartments.length === 0) {
                $('#departmentDropdownText').text('No Department Selected');
            } else if (checkedDepartments.length === 1) {
                $('#departmentDropdownText').text(checkedDepartments.eq(0).next('label').text());
            } else {
                $('#departmentDropdownText').text(checkedDepartments.length + ' Departments Selected');
            }
        }

        // Prevent dropdown from closing when clicking on checkboxes
        $('.wing-dropdown-menu, .department-dropdown-menu').on('click', function(e) {
            e.stopPropagation();
        });

        // Initialize dropdown text
        updateWingDropdownText();
        updateDropdownText();
    });

    function updatetodatabase(e) {
        e.preventDefault();

        let group_id_ = $('#group_id').val();
        let post_id_ = $('#post_id').val();
        let location_id_ = $('#location_id').val();
        let wing_ids_ = [];
        $('input[name="wing_ids[]"]:checked').each(function() {
            let value = $(this).val();
            // Only include actual wing IDs, filter out 'all' and empty values
            if (value !== 'all' && value !== '') {
                wing_ids_.push(value);
            }
        });
        let department_ids_ = [];
        $('input[name="department_ids[]"]:checked').each(function() {
            let value = $(this).val();
            // Only include actual department IDs, filter out 'all' and empty values
            if (value !== 'all' && value !== '') {
                department_ids_.push(value);
            }
        });
        let employee_id_ = $('#employee_id').val();
        let description_ = $('#description').val();

        $.ajax({
            url: '/assignment/update/' + currentId,
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                group_id: group_id_,
                post_id: post_id_,
                location_id: location_id_,
                wing_ids: wing_ids_,
                department_ids: department_ids_,
                employee_id: employee_id_,
                description: description_
            },
            success: function (response) {
                if (response === true || response.success) {
                    // Update display values
                    let groupName = $('#group_id option:selected').text();
                    let postName = $('#post_id option:selected').text();
                    let locationName = $('#location_id option:selected').text();
                    let wingNames = [];
                    $('input[name="wing_ids[]"]:checked').each(function() {
                        wingNames.push($(this).next('label').text());
                    });
                    let wingName = wingNames.join(', ');
                    let departmentNames = [];
                    $('input[name="department_ids[]"]:checked').each(function() {
                        departmentNames.push($(this).next('label').text());
                    });
                    let departmentName = departmentNames.join(', ');
                    let employeeName = $('#employee_id option:selected').text();
                    
                    $(`#group_${currentId}`).html(groupName);
                    $(`#post_${currentId}`).html(postName);
                    $(`#location_${currentId}`).html(locationName);
                    $(`#wing_${currentId}`).html(wingName);
                    $(`#department_${currentId}`).html(departmentName);
                    $(`#employee_${currentId}`).html(employeeName);
                    $(`#description_${currentId}`).html(description_);

                    // Clear form
                    $('#group_id').val("");
                    $('#post_id').val("").prop('disabled', true);
                    $('#location_id').val("");
                    $('input[name="wing_ids[]"]').prop('checked', false);
                    updateWingDropdownText();
                    $('input[name="department_ids[]"]').prop('checked', false);
                    updateDropdownText();
                    $('#description').val("");
                    
                    // Reload available employees
                    loadAvailableEmployees();

                    $('#save-btn').val("Save").off('click');
                    $('#assignment_form').attr('action', '<?php echo e(route("assignment.store")); ?>');
                    currentId = null; // Reset edit mode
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
            let postName = $(`#post_${id}`).text();
            let locationName = $(`#location_${id}`).text();
            let wingName = $(`#wing_${id}`).text();
            let departmentName = $(`#department_${id}`).text();
            let employeeName = $(`#employee_${id}`).text();
            let description = $(`#description_${id}`).text();

            // Set form values
            $('#group_id').val($('#group_id option:contains("' + groupName + '")').val());
            $('#location_id').val($('#location_id option:contains("' + locationName + '")').val());
            
            // Handle multiple wing selection in edit mode
            let wingNames = wingName.split(', ');
            $('input[name="wing_ids[]"]').prop('checked', false); // Clear all first
            
            wingNames.forEach(function(wingName) {
                $('input[name="wing_ids[]"]').each(function() {
                    if ($(this).next('label').text().trim() === wingName.trim()) {
                        $(this).prop('checked', true);
                    }
                });
            });
            updateWingDropdownText();
            
            // Handle multiple department selection in edit mode
            let departmentNames = departmentName.split(', ');
            $('input[name="department_ids[]"]').prop('checked', false); // Clear all first
            
            departmentNames.forEach(function(deptName) {
                $('input[name="department_ids[]"]').each(function() {
                    if ($(this).next('label').text().trim() === deptName.trim()) {
                        $(this).prop('checked', true);
                    }
                });
            });
            updateDropdownText();
            $('#description').val(description);

            // Trigger group change to load posts
            $('#group_id').trigger('change');
            
            // Reload employees for edit mode
            loadAvailableEmployees();
            
            // Set post and employee after they are loaded
            setTimeout(function() {
                $('#post_id').val($('#post_id option:contains("' + postName + '")').val());
                $('#employee_id').val($('#employee_id option:contains("' + employeeName + '")').val());
            }, 500);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#assignment_form').attr('action', '');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });

        // Handle unassign button click
        $('.unassign-btn').click(function() {
            let id = $(this).data('id');
            let employeeName = $(this).data('employee');
            let postName = $(this).data('post');
            
            $('#employeeName').text(employeeName);
            $('#postName').text(postName);
            $('#unassignForm').attr('action', '/assignment/unassign/' + id);
            $('#unassignModal').modal('show');
        });

        // Initialize DataTable for Assignment Table
        $('#assignmentTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            order: [[7, 'desc']], // Sort by Created Date column (descending)
            columnDefs: [
                { orderable: false, targets: [8] }, // Disable sorting on Actions column
                { responsivePriority: 1, targets: 0 }, // Group column priority
                { responsivePriority: 2, targets: 5 }, // Employee column priority
                { responsivePriority: 3, targets: 8 }  // Actions column priority
            ],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ assignments",
                infoEmpty: "Showing 0 to 0 of 0 assignments",
                infoFiltered: "(filtered from _MAX_ total assignments)",
                zeroRecords: "No matching assignments found",
                emptyTable: "No assignments available"
            },
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/dd_menu/assignment.blade.php ENDPATH**/ ?>