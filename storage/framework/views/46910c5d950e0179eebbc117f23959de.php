

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Review</h1>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('it.employees.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Employees
            </a>
            <a href="<?php echo e(route('it.dashboard')); ?>" class="btn btn-info">
                <i class="fas fa-tachometer-alt me-2"></i>IT Dashboard
            </a>
        </div>
    </div>

    <!-- Employee Details -->
    <div class="row">
        <!-- Basic Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i>Employee Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Employee ID:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->employee_id); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Full Name:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->name); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Email:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->email); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Date of Joining:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->date_of_joining ? $employee->date_of_joining->format('d M Y') : 'N/A'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Work Location:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->location->name ?? 'N/A'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Department:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->department->name ?? 'N/A'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Role/Position:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->role->display_name ?? 'N/A'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Job Title:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->designation ?? 'N/A'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Reporting Manager:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->manager->name ?? 'N/A'); ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Salary (Annual):</label>
                                <p class="form-control-plaintext"><?php echo e($employee->salary ? '₹' . number_format($employee->salary, 2) : 'N/A'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status & Actions -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-cogs me-2"></i>Status & Actions
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Current Status -->
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Current Status:</label>
                        <div class="mt-2">
                            <?php if($employee->approval_status == 'pending_it'): ?>
                                <span class="badge badge-warning badge-lg">
                                    <i class="fas fa-clock me-1"></i>Pending IT Approval
                                </span>
                            <?php elseif($employee->approval_status == 'approved'): ?>
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-check-circle me-1"></i>Approved
                                </span>
                            <?php elseif($employee->approval_status == 'rejected'): ?>
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-times-circle me-1"></i>Rejected
                                </span>
                            <?php else: ?>
                                <span class="badge badge-secondary badge-lg">
                                    <i class="fas fa-question-circle me-1"></i><?php echo e(ucfirst($employee->approval_status)); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- User Account Status -->
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">User Account:</label>
                        <div class="mt-2">
                            <?php if($employee->user && $employee->user->is_active): ?>
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-user-check me-1"></i>Active
                                </span>
                            <?php elseif($employee->user): ?>
                                <span class="badge badge-warning badge-lg">
                                    <i class="fas fa-user-clock me-1"></i>Inactive
                                </span>
                            <?php else: ?>
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-user-times me-1"></i>No Account
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Created Information -->
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Created By:</label>
                        <p class="form-control-plaintext"><?php echo e($employee->creator->name ?? 'System'); ?></p>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Created At:</label>
                        <p class="form-control-plaintext"><?php echo e($employee->created_at->format('d M Y, h:i A')); ?></p>
                    </div>

                    <?php if($employee->approved_by_it_at): ?>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Approved At:</label>
                        <p class="form-control-plaintext"><?php echo e($employee->approved_by_it_at->format('d M Y, h:i A')); ?></p>
                    </div>
                    <?php endif; ?>

                    <?php if($employee->rejection_reason): ?>
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Rejection Reason:</label>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i><?php echo e($employee->rejection_reason); ?>

                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Buttons -->
            <?php if($employee->approval_status == 'pending_it'): ?>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-tasks me-2"></i>IT Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <form action="<?php echo e(route('it.employees.approve', $employee)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-success btn-block" 
                                    onclick="return confirm('Are you sure you want to approve this employee?')">
                                <i class="fas fa-check me-2"></i>Approve Employee
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal" data-bs-target="#rejectModal">
                            <i class="fas fa-times me-2"></i>Reject Employee
                        </button>
                    </div>
                </div>
            </div>
            <?php elseif($employee->approval_status == 'approved'): ?>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-check-circle me-2"></i>Employee Approved
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Employee Approved!</strong> This employee has been approved and their user account is active.
                    </div>
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('hierarchy.index')); ?>" class="btn btn-info btn-block">
                            <i class="fas fa-sitemap me-2"></i>View in Hierarchy
                        </a>
                    </div>
                </div>
            </div>
            <?php elseif($employee->approval_status == 'rejected'): ?>
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-times-circle me-2"></i>Employee Rejected
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Employee Rejected!</strong> This employee has been rejected and their user account is inactive.
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- User Account Information -->
    <?php if($employee->user): ?>
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-circle me-2"></i>User Account Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">User ID:</label>
                                <p class="form-control-plaintext"><?php echo e($employee->user->id); ?></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Account Status:</label>
                                <p class="form-control-plaintext">
                                    <?php if($employee->user->is_active): ?>
                                        <span class="badge badge-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Inactive</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Last Login:</label>
                                <p class="form-control-plaintext">
                                    <?php echo e($employee->user->last_login_at ? $employee->user->last_login_at->format('d M Y, h:i A') : 'Never'); ?>

                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Activated At:</label>
                                <p class="form-control-plaintext">
                                    <?php echo e($employee->user->activated_at ? $employee->user->activated_at->format('d M Y, h:i A') : 'Not Activated'); ?>

                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Email Verified:</label>
                                <p class="form-control-plaintext">
                                    <?php if($employee->user->email_verified_at): ?>
                                        <span class="badge badge-success">Verified</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">Not Verified</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">User Roles:</label>
                                <p class="form-control-plaintext">
                                    <?php if($employee->user->roles->count() > 0): ?>
                                        <?php $__currentLoopData = $employee->user->roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge badge-info me-1"><?php echo e($role->display_name); ?></span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">No Roles</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- Reject Modal -->
<?php if($employee->approval_status == 'pending_it'): ?>
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Reject Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo e(route('it.employees.reject', $employee)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="rejection_reason" class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea class="form-control <?php $__errorArgs = ['rejection_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                  id="rejection_reason" name="rejection_reason" rows="4" 
                                  placeholder="Please provide a reason for rejection..." required><?php echo e(old('rejection_reason')); ?></textarea>
                        <?php $__errorArgs = ['rejection_reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-times me-2"></i>Reject Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/it/employees/show.blade.php ENDPATH**/ ?>