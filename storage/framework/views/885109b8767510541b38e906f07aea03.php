

<?php $__env->startSection('content'); ?>
<div class="container-xl px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Assignment History</h1>
            <p class="text-muted">View and filter historical employee assignments</p>
        </div>
        <a href="<?php echo e(route('assignment.index')); ?>" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Active Assignments
        </a>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter Options
                <button class="btn btn-sm btn-outline-secondary float-end" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </h5>
        </div>
        <div class="collapse show" id="filterCollapse">
            <div class="card-body">
                <form method="GET" action="<?php echo e(route('assignment.history')); ?>" id="filterForm">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" value="<?php echo e($filters['search']); ?>" 
                                   placeholder="Employee, Post, or Location">
                        </div>

                        <!-- Group Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Group</label>
                            <select name="group_id" class="form-control">
                                <option value="">All Groups</option>
                                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($group->group_id); ?>" <?php echo e($filters['group_id'] == $group->group_id ? 'selected' : ''); ?>>
                                        <?php echo e($group->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Post Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Post</label>
                            <select name="post_id" class="form-control">
                                <option value="">All Posts</option>
                                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($post->id); ?>" <?php echo e($filters['post_id'] == $post->id ? 'selected' : ''); ?>>
                                        <?php echo e($post->user); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Location Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Location</label>
                            <select name="location_id" class="form-control">
                                <option value="">All Locations</option>
                                <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($location->id); ?>" <?php echo e($filters['location_id'] == $location->id ? 'selected' : ''); ?>>
                                        <?php echo e($location->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Employee Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Employee</label>
                            <select name="employee_id" class="form-control">
                                <option value="">All Employees</option>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($user->id); ?>" <?php echo e($filters['employee_id'] == $user->id ? 'selected' : ''); ?>>
                                        <?php echo e($user->name); ?> (<?php echo e($user->employee->employee_id ?? 'N/A'); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Date From -->
                        <div class="col-md-3">
                            <label class="form-label">Unassigned From</label>
                            <input type="date" class="form-control" name="date_from" value="<?php echo e($filters['date_from']); ?>">
                        </div>

                        <!-- Date To -->
                        <div class="col-md-3">
                            <label class="form-label">Unassigned To</label>
                            <input type="date" class="form-control" name="date_to" value="<?php echo e($filters['date_to']); ?>">
                        </div>

                        <!-- Filter Buttons -->
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search me-1"></i>Filter
                            </button>
                            <a href="<?php echo e(route('assignment.history')); ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($historicalAssignments->total()); ?></h4>
                            <p class="mb-0">Total Records</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-history fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($historicalAssignments->count()); ?></h4>
                            <p class="mb-0">Current Page</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-list fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($users->count()); ?></h4>
                            <p class="mb-0">Total Employees</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0"><?php echo e($posts->count()); ?></h4>
                            <p class="mb-0">Total Posts</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-briefcase fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historical Assignments Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-history me-2"></i>Historical Assignments
                <?php if($filters['search'] || $filters['group_id'] || $filters['post_id'] || $filters['location_id'] || $filters['employee_id'] || $filters['date_from'] || $filters['date_to']): ?>
                    <span class="badge bg-primary ms-2">Filtered Results</span>
                <?php endif; ?>
            </h5>
        </div>
        <div class="card-body">
            <?php if($historicalAssignments->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Employee</th>
                                <th>Post</th>
                                <th>Group</th>
                                <th>Location</th>
                                <th>Assigned Date</th>
                                <th>Unassigned Date</th>
                                <th>Duration</th>
                                <th>Unassigned By</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $historicalAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <strong><?php echo e($assignment->employee->name ?? 'N/A'); ?></strong>
                                            <br>
                                            <small class="text-muted">ID: <?php echo e($assignment->employee->employee->employee_id ?? 'N/A'); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo e($assignment->post->user ?? 'N/A'); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo e($assignment->group->name ?? 'N/A'); ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?php echo e($assignment->location->name ?? 'N/A'); ?></span>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-plus text-success me-1"></i>
                                    <?php echo e($assignment->created_at->format('M d, Y')); ?>

                                    <br>
                                    <small class="text-muted"><?php echo e($assignment->created_at->format('h:i A')); ?></small>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-minus text-danger me-1"></i>
                                    <?php echo e($assignment->unassigned_at->format('M d, Y')); ?>

                                    <br>
                                    <small class="text-muted"><?php echo e($assignment->unassigned_at->format('h:i A')); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <?php echo e($assignment->getDurationInDays()); ?> days
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-danger rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <i class="fas fa-user-times text-white"></i>
                                        </div>
                                        <div>
                                            <strong><?php echo e($assignment->unassignedBy->name ?? 'N/A'); ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if($assignment->unassign_reason): ?>
                                        <span class="text-muted" title="<?php echo e($assignment->unassign_reason); ?>">
                                            <?php echo e(Str::limit($assignment->unassign_reason, 30)); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">No reason provided</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-info" 
                                                onclick="showAssignmentDetails(<?php echo e($assignment->id); ?>)"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="reassignEmployee(<?php echo e($assignment->id); ?>)"
                                                title="Reassign">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <p class="text-muted mb-0">
                            Showing <?php echo e($historicalAssignments->firstItem()); ?> to <?php echo e($historicalAssignments->lastItem()); ?> 
                            of <?php echo e($historicalAssignments->total()); ?> results
                        </p>
                    </div>
                    <div>
                        <?php echo e($historicalAssignments->appends(request()->query())->links()); ?>

                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Historical Assignments Found</h5>
                    <p class="text-muted">No assignments match your current filter criteria.</p>
                    <a href="<?php echo e(route('assignment.history')); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-refresh me-2"></i>Clear Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Assignment Details Modal -->
<div class="modal fade" id="assignmentDetailsModal" tabindex="-1" aria-labelledby="assignmentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignmentDetailsModalLabel">Assignment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="assignmentDetailsContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reassign Modal -->
<div class="modal fade" id="reassignModal" tabindex="-1" aria-labelledby="reassignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reassignModalLabel">Reassign Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="reassignForm" method="POST" action="<?php echo e(route('assignment.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <p>This will create a new assignment for the employee. Are you sure?</p>
                    <input type="hidden" id="reassign_employee_id" name="employee_id">
                    <input type="hidden" id="reassign_post_id" name="post_id">
                    <input type="hidden" id="reassign_group_id" name="group_id">
                    <input type="hidden" id="reassign_location_id" name="location_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Reassign Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    function showAssignmentDetails(assignmentId) {
        // This would typically make an AJAX call to get assignment details
        $('#assignmentDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
        $('#assignmentDetailsModal').modal('show');
        
        // For now, show a placeholder
        setTimeout(function() {
            $('#assignmentDetailsContent').html(`
                <div class="row">
                    <div class="col-md-6">
                        <h6>Assignment Information</h6>
                        <p><strong>Employee:</strong> <span id="detail-employee"></span></p>
                        <p><strong>Post:</strong> <span id="detail-post"></span></p>
                        <p><strong>Group:</strong> <span id="detail-group"></span></p>
                        <p><strong>Location:</strong> <span id="detail-location"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Timeline</h6>
                        <p><strong>Assigned:</strong> <span id="detail-assigned"></span></p>
                        <p><strong>Unassigned:</strong> <span id="detail-unassigned"></span></p>
                        <p><strong>Duration:</strong> <span id="detail-duration"></span></p>
                        <p><strong>Unassigned By:</strong> <span id="detail-unassigned-by"></span></p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Reason for Unassigning</h6>
                        <p id="detail-reason" class="text-muted"></p>
                    </div>
                </div>
            `);
        }, 500);
    }

    function reassignEmployee(assignmentId) {
        // This would typically make an AJAX call to get assignment data
        $('#reassignModal').modal('show');
    }

    // Auto-submit form on filter change
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const filterInputs = filterForm.querySelectorAll('select, input[type="date"]');
        
        filterInputs.forEach(input => {
            input.addEventListener('change', function() {
                filterForm.submit();
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .avatar-sm {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge {
        font-size: 0.75rem;
    }
    
    .card {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: 1px solid #e3e6f0;
    }
    
    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .btn-group .btn {
        border-radius: 0.35rem;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/dd_menu/assignment_history.blade.php ENDPATH**/ ?>