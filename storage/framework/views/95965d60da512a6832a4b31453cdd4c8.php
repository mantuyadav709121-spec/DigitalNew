

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4 mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <?php echo e(isset($companyGst) ? 'Edit Company GST' : 'Add New Company GST'); ?>

        </div>
        <div class="card-body">
            <form action="<?php echo e(isset($companyGst) ? route('company-gst.update', $companyGst->id) : route('company-gst.store')); ?>" 
                  method="POST" id="gst_form" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php if(isset($companyGst)): ?>
                    <?php echo method_field('PUT'); ?>
                <?php endif; ?>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">GST State Code</label>
                        <select class="form-control" name="gst_state_code" id="new_category" required>
                            <option value="">Select GST code</option>
                            <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($state->state_gst); ?>" 
                                        data-state="<?php echo e($state->state_name); ?>"
                                        <?php if(isset($companyGst) && $companyGst->gst_state_code == $state->state_gst): echo 'selected'; endif; ?>>
                                    <?php echo e($state->state_gst); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">GST Number</label>
                        <input class="form-control" id="gst_number" type="text" 
                               name="gst_number" value="<?php echo e($companyGst->gst_number ?? old('gst_number')); ?>" 
                               placeholder="GST number" required>
                        <p id="gstNumber" class="text-danger d-none">Invalid GST number</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Company Name</label>
                        <input class="form-control" id="company_name" type="text" 
                               name="company_name" value="<?php echo e($companyGst->company_name ?? old('company_name')); ?>" 
                               placeholder="Company name" required>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">PAN Number</label>
                        <input class="form-control" id="pan_no" type="text" 
                               name="pan_no" value="<?php echo e($companyGst->pan_no ?? old('pan_no')); ?>" 
                               placeholder="PAN number">
                        <p id="panNumber" class="text-danger d-none">Invalid PAN number</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">TAN Number</label>
                        <input class="form-control" id="tan_no" type="text" 
                               name="tan_no" value="<?php echo e($companyGst->tan_no ?? old('tan_no')); ?>" 
                               placeholder="TAN number">
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Mobile Number</label>
                        <input class="form-control" id="mobile_no" type="text" 
                               name="mobile_no" value="<?php echo e($companyGst->mobile_no ?? old('mobile_no')); ?>" 
                               placeholder="Mobile number" required>
                        <p id="mobileNumber" class="text-danger d-none">Invalid mobile number</p>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">State Name</label>
                        <input class="form-control" id="state_name" type="text" 
                               name="state_name" value="<?php echo e($companyGst->state_name ?? old('state_name')); ?>" 
                               placeholder="State name" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Email</label>
                        <input class="form-control" id="email" type="email" 
                               name="email_id" value="<?php echo e($companyGst->email_id ?? old('email_id')); ?>" 
                               placeholder="Email" required>
                        <p id="emailError" class="text-danger d-none">Invalid email</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Pin Code</label>
                        <input class="form-control" id="pin_code" type="text" 
                               name="pin_code" value="<?php echo e($companyGst->pin_code ?? old('pin_code')); ?>" 
                               placeholder="Pin code" required>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-6">
                        <label class="small mb-1">Company Address</label>
                        <textarea class="form-control" id="address" name="company_address" 
                                  placeholder="Company address" required><?php echo e($companyGst->address ?? old('company_address')); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="small mb-1">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" 
                                  placeholder="Remarks"><?php echo e($companyGst->remarks ?? old('remarks')); ?></textarea>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">Company Established</label>
                        <input class="form-control" id="company_established" type="date" 
                               name="company_established" value="<?php echo e($companyGst->company_established ?? old('company_established')); ?>" 
                               required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">City</label>
                        <input class="form-control" id="designation" type="text" 
                               name="designation" value="<?php echo e($companyGst->designation ?? old('designation')); ?>" 
                               placeholder="Designation" required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">GST Type</label>
                        <select class="form-control" id="company_gst_type" name="company_gst_type" required>
                            <option value="GST" <?php if(isset($companyGst) && $companyGst->company_gst_type == 'GST'): echo 'selected'; endif; ?>>GST</option>
                            <option value="NON GST" <?php if(isset($companyGst) && $companyGst->company_gst_type == 'NON GST'): echo 'selected'; endif; ?>>NON GST</option>
                        </select>
                    </div>
                </div>

                <div class="form-group text-end mt-4">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#additionalModal">
                        Open Additional Info
                    </button>
                    <button type="submit" class="btn btn-primary" id="save-btn">
                        <?php echo e(isset($companyGst) ? 'Update' : 'Save'); ?>

                    </button>
                    <?php if(isset($companyGst)): ?>
                        <a href="<?php echo e(route('company-gst.index')); ?>" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>

                <!-- Additional Info Modal -->
                <div class="modal fade" id="additionalModal" tabindex="-1" aria-labelledby="additionalModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="additionalModalLabel">Additional Info</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="mobileNo">Secondary Mobile No:</label>
                                    <input type="text" class="form-control" id="mobileNo" name="modal_mobile_no" 
                                           value="<?php echo e($companyGst->companyMain->mobile_no2 ?? old('modal_mobile_no')); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="color">Color:</label>
                                    <input type="text" class="form-control" id="color" name="modal_color" 
                                           value="<?php echo e($companyGst->companyMain->color ?? old('modal_color')); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="logo">Logo:</label>
                                    <input type="file" class="form-control" id="logo" name="logo">
                                    <?php if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->logo): ?>
                                        <small>Current: <?php echo e(basename($companyGst->companyMain->logo)); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label for="header">Header:</label>
                                    <input type="file" class="form-control" id="header" name="header">
                                    <?php if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->header): ?>
                                        <small>Current: <?php echo e(basename($companyGst->companyMain->header)); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label for="footer">Footer:</label>
                                    <input type="file" class="form-control" id="footer" name="footer">
                                    <?php if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->footer): ?>
                                        <small>Current: <?php echo e(basename($companyGst->companyMain->footer)); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if(count($companyGsts) > 0): ?>
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>GST No</th>
                        <th>Company Name</th>
                        <th>State</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $companyGsts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($company->gst_number); ?></td>
                        <td><?php echo e($company->company_name); ?></td>
                        <td><?php echo e($company->state_name); ?></td>
                        <td><?php echo e($company->mobile_no); ?></td>
                        <td><?php echo e($company->email_id); ?></td>
                        <td>
                            <a href="<?php echo e(route('company-gst.edit', $company->id)); ?>" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="<?php echo e(route('company-gst.destroy', $company->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Check if in edit mode and trigger change event
        // var isEditMode = <?php echo e(isset($companyGst) ? 'true' : 'false'); ?>;
        var isEditMode = true; // or false
        if (isEditMode) {
            $('#new_category').trigger('change');
        }

        // State code change handler
        $('#new_category').change(function() {
            const selectedOption = $(this).find('option:selected');
            const stateName = selectedOption.data('state');
            $('#state_name').val(stateName);
        });

        // Form validation
        $('#gst_form').submit(function(e) {
            let isValid = true;
            
            // GST number validation
            const gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}[Z]{1}[0-9A-Z]{1}$/;
            if (!gstRegex.test($('#gst_number').val())) {
                $('#gstNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#gstNumber').addClass('d-none');
            }

            // PAN validation
            const panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
            if ($('#pan_no').val() && !panRegex.test($('#pan_no').val())) {
                $('#panNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#panNumber').addClass('d-none');
            }

            // Mobile validation
            const mobileRegex = /^[6-9]\d{9}$/;
            if (!mobileRegex.test($('#mobile_no').val())) {
                $('#mobileNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#mobileNumber').addClass('d-none');
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test($('#email').val())) {
                $('#emailError').removeClass('d-none');
                isValid = false;
            } else {
                $('#emailError').addClass('d-none');
            }

            if (!isValid) {
                e.preventDefault();
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/company/company_gst.blade.php ENDPATH**/ ?>