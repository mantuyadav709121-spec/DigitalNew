

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>New Departments Management</h2>
        <a href="<?php echo e(route('new-departments.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Department
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Department Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Users Count</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($department->id); ?></td>
                                <td>
                                    <strong><?php echo e($department->name); ?></strong>
                                </td>
                                <td>
                                    <?php echo e($department->description ?? 'No description'); ?>

                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($department->is_active ? 'success' : 'danger'); ?>">
                                        <?php echo e($department->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo e($department->userHierarchies()->count()); ?> Users</span>
                                </td>
                                <td><?php echo e($department->created_at->format('d/m/Y H:i A')); ?></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('new-departments.show', $department->id)); ?>" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('new-departments.edit', $department->id)); ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('new-departments.toggle-status', $department->id)); ?>" 
                                              style="display: inline;">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('PATCH'); ?>
                                            <button type="submit" class="btn btn-sm btn-<?php echo e($department->is_active ? 'secondary' : 'success'); ?>" 
                                                    title="<?php echo e($department->is_active ? 'Deactivate' : 'Activate'); ?>">
                                                <i class="fas fa-<?php echo e($department->is_active ? 'pause' : 'play'); ?>"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="<?php echo e(route('new-departments.destroy', $department->id)); ?>" 
                                              style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this department?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center">No departments found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/new-departments/index.blade.php ENDPATH**/ ?>