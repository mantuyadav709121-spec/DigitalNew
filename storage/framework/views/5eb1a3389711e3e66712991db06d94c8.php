

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Role Details: <?php echo e($role->display_name); ?></h5>
                    <div>
                        <?php if(auth()->user()->canAccessMenu('manage_roles')): ?>
                            <a href="<?php echo e(route('roles.edit', $role)); ?>" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Role
                            </a>
                        <?php endif; ?>
                        <a href="<?php echo e(route('roles.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Role Information</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td><span class="badge bg-primary"><?php echo e($role->name); ?></span></td>
                                </tr>
                                <tr>
                                    <td><strong>Display Name:</strong></td>
                                    <td><?php echo e($role->display_name); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td><?php echo e($role->description); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td><?php echo e($role->created_at->format('d M Y H:i')); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    <td><?php echo e($role->updated_at->format('d M Y H:i')); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Users with this Role</h6>
                            <?php if($allUsers->count() > 0): ?>
                                <?php $__currentLoopData = $allUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="card mb-2">
                                        <div class="card-body">
                                            <h6 class="card-title"><?php echo e($user->name); ?></h6>
                                            <p class="card-text"><?php echo e($user->email); ?></p>
                                            <small class="text-muted">Joined: <?php echo e($user->created_at->format('d M Y')); ?></small>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> No users assigned to this role.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-12">
                            <h6>Role Permissions</h6>
                            <div class="row">
                                <?php
                                    $groupedPermissions = $role->permissions->groupBy(function($permission) {
                                        $parts = explode('_', $permission->name);
                                        return $parts[0];
                                    });
                                ?>
                                
                                <?php $__currentLoopData = $groupedPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $groupPermissions): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0 text-capitalize"><?php echo e($group); ?></h6>
                                            </div>
                                            <div class="card-body">
                                                <?php $__currentLoopData = $groupPermissions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $permission): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="badge bg-success me-1 mb-1"><?php echo e($permission->display_name); ?></span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/roles/show.blade.php ENDPATH**/ ?>