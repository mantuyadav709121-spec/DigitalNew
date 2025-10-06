

<?php $__env->startSection('content'); ?>
<div class="container-xl px-4 mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">Delivery Details</div>
                <div class="card-body">
                    <form action="<?php echo e(route('delivery-details.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6" style="position: relative;">
                                <label>Company Name</label>
                                <input type="text" name="company_name" id="company_name" class="form-control" autocomplete="off" required>
                                <div id="company-suggestions" class="list-group" style="display: none; position: absolute; z-index: 1000; width: 100%; max-height: 200px; overflow-y: auto; background: white; border: 1px solid #ccc; border-radius: 4px;"></div>
                            </div>
                            <div class="col-md-6">
                                <label>State</label>
                                <select name="state" class="form-control" required>
                                    <option value="">Select state</option>
                                    <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($state->state_name); ?>"><?php echo e($state->state_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label>Mobile No</label>
                                <input type="text" name="mobile_no" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label>Pin Code</label>
                                <input type="text" name="pin_code" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label>Remarks</label>
                                <input type="text" name="remarks" class="form-control">
                            </div>
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-12">
                                <label>Location</label>
                                <textarea name="location" class="form-control" required rows="3"></textarea>
                            </div>
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-12">
                                <label>Company Address</label>
                                <textarea name="company_address" class="form-control" required rows="3"></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <table class="table table-bordered" id="datatablesSimple">
                        <thead>
                            <tr>
                                <th>Company Name</th>
                                <th>State</th>
                                <th>Mobile No</th>
                                <th>Email</th>
                                <th>Pin Code</th>
                                <th>Remarks</th>
                                <th>Location</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $deliveryDetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($detail->company_name); ?></td>
                                <td><?php echo e($detail->state); ?></td>
                                <td><?php echo e($detail->mobile_no); ?></td>
                                <td><?php echo e($detail->email); ?></td>
                                <td><?php echo e($detail->pin_code); ?></td>
                                <td><?php echo e($detail->remarks); ?></td>
                                <td><?php echo e($detail->location); ?></td>
                                <td><?php echo e($detail->company_address); ?></td>
                                <td>
                                    <form action="<?php echo e(route('delivery-details.destroy', $detail->id)); ?>" method="POST" onsubmit="return confirm('Are you sure to delete?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <!-- <a href="#" class="btn btn-sm btn-warning" onclick="editDetail(<?php echo e($detail->id); ?>)">Edit</a> -->
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const companyInput = document.getElementById('company_name');
    const suggestionsDiv = document.getElementById('company-suggestions');
    let timeout;
    
    console.log('DOM loaded, companyInput:', companyInput);
    console.log('DOM loaded, suggestionsDiv:', suggestionsDiv);

    companyInput.addEventListener('input', function() {
        const query = this.value.trim();
        console.log('Input event triggered, query:', query, 'length:', query.length);
        
        // Clear previous timeout
        clearTimeout(timeout);
        
        if (query.length >= 2) {
            console.log('Starting search for:', query);
            // Debounce the search
            timeout = setTimeout(() => {
                searchCompanies(query);
            }, 300);
        } else {
            console.log('Query too short, hiding suggestions');
            hideSuggestions();
        }
    });

    function searchCompanies(query) {
        const url = `<?php echo e(route('search-companies')); ?>?query=${encodeURIComponent(query)}`;
        
        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(companies => {
                console.log('Companies received:', companies);
                showSuggestions(companies);
            })
            .catch(error => {
                console.log('Error:', error);
                hideSuggestions();
            });
    }

    function showSuggestions(companies) {
        console.log('showSuggestions called with:', companies);
        
        if (companies.length === 0) {
            console.log('No companies found, hiding suggestions');
            hideSuggestions();
            return;
        }

        console.log('Showing', companies.length, 'companies');
        suggestionsDiv.innerHTML = '';
        
        companies.forEach(company => {
            const suggestionItem = document.createElement('div');
            suggestionItem.className = 'list-group-item list-group-item-action';
            suggestionItem.style.cursor = 'pointer';
            suggestionItem.innerHTML = `
                <div class="fw-bold">${company.company_name}</div>
                <small class="text-muted">GST: ${company.gst_number} | State: ${company.state_name}</small>
            `;
            
            suggestionItem.addEventListener('click', function() {
                companyInput.value = company.company_name;
                hideSuggestions();
            });
            
            suggestionsDiv.appendChild(suggestionItem);
        });
        
        console.log('Setting suggestions display to block');
        suggestionsDiv.style.display = 'block';
    }

    function hideSuggestions() {
        suggestionsDiv.style.display = 'none';
        suggestionsDiv.innerHTML = '';
    }

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!companyInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
            hideSuggestions();
        }
    });

    // Hide suggestions on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideSuggestions();
        }
    });
});
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/delivery/delivery_details.blade.php ENDPATH**/ ?>