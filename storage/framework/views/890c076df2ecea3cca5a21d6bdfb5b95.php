

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Professional Hierarchy Management</h2>
        <div>
            <a href="<?php echo e(route('new-departments.index')); ?>" class="btn btn-info">
                <i class="fas fa-building"></i> Manage Departments
            </a>
            <a href="<?php echo e(route('hierarchy.debug')); ?>" class="btn btn-warning ms-2">
                <i class="fas fa-bug"></i> Debug Hierarchy
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>User</th>
                            <th>Location</th>
                            <th>Department</th>
                            <th>Position Level</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $hierarchies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hierarchy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($hierarchy->user->name); ?></strong><br>
                                    <small class="text-muted"><?php echo e($hierarchy->user->email); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo e($hierarchy->location->name); ?></span>
                                </td>
                                <td>
                                    <?php echo e($hierarchy->newDepartment ? $hierarchy->newDepartment->name : 'N/A'); ?>

                                </td>
                                <td>
                                    <?php
                                        $levelColors = [
                                            'administrator' => 'dark',
                                            'project_manager' => 'danger',
                                            'assistant_manager' => 'warning',
                                            'engineering_manager' => 'success',
                                            'hr_manager' => 'primary',
                                            'employee' => 'secondary'
                                        ];
                                    ?>
                                    <span class="badge bg-<?php echo e($levelColors[$hierarchy->position_level] ?? 'secondary'); ?>">
                                        <?php echo e(ucwords(str_replace('_', ' ', $hierarchy->position_level))); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php echo e($hierarchy->manager ? $hierarchy->manager->name : 'No Manager'); ?>

                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($hierarchy->is_active ? 'success' : 'danger'); ?>">
                                        <?php echo e($hierarchy->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('hierarchy.show', $hierarchy->id)); ?>" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('hierarchy.edit', $hierarchy->id)); ?>" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="<?php echo e(route('hierarchy.destroy', $hierarchy->id)); ?>" 
                                              style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this hierarchy record?')">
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
                                <td colspan="7" class="text-center">No hierarchy records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Professional Hierarchy Tree View -->
    <?php if($hierarchies->count() > 0): ?>
        <div class="card mt-4">
            <div class="card-header">
                <h5><i class="fas fa-sitemap"></i> Professional Hierarchy Overview</h5>
                <small class="text-muted">Company-wide hierarchy structure</small>
            </div>
            <div class="card-body">
                <!-- Company Administrator (Global) -->
                <?php
                    $administrators = $hierarchies->where('position_level', 'administrator');
                ?>
                
                <?php if($administrators->count() > 0): ?>
                    <div class="mb-4 border rounded p-3 bg-light">
                        <h6 class="text-dark mb-3">
                            <i class="fas fa-building"></i> Company Head Quarter
                        </h6>
                        
                        <?php $__currentLoopData = $administrators; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $admin): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-3">
                                <div class="card border-dark">
                                    <div class="card-header bg-dark text-white">
                                        <strong><i class="fas fa-crown"></i> <?php echo e($admin->user->name); ?></strong> 
                                        <span class="badge bg-warning text-dark">Company Administrator</span>
                                        <small class="float-end">Global Access</small>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-2"><strong>Email:</strong> <?php echo e($admin->user->email); ?></p>
                                        <p class="mb-2"><strong>Scope:</strong> All Locations & Departments</p>
                                        <p class="mb-0"><strong>Department:</strong> No Department (Company Head)</p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Location-wise Hierarchy -->
                <?php $__currentLoopData = $hierarchyByLocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locationId => $locationData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="mb-4 border rounded p-3">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-map-marker-alt"></i> <?php echo e($locationData['location']->name); ?>

                        </h6>
                        
                        <!-- Project Managers (Location Heads) -->
                        <?php $__currentLoopData = $locationData['project_managers']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-3">
                                <div class="card border-danger">
                                    <div class="card-header bg-danger text-white">
                                        <strong><i class="fas fa-crown"></i> <?php echo e($pm->user->name); ?></strong> 
                                        <span class="badge bg-light text-dark">Project Manager (Location Head)</span>
                                        <small class="float-end">No Department - Direct Location Head</small>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-2"><strong>Email:</strong> <?php echo e($pm->user->email); ?></p>
                                        <p class="mb-2"><strong>Location:</strong> <?php echo e($pm->location->name); ?></p>
                                        
                                        <?php
                                            // Group employees by department (same as dashboard)
                                            $employees = $locationData['employees']->groupBy(function($emp) {
                                                return $emp->newDepartment ? $emp->newDepartment->name : 'No Department';
                                            });
                                        ?>
                                        
                                        <?php if($employees->count() > 0): ?>
                                            <hr>
                                            <h6 class="text-success">Team Members Under This Project Manager:</h6>
                                            <div class="row">
                                                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $departmentName => $deptEmployees): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <div class="col-md-6 mb-3">
                                                        <div class="card border-success">
                                                            <div class="card-header bg-success text-white py-2">
                                                                <strong><?php echo e($departmentName); ?></strong>
                                                                <span class="badge bg-light text-dark"><?php echo e($deptEmployees->count()); ?> members</span>
                                                            </div>
                                                            <div class="card-body py-2">
                                                                <?php $__currentLoopData = $deptEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                                        <span>
                                                                            <strong><?php echo e($employee->user->name); ?></strong>
                                                                            <small class="text-muted">(<?php echo e(ucwords(str_replace('_', ' ', $employee->position_level))); ?>)</small>
                                                                            <?php if($employee->manager_id == $pm->user_id): ?>
                                                                                <span class="badge bg-success ms-1">Direct Report</span>
                                                                            <?php elseif($employee->manager_id === null): ?>
                                                                                <span class="badge bg-warning ms-1">Auto-assigned</span>
                                                                            <?php endif; ?>
                                                                        </span>
                                                                        <span class="badge bg-info"><?php echo e($employee->user->email); ?></span>
                                                                    </div>
                                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        <?php else: ?>
                                            <p class="text-muted mb-0">No team members assigned yet.</p>
                                            <small class="text-info">
                                                <i class="fas fa-info-circle"></i> 
                                                Employees without managers will be automatically assigned to this Project Manager.
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <!-- HR Managers (if any) -->
                        <?php $__currentLoopData = $locationData['hr_managers']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hr): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-3">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <strong><i class="fas fa-users"></i> <?php echo e($hr->user->name); ?></strong> 
                                        <span class="badge bg-light text-dark">HR Manager</span>
                                        <small class="float-end">Access to All Locations</small>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-2"><strong>Email:</strong> <?php echo e($hr->user->email); ?></p>
                                        <p class="mb-0"><strong>Department:</strong> <?php echo e($hr->newDepartment ? $hr->newDepartment->name : 'HR Department'); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <!-- Other Management Positions -->
                        <?php
                            $otherPositions = $locationData['assistant_managers']->merge($locationData['engineering_managers']);
                        ?>
                        
                        <?php if($otherPositions->count() > 0): ?>
                            <div class="mb-3">
                                <h6 class="text-warning">
                                    <i class="fas fa-user-tie"></i> Other Management Positions
                                </h6>
                                <?php $__currentLoopData = $otherPositions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="alert alert-warning mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong><?php echo e($member->user->name); ?></strong>
                                                <span class="badge bg-warning text-dark"><?php echo e(ucwords(str_replace('_', ' ', $member->position_level))); ?></span>
                                            </div>
                                            <small><?php echo e($member->user->email); ?></small>
                                        </div>
                                        <small class="text-muted">
                                            Department: <?php echo e($member->newDepartment ? $member->newDepartment->name : 'No Department'); ?>

                                        </small>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($locationData['project_managers']->count() == 0 && $locationData['hr_managers']->count() == 0 && $otherPositions->count() == 0): ?>
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                No Project Manager or HR Manager assigned to this location yet.
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hierarchy/index.blade.php ENDPATH**/ ?>