

<?php $__env->startSection('content'); ?>
<div class="container-xl px-4 mt-4">
    <!-- Nav tabs -->
    <nav class="nav nav-borders">
        <a class="nav-link active ms-0" href="#">Profile</a>
        <a class="nav-link" href="#">Billing</a>
        <a class="nav-link" href="#">Security</a>
        <a class="nav-link" href="#">Notifications</a>
    </nav>
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-8">
            <!-- Add/Edit Department Form -->
            <div class="card mb-4" style="width:150%;">
                <div class="card-header">Add Department</div>
                <div class="card-body">
                    <form id="department_form" method="POST" action="<?php echo e(route('department.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="id" id="edit_id">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-4">
                                <label class="small mb-1" for="department_name">Department Name</label>
                                <input class="form-control" name="department_name" id="department_name" type="text" placeholder="Department Name" required />
                                <div class="invalid-feedback" id="departmentNameError"></div>
                            </div>
                            <div class="col-md-4">
                                <label class="small mb-1" for="description">Description</label>
                                <input class="form-control" name="description" id="description" type="text" placeholder="Description" required />
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Add Department">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Department List -->
        <div class="container-fluid px-4">
            <div class="card">
                <div class="card-body">
                    <?php if($departments->count()): ?>
                        <table class="table table-bordered" id="datatablesSimple">
                            <thead>
                                <tr>
                                    <th>Department Name</th>
                                    <th>Description</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr id="row_<?php echo e($dept->id); ?>">
                                    <td><span id="name_<?php echo e($dept->id); ?>"><?php echo e($dept->department_name); ?></span></td>
                                    <td><span id="desc_<?php echo e($dept->id); ?>"><?php echo e($dept->description); ?></span></td>
                                    <td><?php echo e($dept->created_at->format('d-m-Y')); ?></td>
                                    <td>
                                        <button class="btn btn-outline-primary btn-sm edit-btn" data-id="<?php echo e($dept->id); ?>">Edit</button>
                                        <form action="<?php echo e(route('department.destroy', $dept->id)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure to delete this item?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p>No departments found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Edit and Form Prefill -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                let id = this.dataset.id;
                let name = document.getElementById(`name_${id}`).innerText;
                let desc = document.getElementById(`desc_${id}`).innerText;

                document.getElementById('edit_id').value = id;
                document.getElementById('department_name').value = name;
                document.getElementById('description').value = desc;
                document.getElementById('save-btn').value = "Update Department";
                document.getElementById('department_form').action = "<?php echo e(route('department.update')); ?>";
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });

        // Only allow alphabets and spaces in department name
        document.getElementById('department_name').addEventListener("input", function () {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/dd_menu/department.blade.php ENDPATH**/ ?>