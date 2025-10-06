

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('sub_gst.store')); ?>">
        <?php echo csrf_field(); ?>
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Company Name</label>
                <input class="form-control" list="company_list" name="company_name" id="company_name" placeholder="Search Company" required>
                <datalist id="company_list"></datalist>
            </div>

            <div class="col-md-3">
                <label>Department</label>
                <select class="form-control" name="department" required>
                    <option value="">Select Department</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($dept->department_name); ?>"><?php echo e($dept->department_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-3">
                <label>Officer Name</label>
                <input class="form-control" name="officer_name" placeholder="Officer Name" required>
            </div>

            <div class="col-md-3">
                <label>Mobile Number</label>
                <input class="form-control" name="mobile_no" placeholder="Mobile Number" required>
            </div>

            <div class="col-md-3">
                <label>Remarks</label>
                <input class="form-control" name="remarks" placeholder="Remarks" required>
            </div>

            <div class="col-md-3 mt-3">
                <button type="submit" class="btn btn-primary w-100">Save</button>
            </div>
        </div>
    </form>

    <hr>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Company</th>
                <th>Department</th>
                <th>Officer</th>
                <th>Mobile Number</th>
                <th>GST Number</th>
                <th>Remarks</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $__currentLoopData = $subGsts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->company_name); ?></td>
                <td><?php echo e($item->department); ?></td>
                <td><?php echo e($item->officer_name); ?></td>
                <td><?php echo e($item->mobile_no); ?></td>
                <td><?php echo e($item->gst_number); ?></td>
                <td><?php echo e($item->remarks); ?></td>
                <td>
                    <input type="checkbox" class="status-toggle" data-id="<?php echo e($item->id); ?>" <?php echo e($item->status ? 'checked' : ''); ?>>
                </td>
                <td>
                    <form method="POST" action="<?php echo e(route('sub_gst.delete', $item->id)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('company_name').addEventListener('input', function(event) {
    let inputValue = event.target.value.trim().toLowerCase();
    let companyList = document.getElementById('company_list');
    companyList.innerHTML = '';

    fetch('<?php echo e(route("sub_gst.fetch_companies")); ?>')
    .then(res => res.json())
    .then(companies => {
        companies.forEach(company => {
            if (company.toLowerCase().includes(inputValue)) {
                let option = document.createElement('option');
                option.value = company;
                companyList.appendChild(option);
            }
        });
    });
});

// Toggle status
$(document).on('change', '.status-toggle', function() {
    let id = $(this).data('id');
    let status = $(this).prop('checked') ? 1 : 0;

    $.post('<?php echo e(route("sub_gst.toggle_status")); ?>', {
        _token: '<?php echo e(csrf_token()); ?>',
        id: id,
        status: status
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/company/sub_gst.blade.php ENDPATH**/ ?>