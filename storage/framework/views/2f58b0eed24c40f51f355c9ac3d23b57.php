

<?php $__env->startSection('content'); ?>
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="exampleModalLabel">Quotation created with</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="companyName" class="form-label">Company Name</label>
                    <input type="text" class="form-control" id="companyName" readonly value="<?php echo e($quotation->company_name_gst ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="projectNo" class="form-label">Project Number</label>
                    <input type="text" class="form-control" id="projectNo" readonly value="<?php echo e($quotation->project_no ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label for="quotationNo" class="form-label">Quotation Number</label>
                    <input type="text" class="form-control" id="quotationNo" readonly value="<?php echo e($quotation_no); ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="pageRefresh()">Close</button>
            </div>
        </div>
    </div>
</div>

<main>
    <div class="col-xl-8">
        <div style="width:150%; align:top;" class="card p-0">
            <div class="card-header bg-primary text-white">
                <form action="<?php echo e(route('quotations.update', $quotation_no)); ?>" id="headerForm" method="post">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    
                    <label>
                <input type="radio" name="expense_type" id="direct-checked" value="direct"
                    <?php echo e($quotation->expense_type == 'direct' ? 'checked' : ''); ?> disabled /> 
                DE

                <?php if($quotation->expense_type == 'direct'): ?>
                    <input type="text" class="rounded py-1 px-3" 
                        value="<?php echo e($quotation->sub_expense_type); ?>" readonly />
                <?php endif; ?>
            </label>

                                <label style="margin-left:1%;">
                        <input type="radio" name="expense_type" id="indirect-checked" value="indirect"
                            <?php echo e($quotation->expense_type == 'indirect' ? 'checked' : ''); ?> disabled /> 
                        IDE

                        <?php if($quotation->expense_type == 'indirect'): ?>
                            <input type="text" class="rounded py-1 px-2"
                                value="<?php echo e($quotation->sub_expense_type); ?>" readonly />
                        <?php endif; ?>
                    </label>


                    <input style="margin-left:1%;" class="rounded border border-1 border-solid border-dark" 
                        id="company_name_gst" list="company_list" type="text" name="company_name_gst" 
                        placeholder="Company Name-and GST Number" value="<?php echo e($totalquotation->company_name ?? ''); ?>" readonly/>
                    
                    <input style="margin-left:1%;" class="rounded border border-1 border-solid border-dark" 
                        id="invoice_date" type="date" name="invoice_date" placeholder="Invoice Date" 
                        value="<?php echo e($totalquotation->quotation_date ?? ''); ?>" readonly/>
                    
                    <input style="margin-left:1%;" class="rounded border border-1 border-solid border-dark" 
                        id="project_no" list="project_list" type="text" name="project_no" 
                        placeholder="Project Name" value="<?php echo e($totalquotation->project_name_no ?? ''); ?>" readonly/>
                    
                   
                    <input type="hidden" id="gst_number" name="gst_number" value="<?php echo e($totalquotation->gst_number); ?>">
            </div>

            <div class="bg-primary">
                <input style="margin-left:1%; width: 150px;" class="rounded border border-1 border-solid border-dark" 
                    autocomplete="off" id="validity" type="text" name="validity" placeholder="validity" 
                    value="<?php echo e($totalquotation->validity ?? ''); ?>" required/>
                
                <input style="margin-left:1%; width: 150px;" class="rounded border border-1 border-solid border-dark" 
                    autocomplete="off" id="delivery_days" type="text" name="delivery" placeholder="delivery days" 
                    value="<?php echo e($totalquotation->delivery_days ?? ''); ?>" required/>
                
                <input style="margin-left:1%; width: 150px;" class="rounded border border-1 border-solid border-dark" 
                    autocomplete="off" id="inquiry_no" type="text" name="inquiry_no" placeholder="inquiry no" 
                    value="<?php echo e($quotation->inquiry_no ?? ''); ?>" />
                
                <input style="margin-left:1%; width: 150px;" class="rounded border border-1 border-solid border-dark" 
                    autocomplete="off" id="inquiry_date" type="date" name="inquiry_date" placeholder="inquiry date" 
                    value="<?php echo e($totalquotation->inquiry_date ?? ''); ?>" />
            </div>
            <div class="card-footer bg-primary text-white">
                <!-- <button type="submit" class="btn btn-success">Update Header</button> -->
            </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-3 m-0 p-0">
            <div class="container ms-1">
                <form action="<?php echo e(route('quotations.update-item', 0)); ?>" id="itemForm" method="post">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="state" id="state" value="forAdd">
                    <input type="hidden" name="id" id="item_id">
                    <input type="hidden" name="quotation_no" id="item_quotation_no" value="<?php echo e($quotation_no); ?>">

                    <div class="row">
                        <div class="col-6"> 
                            <label class="form-label mt-2 p-0" for="firstName">Category:</label>
                        </div>
                        <div class="col-5"> 
                            <select class="rounded m-2 p-1" style="width:120%;" name="item_category" id="item_category">
                                <option value="">Select</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->category_name); ?>"><?php echo e($category->category_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                                            
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label mt-2 p-0" for="shortName">Subcategory:</label>
                        </div>
                        <div class="col-5">
                            <select class="rounded m-2 p-1" style="width:120%;" name="item_subcategory" id="item_subcategory">
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="small form-label  p-0 mt-3" for="shortName">Brand :</label>
                        </div>
                        <div class="col-5">
                            <input class="rounded border border-1 border-solid border-dark m-2 p-1" 
                                style="width:120%; padding: 2px; font-size: 9px;" id="brand" list="brand_list" 
                                type="text" name="brand" placeholder="Brand" value="" />
                            <datalist id="brand_list"></datalist>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="small form-label p-0 mt-3" for="shortName">Description :</label>
                        </div>
                        <div class="col-5">
                            <textarea class="rounded border border-1 border-solid border-dark m-1 p-3" 
                                style="width:120%;height: 17px;" name="description" id="description" 
                                placeholder="item and description" required></textarea>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <label class="small form-label mt-2 p-0" for="shortName"> Capacity :</label>
                        </div>
                        <div class="col-5">
                            <input class="rounded border border-1 border-solid border-dark m-2 p-2" 
                                style="width:120%; padding: 2px; font-size: 9px;" name="capacity" id="capacity" 
                                type="text" placeholder="item capacity" value="" required />
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <label class="small form-label mt-2 p-0" for="shortName">HSN :</label>
                        </div>
                        <div class="col-5">
                            <select class="rounded px-3 m-2 p-1" style="width:120%;" name="hsn" id="hsn" required>
                                <option value="">Select</option>
                                <?php $__currentLoopData = $hsnCodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hsn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($hsn->hsn_code); ?>-<?php echo e($hsn->gst_percentage); ?>">
                                        <?php echo e($hsn->hsn_code); ?> - <?php echo e($hsn->gst_percentage); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="small form-label mt-3 p-0" for="shortName">Denom :</label>
                        </div>
                        <div class="col-5">
                            <select class="rounded px-3 m-2 p-1" style="width:120%;" name="denom" id="denom" required>
                                <option value="">Select</option>
                                <?php $__currentLoopData = $denoms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $denom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($denom->denom_shortname); ?>"><?php echo e($denom->denom_shortname); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <label class="mt-3 p-0" for="shortName">Quantity:</label>
                        </div>
                        <div class="col-5">
                            <input class="rounded border border-1 border-solid border-dark m-2 p-1" 
                                oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="quantity" 
                                style="width:120%; padding: 2px; font-size: 9px;" id="quantity" 
                                type="text" placeholder="quantity" value="" required />
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <label class="mt-3 p-0" for="shortName">Selling price :</label>
                        </div>
                        <div class="col-5">
                            <input class="rounded border border-1 border-solid border-dark m-2 p-2" 
                                oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="selling_price" 
                                style="width:120%; padding: 2px; font-size: 9px;" id="selling_price" 
                                type="text" placeholder="selling price" value="" required />
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <label class="mt-3 p-0" for="shortName">Remarks :</label>
                        </div>
                        <div class="col-5">
                            <textarea class="rounded border border-1 border-solid border-dark m-2 p-3" 
                                style="width:120%;height: 17px;" name="additional_remarks" id="additional_remarks" 
                                placeholder="Remarks"></textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <input type="submit" class="btn btn-primary px-4" style="margin-top: 10px;" 
                                id="save-btn" value="Add Item">
                        </div>
                        <div class="col-5">
                            <input type="button" class="btn btn-danger px-4" style="margin-top: 30px; display:none;" 
                                onclick="cancelEdit()" id="cancel-btn" value="Cancel">
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-9 m-0 p-0">
            <div class="container bg-primary w-100 " 
                style="overflow-x:auto; max-height:57vh; min-height:57vh; overflow-y:scroll; white-space:nowrap; background-color: #007bff;">
                <div class="text-center" id="table-container">
                    <h2 class="text-white text-decoration-underline">UPDATE QUOTATION</h2>
                    <table class='table-bordered border-white small text-white m-0 p-0 my-3' id='table'>
                        <thead>
                            <tr>
                                <th>S.NO</th>
                                <th>Edit</th>
                                <th>Description</th>
                                <th>Capacity</th>
                                <th>HSN</th>
                                <th>Denom</th>
                                <th>Quantity</th>
                                <th>Selling Price</th>
                                <th>Amount</th>
                                <th>IGST</th>
                                <th>CGST</th>
                                <th>SGST</th>
                                <th>Total Amount</th>
                                <th>Item Category</th>
                                <th>Item SubCategory</th>
                                <th>Brand</th>
                                <th>Company Name GST</th>
                                <th>Additional Remarks</th>
                                <th>Expense Type</th>
                                <th>Sub Expense</th>
                                <th>Project Name</th>
                                <th>Quotation Number</th>
                                <th>Invoice date</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody class='text-white' id="table_body">
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>
                                <td>
                                    <?php if(auth()->user()->hasPermission('edit_quotations')): ?>
                                        <button onclick="setEdit('<?php echo e($item->id); ?>')" 
                                            class="edit-btn btn text-white btn-warning p-1 m-0">Edit</button>
                                    <?php endif; ?>
                                </td>
                                <td id="description_<?php echo e($item->id); ?>" onclick="openDescriptionEditor('<?php echo e($item->id); ?>')" style="cursor:pointer;"><?php echo nl2br(e($item->description)); ?></td>
                                <td id="capacity_<?php echo e($item->id); ?>"><?php echo e($item->capacity); ?></td>
                                <td id="hsn_<?php echo e($item->id); ?>"><?php echo e($item->hsn); ?></td>
                                <td id="denom_<?php echo e($item->id); ?>"><?php echo e($item->denom); ?></td>
                                <td id="quantity_<?php echo e($item->id); ?>"><?php echo e($item->quantity); ?></td>
                                <td id="selling_price_<?php echo e($item->id); ?>"><?php echo e($item->selling_price); ?></td>
                                <td id="amount_<?php echo e($item->id); ?>"><?php echo e(number_format($item->amount, 2)); ?></td>
                                <td id="igst_<?php echo e($item->id); ?>"><?php echo e(number_format($item->igst, 2)); ?></td>
                                <td id="cgst_<?php echo e($item->id); ?>"><?php echo e(number_format($item->cgst, 2)); ?></td>
                                <td id="sgst_<?php echo e($item->id); ?>"><?php echo e(number_format($item->sgst, 2)); ?></td>
                                <td id="total_amount_<?php echo e($item->id); ?>"><?php echo e(number_format($item->total_amount, 2)); ?></td>
                                <td id="item_category_<?php echo e($item->id); ?>"><?php echo e($item->item_category); ?></td>
                                <td id="item_subcategory_<?php echo e($item->id); ?>"><?php echo e($item->item_subcategory); ?></td>
                                <td id="brand_<?php echo e($item->id); ?>"><?php echo e($item->brand); ?></td>
                                <td id="company_name_gst_<?php echo e($item->id); ?>"><?php echo e($item->company_name); ?></td>
                                <td id="additional_remarks_<?php echo e($item->id); ?>"><?php echo e($item->additional_remarks); ?></td>
                                <td id="expense_type_<?php echo e($item->id); ?>"><?php echo e($item->expense_type); ?></td>
                                <td id="sub_expense_<?php echo e($item->id); ?>"><?php echo e($item->sub_expense_type); ?></td>
                                <td id="project_number_<?php echo e($item->id); ?>"><?php echo e($item->project_number); ?></td>
                                <td id="quotation_no_<?php echo e($item->id); ?>"><?php echo e($item->quotation_no); ?></td>
                                <td id="invoice_date_<?php echo e($item->id); ?>"><?php echo e($item->invoice_date); ?></td>
                                <td>
                                    <?php if(auth()->user()->hasPermission('delete_quotations')): ?>
                                        <button onclick="deleteItem('<?php echo e($item->id); ?>')" 
                                            class="delete-btn btn btn-danger p-1 m-0">Delete</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="container mt-2 bg-primary w-100 " style="max-height:20vh; min-height:20vh;">
                <div class="row gx-3 mb-3 text-white">
                    <div class="col-md-3">
                        <label class="small mb-1" for="inputLastName">IGST</label>
                        <input class="form-control p-2" id="igst" type="text" name="igst" readonly 
                            placeholder="0" value="<?php echo e(number_format($totalquotation->igst ?? 0, 2)); ?>" />
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1" for="inputFirstName">CGST</label>
                        <input class="form-control p-2" id="cgst" type="text" readonly name="cgst" 
                            placeholder="cgst" value="<?php echo e(number_format($totalquotation->cgst ?? 0, 2)); ?>" required/>
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1" for="inputEmailAddress">SGST</label>
                        <input class="form-control p-2" id="sgst" name="sgst" readonly type="text" 
                            placeholder="sgst" value="<?php echo e(number_format($totalquotation->sgst ?? 0, 2)); ?>" />
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1" for="inputEmailAddress">AMOUNT(exel gst)</label>
                        <input class="form-control p-2" id="amount" name="amount" readonly type="text" 
                            placeholder="" value="<?php echo e(number_format($totalquotation->amount ?? 0, 2)); ?>" />
                    </div>
                </div>

                <div class="row gx-3 mb-3 text-white mt-0 pt-0">
                    <div class="col-md-3 mb-2">
                        <label class="small mb-1" for="inputLastName">Round Off Amount</label>
                        <input class="form-control p-2" id="roundoff_amount" type="text" readonly 
                            name="roundoff_amount" placeholder="Round Off Amount" value="" style="color: black;" />
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1" for="inputFirstName">Actual Paid(Incl GST)</label>
                        <input class="form-control p-2" id="actual_paid" type="text" readonly name="actual_paid" 
                            placeholder="" value="<?php echo e(number_format($totalquotation->total_amount ?? 0, 2)); ?>" required/>
                    </div>
                    <div class="col-md-3">
                        <div style="margin-top:20px; margin-left:150px;">
                            <button onclick="history.back()" class="btn btn-secondary no-print me-2">Back</button>
                            <?php if($totalquotation && $totalquotation->authorized != 1 && auth()->user()->hasPermission('authorize_quotations')): ?>
                                <form action="<?php echo e(route('quotations.authorize', $quotation_no)); ?>" method="POST" style="display:inline;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn btn-success no-print" 
                                            onclick="return confirm('Are you sure you want to authorize this quotation?')">
                                        <i class="fas fa-check"></i> Authorize
                                    </button>
                                </form>
                            <?php elseif($totalquotation && $totalquotation->authorized == 1): ?>
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Authorized
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <br>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="descriptionModalLabel">Edit Description</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea id="descriptionEditor" class="form-control" rows="10"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveDescriptionBtn">Save</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    function nl2br(text) {
        return text.replace(/\n/g, '<br>');
    }

    let quotation_no = "<?php echo e($quotation_no); ?>";
    let isUpdate = false;
    
    // Set up AJAX CSRF token
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Function to set item for editing
    function setEdit(id) {
        isUpdate = true;

        // Show cancel button
        document.getElementById("cancel-btn").style.display = "inline-block";
        document.getElementById('save-btn').value = "Update Item";

        // Set form action to update route
        $('#itemForm').attr('action', "<?php echo e(url('quotations/update-item')); ?>/" + id);

        // Fill basic fields
        document.getElementById('item_id').value = id;
        const categoryText = document.getElementById(`item_category_${id}`).innerText.trim();
        const subcategoryText = document.getElementById(`item_subcategory_${id}`).innerText.trim();
        const brandText = document.getElementById(`brand_${id}`).innerText.trim();
        const descriptionText = document.getElementById(`description_${id}`).innerText.replace(/<br\s*\/?\>/gi, '\n');
        const capacityText = document.getElementById(`capacity_${id}`).innerText.trim();
        const hsnText = document.getElementById(`hsn_${id}`).innerText.trim();
        const denomText = document.getElementById(`denom_${id}`).innerText.trim();
        const quantityText = document.getElementById(`quantity_${id}`).innerText.trim();
        const sellingPriceText = document.getElementById(`selling_price_${id}`).innerText.trim();
        const remarksText = document.getElementById(`additional_remarks_${id}`).innerText.trim();

        document.getElementById("item_category").value = categoryText;
        document.getElementById("brand").value = brandText;
        document.getElementById("description").value = descriptionText;
        document.getElementById("capacity").value = capacityText;
        document.getElementById("quantity").value = quantityText;
        document.getElementById("selling_price").value = sellingPriceText;
        document.getElementById("additional_remarks").value = remarksText;

        // Populate subcategories for the category, then select the correct one
        try {
            $.ajax({
                url: "<?php echo e(route('quotations.get-subcategories')); ?>",
                type: 'POST',
                dataType: 'json',
                data: { category: categoryText, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(data) {
                    const subSelect = document.getElementById('item_subcategory');
                    // Clear existing options
                    subSelect.innerHTML = '<option value="">Select</option>';
                    if (Array.isArray(data) && data.length) {
                        data.forEach(function(sub) {
                            const opt = document.createElement('option');
                            opt.value = sub.subcategory_name || sub;
                            opt.textContent = sub.subcategory_name || sub;
                            subSelect.appendChild(opt);
                        });
                    }
                    // If the item's subcategory exists, set it. If not, add it as an option.
                    const normalized = function(s){ return (s||'').toString().trim().toLowerCase(); };
                    let matched = false;
                    Array.from(subSelect.options).forEach(function(o){
                        if (normalized(o.text) === normalized(subcategoryText)) {
                            subSelect.value = o.value;
                            matched = true;
                        }
                    });
                    if (!matched && subcategoryText) {
                        const newOpt = document.createElement('option');
                        newOpt.value = subcategoryText;
                        newOpt.textContent = subcategoryText;
                        newOpt.selected = true;
                        subSelect.appendChild(newOpt);
                    }
                },
                error: function() {
                    // Fallback: still set the subcategory value if possible
                    const subSelect = document.getElementById('item_subcategory');
                    const fallbackOpt = document.createElement('option');
                    fallbackOpt.value = subcategoryText;
                    fallbackOpt.textContent = subcategoryText;
                    fallbackOpt.selected = true;
                    subSelect.appendChild(fallbackOpt);
                }
            });
        } catch (e) {
            // ignore errors and try to set subcategory directly
            const subSelect = document.getElementById('item_subcategory');
            const fallbackOpt = document.createElement('option');
            fallbackOpt.value = subcategoryText;
            fallbackOpt.textContent = subcategoryText;
            fallbackOpt.selected = true;
            subSelect.appendChild(fallbackOpt);
        }

        // Set denom
        document.getElementById("denom").value = denomText;

        // Robust HSN selection: try to match by normalizing both option values and text
        (function robustSelectHSN(targetHsn){
            const hsnSelect = document.getElementById('hsn');
            if (!hsnSelect) return;
            const normalize = function(s){ return (s||'').toString().replace(/\s+/g,'').replace(/%/g,'').replace(/[-–—]/g,'-').toLowerCase(); };
            let found = false;
            Array.from(hsnSelect.options).forEach(function(opt){
                if (normalize(opt.value) === normalize(targetHsn) || normalize(opt.text) === normalize(targetHsn)) {
                    hsnSelect.value = opt.value;
                    found = true;
                }
            });
            if (!found && targetHsn) {
                // Add as new option and select it
                const newOpt = document.createElement('option');
                // prefer using the raw cell text as value if it's already in the desired format
                newOpt.value = targetHsn.replace(/\s+/g,'');
                newOpt.textContent = targetHsn;
                newOpt.selected = true;
                hsnSelect.appendChild(newOpt);
                hsnSelect.value = newOpt.value;
            }
        })(hsnText);
    }

    // Function to cancel editing
    function cancelEdit() {
        isUpdate = false;
        document.getElementById("cancel-btn").style.display = "none";
        document.getElementById('save-btn').value = "Add Item";
        $('#itemForm').attr('action', "<?php echo e(url('quotations/update-item')); ?>/0");
        document.getElementById('itemForm').reset();
    }

    // Function to delete item
    function deleteItem(id) {
        if (confirm("Are you sure you want to delete this item?")) {
            $.ajax({
                url: "<?php echo e(url('quotations/delete-item')); ?>/" + id,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        location.reload();
                    }
                },
                error: function(xhr) {
                    alert('Error deleting item: ' + xhr.responseText);
                }
            });
        }
    }

    // Function to show/hide expense type dropdowns
    function showInput(e) {
        let type = e.value;
        if (type === "direct") {
            document.getElementById('direct').style.display = "block";
            document.getElementById('indirect').style.display = "none";
        }
        if (type === "indirect") {
            document.getElementById('indirect').style.display = "block";
            document.getElementById('direct').style.display = "none";
        }
    }

    // Input validation function
    function validateInput(event, pattern) {
        if (!pattern.test(event.target.value)) {
            event.target.value = event.target.value.slice(0, -1);
        }
    }

    function pageLoad() {
        location.reload();
    }

    function pageRefresh(){
        location.reload();
    }

    // Handle form submission with AJAX
    $('#itemForm').on('submit', function(e) {
        e.preventDefault();

        // If adding (not updating), remove method override so request is POST
        if (!isUpdate) {
            $(this).find('input[name="_method"]').remove();
        }

        let formData = $(this).serialize();
        let url;
        let method;
        if (isUpdate) {
            url = $(this).attr('action');
            method = 'PUT';
        } else {
            url = "<?php echo e(route('quotations.add-item')); ?>";
            method = 'POST';
        }

        // Ensure CSRF token header is present (fallback to form _token)
        const csrfHeader = $('meta[name="csrf-token"]').attr('content') || $(this).find('input[name="_token"]').val();
        $.ajax({
            url: url,
            type: method,
            data: formData,
            headers: { 'X-CSRF-TOKEN': csrfHeader },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    location.reload();
                }
            },
            error: function(xhr) {
                console.error('Add item error', xhr.status, xhr.responseText);
                alert('Error: ' + xhr.responseText + ' (status ' + xhr.status + ')');
            }
        });
    });

    // Description modal editor
    let currentDescEditId = null;
    function openDescriptionEditor(id) {
        currentDescEditId = id;
        const cell = document.getElementById(`description_${id}`);
        if (!cell) return;
        const text = cell.innerHTML.replace(/<br\s*\/?\>/gi, '\n').replace(/&amp;/g, '&');
        document.getElementById('descriptionEditor').value = text;
        const modal = new bootstrap.Modal(document.getElementById('descriptionModal'));
        modal.show();
    }

    document.getElementById('saveDescriptionBtn').addEventListener('click', function() {
        // allow saving either from table cell edit (id) or from form textarea ('form')
        if (currentDescEditId === null) return;
        const value = document.getElementById('descriptionEditor').value;
        // always set form input value
        const descField = document.getElementById('description');
        if (descField) descField.value = value;
        // if editing a table cell, update it
        if (currentDescEditId !== 'form') {
            const cell = document.getElementById(`description_${currentDescEditId}`);
            if (cell) cell.innerHTML = nl2br(value);
        }
        const modalEl = document.getElementById('descriptionModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();
        currentDescEditId = null;
    });

    // Open description modal when clicking the form textarea
    (function(){
        const descField = document.getElementById('description');
        if (!descField) return;
        descField.addEventListener('click', function() {
            currentDescEditId = 'form';
            document.getElementById('descriptionEditor').value = descField.value;
            const modal = new bootstrap.Modal(document.getElementById('descriptionModal'));
            modal.show();
        });
    })();

    // When category changes, fetch subcategories and populate select
    (function(){
        const catSelect = document.getElementById('item_category');
        if (!catSelect) return;
        catSelect.addEventListener('change', function() {
            const selectedCategory = this.value;
            $.ajax({
                url: "<?php echo e(route('quotations.get-subcategories')); ?>",
                type: 'POST',
                dataType: 'json',
                data: { category: selectedCategory, _token: $('meta[name="csrf-token"]').attr('content') },
                success: function(data) {
                    const subSelect = document.getElementById('item_subcategory');
                    subSelect.innerHTML = '<option value="">Select</option>';
                    if (Array.isArray(data)) {
                        data.forEach(function(sub) {
                            const opt = document.createElement('option');
                            opt.value = sub.subcategory_name || sub;
                            opt.textContent = sub.subcategory_name || sub;
                            subSelect.appendChild(opt);
                        });
                    }
                },
                error: function(xhr) {
                    console.error('Error fetching subcategories', xhr);
                }
            });
        });
    })();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/quotations/edit.blade.php ENDPATH**/ ?>