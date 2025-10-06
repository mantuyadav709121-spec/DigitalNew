

<?php $__env->startSection('content'); ?>
<!-- DataTable CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    #projectsTable {
        width: 100% !important;
        table-layout: fixed;
    }
    #projectsTable th,
    #projectsTable td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        padding: 8px;
    }
    #projectsTable td:nth-child(6) {
        white-space: normal;
        word-wrap: break-word;
        max-width: 200px;
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_processing,
    .dataTables_wrapper .dataTables_paginate {
        color: #333;
    }
</style>
<div class="container mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(auth()->user()->hasPermission('create_projects')): ?>
    <form action="<?php echo e(route('add_project.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <div class="row g-3">
                    <!-- Select Date -->
                    <div class="col-md-4">
                        <label class="form-label">Select Date <span class="text-danger">*</span></label>
                        <input type="date" name="select_date" class="form-control" required>
                    </div>

                    <!-- Client (Autocomplete) -->
                    <div class="col-md-4">
                        <label class="form-label">Client (Company Name - GST) <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" id="company_name" class="form-control" autocomplete="off" required>
                        <input type="hidden" name="gst_number" id="gst_number">
                    </div>

                    <!-- Value -->
                    <div class="col-md-4">
                        <label class="form-label">Value (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="value" class="form-control" placeholder="Enter project value" required>
                    </div>

                    <!-- Department - Officer -->
                    <div class="col-md-6">
                        <label class="form-label">Department - Officer <span class="text-danger">*</span></label>
                        <select id="department_officer" class="form-select" required>
                            <option value="">Select</option>
                        </select>
                        <input type="hidden" name="department" id="department">
                        <input type="hidden" name="officer_name" id="officer_name">
                    </div>

                    <!-- Project Name -->
                    <div class="col-md-6">
                        <label class="form-label">Project Name <span class="text-danger">*</span></label>
                        <input type="text" name="project_name" class="form-control" required>
                    </div>

                    <!-- Start Date -->
                    <div class="col-md-4">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <!-- End Date -->
                    <div class="col-md-4">
                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>

                    <!-- File Upload -->
                    <div class="col-md-4">
                        <label class="form-label">Upload File</label>
                        <input type="file" name="file_name" class="form-control">
                    </div>


                    
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success px-4">Save Project</button>
                </div>
            </form>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> You don't have permission to create projects. Contact your administrator for access.
        </div>
    <?php endif; ?>

    <div style="overflow-x: auto;">
        <table id="projectsTable" class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th style="width: 100px;">Project No</th>
                    <th style="width: 150px;">Client</th>
                    <th style="width: 120px;">GST Number</th>
                    <th style="width: 100px;">Department</th>
                    <th style="width: 100px;">Officer</th>
                    <th style="width: 200px;">Project Name</th>
                    <th style="width: 100px;">Value (₹)</th>
                    <th style="width: 100px;">Start Date</th>
                    <th style="width: 100px;">End Date</th>
                    <?php if(auth()->user()->hasPermission('delete_projects')): ?>
                    <th style="width: 80px;">Actions</th>
                    <?php endif; ?>
                    <th style="display: none;">ID</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($project->project_no); ?></td>
                        <td><?php echo e($project->client); ?></td>
                        <td><?php echo e($project->gst); ?></td>
                        <td><?php echo e($project->department); ?></td>
                        <td><?php echo e($project->officer_name); ?></td>
                        <td><?php echo e($project->project_name); ?></td>
                        <td class="text-end"><?php echo e(number_format($project->value, 2)); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($project->start_date)->format('d/m/Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($project->end_date)->format('d/m/Y')); ?></td>
                        <td>
                            <?php if(auth()->user()->hasPermission('delete_projects')): ?>
                            <form method="POST" action="<?php echo e(route('add_project.destroy', $project->id)); ?>">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this project?')">Delete</button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td style="display: none;"><?php echo e($project->id); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="9" class="text-center">No projects found.</td></tr>
                <?php endif; ?>
        </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- jQuery UI Autocomplete -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<!-- DataTable JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable first
    $('#projectsTable').DataTable({
        responsive: false,
        scrollX: false,
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        order: [[10, 'desc']], // Sort by ID (hidden column) descending
        stateSave: true, // Save sorting state
        columnDefs: [
            { 
                targets: [0], // Project No column
                width: "100px"
            },
            { 
                targets: [1], // Client column
                width: "150px"
            },
            { 
                targets: [2], // GST Number column
                width: "120px"
            },
            { 
                targets: [3, 4], // Department and Officer columns
                width: "100px"
            },
            { 
                targets: [5], // Project Name column
                width: "200px"
            },
            { 
                targets: [6], // Value column
                className: 'text-end',
                width: "100px"
            },
            {
                targets: [7, 8], // Date columns
                className: 'text-center',
                width: "100px"
            },
            {
                targets: [9], // Actions column
                width: "80px"
            },
            {
                targets: [10], // ID column
                visible: false // Hide the ID column
            }
        ],
        language: {
            search: "Search projects:",
            lengthMenu: "Show _MENU_ projects per page",
            info: "Showing _START_ to _END_ of _TOTAL_ projects",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            }
        }
    });

    // Autocomplete for Company Name (company_name + gst_number)
    $("#company_name").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "<?php echo e(route('autocomplete.company')); ?>",
                data: { term: request.term },
                success: function (data) {
                    response(data);
                }
            });
        },
        select: function (event, ui) {
            // Fill in selected values
            $("#company_name").val(ui.item.value); // company_name
            $("#gst_number").val(ui.item.gst);     // gst_number

            // Fetch department + officer dropdown based on both values
            $.ajax({
                url: "<?php echo e(route('get.officers')); ?>",
                type: "POST",
                data: {
                    _token: "<?php echo e(csrf_token()); ?>",
                    company_name: ui.item.value,
                    gst_number: ui.item.gst
                },
                success: function (data) {
                    $("#department_officer").empty().append('<option value="">Select</option>');

                    data.forEach(function (item) {
                        $("#department_officer").append(
                            `<option data-department="${item.department}" data-officer="${item.officer_name}">${item.department} - ${item.officer_name}</option>`
                        );
                    });
                },
                error: function () {
                    alert("Error fetching officers");
                }
            });

            return false;
        },
        minLength: 2
    });

    // When dropdown selection changes, populate hidden inputs
    $("#department_officer").on('change', function () {
        var selected = $(this).find('option:selected');
        $("#department").val(selected.data('department'));
        $("#officer_name").val(selected.data('officer'));
    });

});
</script>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/company/add_project.blade.php ENDPATH**/ ?>