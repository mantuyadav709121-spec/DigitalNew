 

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <form method="POST" action="<?php echo e(route('purchase_total.filter')); ?>" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>

                <!-- Financial Year -->
                <select style="width:120px;" class="rounded border border-dark p-1" id="financial_year" name="financial_year">
                    <option value="">Financial Year</option>
                    <?php $__currentLoopData = $financialYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($fy); ?>" <?php echo e($fy == $currentFinancialYear ? 'selected' : ''); ?>><?php echo e($fy); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <!-- Month -->
                <select style="width:120px;" class="rounded border border-dark p-1" id="invoice_month" name="invoice_month">
                    <option value="">Month</option>
                    <?php $__currentLoopData = ['January','February','March','April','May','June','July','August','September',
                              'October','November','December']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($month); ?>"><?php echo e($month); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <!-- Company Name with GST -->
                <input style="width:220px;" class="rounded border border-dark"
                       id="company_name_gst" list="company_list" type="text"
                       name="company_name_gst" placeholder="Company Name - GST" value=""/>
                <datalist id="company_list">
                    <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($company->company_name_gst); ?>">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </datalist>

                <!-- Invoice No -->
                <input style="margin-left:10px; width:120px;" class="rounded border border-dark"
                       id="invoice_no" type="text" name="invoice_no" placeholder="Invoice No" value=""/>

                <!-- Date Range -->
                <input style="margin-left:10px; width:120px;" class="rounded border border-dark"
                       id="invoice_date1" type="date" name="invoice_date1"/>
                To
                <input style="margin-left:10px; width:120px;" class="rounded border border-dark"
                       id="invoice_date2" type="date" name="invoice_date2"/>

                <!-- Search button -->
                <input style="margin-left:15px; margin-top:15px; width:75px;"
                       class="bg-success text-white border-0" type="submit" value="SEARCH">
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="purchaseTotalTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Payment</th>
                            <th>Company Name</th>
                            <th>Invoice No</th>
                            <th>Invoice Date</th>
                            <th>IGST</th>
                            <th>CGST</th>
                            <th>SGST</th>
                            <th>Amount</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Actions</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center"><?php echo e($invoice->id); ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-success btn-pay" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#paymentModal"
                                            data-invoice-id="<?php echo e($invoice->id); ?>"
                                            data-total-amount="<?php echo e($invoice->total_amount); ?>"
                                            data-paid-amount="<?php echo e($invoice->pay_amount ?? 0); ?>"
                                            data-company-name="<?php echo e($invoice->company_name_gst); ?>">
                                        <i class="fas fa-credit-card"></i> Pay
                                    </button>
                                </td>
                                <td><?php echo e($invoice->company_name_gst); ?></td>
                                <td><?php echo e($invoice->invoice_no ?? $invoice->quotation_no); ?></td>
                                <td><?php echo e(\Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y')); ?></td>
                                <td class="text-end">₹<?php echo e(number_format($invoice->igst, 2)); ?></td>
                                <td class="text-end">₹<?php echo e(number_format($invoice->cgst, 2)); ?></td>
                                <td class="text-end">₹<?php echo e(number_format($invoice->sgst, 2)); ?></td>
                                <td class="text-end">₹<?php echo e(number_format($invoice->amount, 2)); ?></td>
                                <td class="text-end fw-bold">₹<?php echo e(number_format($invoice->total_amount, 2)); ?></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary btn-paid-amount" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#paymentDetailsModal"
                                            data-invoice-id="<?php echo e($invoice->id); ?>"
                                            data-paid-amount="<?php echo e($invoice->pay_amount ?? 0); ?>">
                                        ₹<?php echo e(number_format($invoice->pay_amount ?? 0, 2)); ?>

                                    </button>
                                </td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('purchase_total.edit', $invoice->id)); ?>"
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-info btn-view-details" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#purchaseDetailsModal"
                                            data-invoice-id="<?php echo e($invoice->id); ?>"
                                            data-company-name="<?php echo e($invoice->company_name_gst); ?>"
                                            data-invoice-no="<?php echo e($invoice->invoice_no ?? $invoice->quotation_no); ?>">
                                        <i class="fas fa-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="13" class="text-center">No data found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Financial Year Summary</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary"><?php echo e($invoices->count()); ?></h4>
                                <p class="mb-0">Total Purchase Invoices</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-success">₹<?php echo e(number_format($invoices->sum('total_amount'), 2)); ?></h4>
                                <p class="mb-0">Total Purchase Amount</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary">₹<?php echo e(number_format($invoices->sum('pay_amount'), 2)); ?></h4>
                                <p class="mb-0">Total Paid Amount</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-warning">₹<?php echo e(number_format($invoices->sum('total_amount') - $invoices->sum('pay_amount'), 2)); ?></h4>
                                <p class="mb-0">Total Due Amount</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Purchase Details Modal -->
    <div class="modal fade" id="purchaseDetailsModal" tabindex="-1" aria-labelledby="purchaseDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="purchaseDetailsModalLabel">Purchase Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="purchaseDetailsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Item</th>
                                    <th>HSN</th>
                                    <th>Rate</th>
                                    <th>Quantity</th>
                                    <th>Consumption QTY</th>
                                    <th>Balance QTY</th>
                                    <th>Location</th>
                                    <th>Address</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="purchaseDetailsBody">
                                <!-- Content will be populated via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Expense Modal (Same as purchase_expense.blade.php) -->
    <div class="modal fade" id="expenseModal" tabindex="-1" aria-labelledby="expenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="expenseModalLabel">Update Consumption Details</h5>
                    <table class="text-white ms-4">
                        <thead>
                            <tr>
                                <th class="px-3">Rate</th>
                                <th class="px-3">Qty purchase</th>
                                <th class="px-3">Qty balance</th>
                                <th class="px-3">HSN/GST%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-3"><span id="available_rate" class="form-label">0.00</span></td>
                                <td class="px-3"><span id="available_quantity" class="form-label">0.00</span></td>
                                <td class="px-3"><span id="balance_quantity" class="form-label">0.00</span></td>
                                <td class="px-3"><span id="available_hsn" class="form-label">-</span></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('project-expenses.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="purchase_invoice_id" id="item_id">
                        <input type="hidden" name="hsn_code" id="hsn_code">
                        <input type="hidden" name="new_description" id="new_description">
                        <input type="hidden" name="denom" id="denom">
                        <input type="hidden" name="company_gst_number" id="company_gst_number">
                        <input type="hidden" name="company_gst_state_code" id="company_gst_state_code">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Company Name</label>
                                <input class="form-control" id="company_name" type="text" name="company_name" list="company1_list" required>
                                <datalist id="company1_list">
                                    <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($company->company_name_gst); ?>">
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </datalist>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Project Name</label>
                                <input class="form-control" id="project" list="project_list" type="text" required>
                                <datalist id="project_list"></datalist>

                                <!-- Hidden fields for actual values -->
                                <input type="hidden" name="project_name" id="project_name">
                                <input type="hidden" name="project_no" id="project_no">
                                <input type="hidden" name="gst" id="gst">
                            </div>

                            <div class="col-md-3">
                                <label class="small mb-1">Project Expense</label>
                                <select class="form-control" name="project_expense" id="project_expense" required>
                                    <option value="unknown">Unknown</option>
                                    <option value="include">Include</option>
                                    <option value="additional">Additional</option>
                                    <option value="general">General</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Rate</label>
                                <input class="form-control" id="rate" type="number" step="0.01" onchange="calculateAmount()" name="rate" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Quantity</label>
                                <input class="form-control" id="quantity" type="number" step="0.01" onchange="calculateAmount(); validateQuantity();" name="quantity" required>
                                <div id="quantity_error" class="text-danger small" style="display: none;">Add valid Qty</div>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">CGST</label>
                                <input class="form-control" id="cgst" type="number" step="0.01" name="cgst" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">SGST</label>
                                <input class="form-control" id="sgst" type="number" step="0.01" name="sgst" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">IGST</label>
                                <input class="form-control" id="igst" type="number" step="0.01" name="igst" readonly>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Amount</label>
                                <input class="form-control" id="amount" type="number" step="0.01" name="amount" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Total Amount</label>
                                <input class="form-control" id="total_amount" type="number" step="0.01" name="total_amount" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Delivery Challan</label>
                                <input class="form-control" id="delivery_challan" type="file" name="delivery_challan">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Date</label>
                                <input class="form-control" id="date" type="date" name="date" required>
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="saveBtn">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Consumption History Modal -->
    <div class="modal fade" id="consumptionHistoryModal" tabindex="-1" aria-labelledby="consumptionHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5">Item Consumption History</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Company Name</th>
                                <th>Project Name</th>
                                <th>QTY</th>
                                <th>Rate</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Download</th>
                                <th>Action</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody id="consumptionHistoryBody">
                            <!-- Content will be populated via JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Consumption Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Item Consumed</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('project-expenses.update')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Company Name</label>
                                <input class="form-control" id="edit_company_name" type="text" name="edit_company_name" readonly />
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">HSN Code</label>
                                <input class="form-control" type="text" name="edit_hsn_code" id="edit_hsn_code">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Rate</label>
                                <input class="form-control" id="edit_rate" type="text" onchange="editInputChange()" name="edit_rate"/>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Quantity</label>
                                <input class="form-control" id="edit_quantity" onchange="editInputChange()" type="text" name="edit_quantity"/>
                            </div>
                            <input type="hidden" name="edit_igst" id="edit_igst">
                            <input type="hidden" name="edit_sgst" id="edit_sgst">
                            <input type="hidden" name="edit_cgst" id="edit_cgst">
                            <input type="hidden" name="real_qty" id="real_qty">
                            <input type="hidden" name="purchase_id" id="purchase_id">
                            <input type="hidden" name="real_id" id="real_id">
                            <input type="hidden" name="edit_company_gst_state_code" id="edit_company_gst_state_code">
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Amount</label>
                                <input class="form-control" id="edit_amount" type="text" name="edit_amount" readonly/>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Total Amount</label>
                                <input class="form-control" id="edit_total_amount" type="text" name="edit_total_amount" readonly/>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Delivery Challan</label>
                                <input class="form-control" id="edit_challan" type="file" name="edit_challan"/>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title text-white" id="paymentModalLabel">Payment Box</h5>
                    <table style="margin-left:40%;" class="text-white" style="border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th scope="col" style="padding-left: 1.5rem;">Amount</th>
                                <th scope="col" style="padding-left: 1.5rem;">Paid</th>
                                <th scope="col" style="padding-left: 1.5rem;">Due</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="padding-left: 1.5rem;"><label id="label1" class="form-label">₹0.00</label></td>
                                <td style="padding-left: 1.5rem;"><label id="label2" class="form-label">₹0.00</label></td>
                                <td style="padding-left: 1.5rem;"><label id="label3" class="form-label">₹0.00</label></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo e(route('purchase.payment.store')); ?>" method="POST" id="paymentForm" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="item_id" id="payment_item_id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_date" class="form-label">Payment Date</label>
                                    <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="payment_mode" class="form-label">Payment Mode</label>
                                    <select class="form-control" name="payment_mode" id="payment_mode" required onchange="updateAccountHolders()">
                                        <option value="">Select payment mode</option>
                                        <?php $__currentLoopData = $paymentModes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($mode->payment_mode); ?>"><?php echo e($mode->payment_mode); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="account_no" class="form-label">Account Holder</label>
                                    <select class="form-control" name="account_holder" id="account_holder" required>
                                        <option value="">Select account holder</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount</label>
                                    <input type="number" class="form-control" step="0.01" name="amount" id="payment_amount" required onblur="validatePaymentAmount()">
                                    <p id="pamount" style="color: red; display: none;">Invalid amount</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="refrence_no" class="form-label">Reference No</label>
                                    <input type="text" class="form-control" name="refrence_no" id="refrence_no">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="remarks" class="form-label">Remarks</label>
                                    <textarea style="height:10px;" class="form-control" name="remarks" id="remarks" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="upload" class="form-label">Upload</label>
                                    <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" name="upload" id="upload">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="submitPaymentForm()">Save Payment</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Details Modal -->
    <div class="modal fade" id="paymentDetailsModal" tabindex="-1" aria-labelledby="paymentDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white" id="paymentDetailsModalLabel">Payment Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Payment Status Display -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body py-3">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-credit-card text-primary me-3 fs-4"></i>
                                            <div>
                                                <h6 class="mb-0 text-muted">Overall Payment Status</h6>
                                                <span id="overallPaymentStatus">
                                                    <span class="badge bg-secondary fs-6">Loading...</span>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Status based on total paid vs invoice amount
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered" id="paymentDetailsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>Payment Date</th>
                                    <th>Payment Mode</th>
                                    <th>Account Holder</th>
                                    <th>Amount</th>
                                    <th>Reference No</th>
                                    <th>Remarks</th>
                                    <th>Download</th>
                                </tr>
                            </thead>
                            <tbody id="paymentDetailsBody">
                                <!-- Content will be populated via JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<style>
/* Ensure buttons remain visible */
.btn-view-details, .btn-primary {
    display: inline-block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* Fix any DataTables button styling issues */
.dataTables_wrapper .btn {
    display: inline-block !important;
}

/* Ensure all columns are visible */
#purchaseTotalTable {
    width: 100% !important;
    table-layout: auto !important;
}

#purchaseTotalTable th,
#purchaseTotalTable td {
    white-space: nowrap;
    overflow: visible;
}

/* Make sure Action and View columns are visible */
#purchaseTotalTable th:nth-child(9),
#purchaseTotalTable th:nth-child(10),
#purchaseTotalTable td:nth-child(9),
#purchaseTotalTable td:nth-child(10) {
    display: table-cell !important;
    visibility: visible !important;
}
</style>

<script>
// Function to attach button event handlers
function attachButtonHandlers() {
    // Remove existing handlers to prevent duplicates
    $('.btn-view-details').off('click');
    
    // Attach click handler for view buttons
    $('.btn-view-details').on('click', function() {
        const invoiceId = $(this).data('invoice-id');
        const companyName = $(this).data('company-name');
        const invoiceNo = $(this).data('invoice-no');
        
        // Update modal title
        $('#purchaseDetailsModalLabel').text(`Purchase Details - ${companyName} (${invoiceNo})`);
        
        // Clear previous data and show loading
        $('#purchaseDetailsBody').empty();
        $('#purchaseDetailsBody').append('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading purchase details...</td></tr>');
        
        // Fetch purchase details
        fetch(`/purchase-total/${invoiceId}/details`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                $('#purchaseDetailsBody').empty();
                
                // Check if there's an error in the response
                if (data.error) {
                    $('#purchaseDetailsBody').append(`<tr><td colspan="9" class="text-center text-danger">${data.error}</td></tr>`);
                    return;
                }
                
                if (data.length > 0) {
                    data.forEach(item => {
                        const balanceQty = parseFloat(item.quantity || 0) - parseFloat(item.sell_quantity || 0);
                        const row = `
                            <tr>
                                <td>${item.description || ''}</td>
                                <td>${item.hsn || ''}</td>
                                <td class="text-end">₹${parseFloat(item.cost_price || 0).toFixed(2)}</td>
                                <td class="text-end">${parseFloat(item.quantity || 0).toFixed(2)}</td>
                                <td class="text-center">
                                    <button class="btn btn-outline-secondary btn-sm btn-consumption" 
                                            data-expense-id="${item.id}">
                                        ${parseFloat(item.sell_quantity || 0).toFixed(2)}
                                    </button>
                                </td>
                                <td class="text-end">${balanceQty.toFixed(2)}</td>
                                <td>${item.location || ''}</td>
                                <td>${item.address ? item.address.substring(0, 20) + '...' : ''}</td>
                                <td class="text-center">
                                    ${balanceQty > 0 ? 
                                        `<button class="btn btn-sm btn-transparent-dark me-2 edit-btn"
                                                data-bs-toggle="modal" data-bs-target="#expenseModal"
                                                data-id="${item.id}"
                                                data-hsn="${item.hsn || ''}"
                                                data-quantity="${item.quantity || 0}"
                                                data-rate="${item.cost_price || 0}"
                                                data-description="${item.description ? item.description.replace(/"/g, '&quot;') : ''}"
                                                data-denom="${item.denom || ''}"
                                                data-sellquantity="${item.sell_quantity || 0}"
                                                onclick="setInvoiceDataFromButton(this)">
                                            <i class="fas fa-edit"></i>
                                        </button>` :
                                        `<button class="btn btn-sm btn-transparent-dark me-2" disabled>
                                            <i class="fas fa-edit"></i>
                                        </button>`
                                    }
                                </td>
                            </tr>
                        `;
                        $('#purchaseDetailsBody').append(row);
                    });
                    
                    // Re-attach consumption history button handlers
                    attachConsumptionHandlers();
                } else {
                    $('#purchaseDetailsBody').append('<tr><td colspan="9" class="text-center">No purchase details found for this invoice</td></tr>');
                }
            })
            .catch(error => {
                console.error('Error fetching purchase details:', error);
                $('#purchaseDetailsBody').empty();
                $('#purchaseDetailsBody').append(`<tr><td colspan="9" class="text-center text-danger">Error loading data: ${error.message}</td></tr>`);
            });
    });
}

$(document).ready(function() {
    // Small delay to ensure DOM is fully loaded
    setTimeout(function() {
        // Initialize DataTable with enhanced features
        $('#purchaseTotalTable').DataTable({
        responsive: false,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        order: [[0, 'desc']], // Sort by ID descending by default
        columnDefs: [
            {
                targets: [5, 6, 7, 8, 9], // IGST, CGST, SGST, Amount, Total Amount columns
                className: 'text-end'
            },
            {
                targets: [0], // ID column - make it orderable and searchable
                className: 'text-center',
                orderable: true,
                searchable: true
            },
            {
                targets: [1, 10, 11, 12], // Payment, Paid Amount, Actions and View columns
                className: 'text-center',
                orderable: false,
                searchable: false
            },
            {
                targets: [4], // Invoice Date column
                type: 'date',
                render: function(data, type, row) {
                    if (type === 'sort' || type === 'type') {
                        // Convert DD-MM-YYYY to YYYY-MM-DD for proper sorting
                        const parts = data.split('-');
                        if (parts.length === 3) {
                            return parts[2] + '-' + parts[1] + '-' + parts[0];
                        }
                    }
                    return data; // Return original format for display
                }
            }
        ],
        language: {
            search: "Search invoices:",
            lengthMenu: "Show _MENU_ entries per page",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "No entries found",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            },
            emptyTable: "No invoice data available"
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        initComplete: function() {
            // Add custom styling to search box
            $('.dataTables_filter input').addClass('form-control form-control-sm');
            $('.dataTables_length select').addClass('form-select form-select-sm');
            
            // Re-attach button event handlers after DataTables initialization
            attachButtonHandlers();
        },
        drawCallback: function() {
            // Re-attach handlers after each table redraw
            attachButtonHandlers();
        }
    });
    }, 100); // End of setTimeout

    // Form values are preserved by the server-side form submission


    // Fetch projects and GST data when company changes (same as purchase_expense.blade.php)
    $('#company_name').on('change input', function () {
        const company = $(this).val();
        if (!company) return;

        // Fetch projects
        fetch(`<?php echo e(route('projects.by_company')); ?>?company_name=${encodeURIComponent(company)}`)
            .then(res => res.json())
            .then(data => {
                const datalist = $('#project_list');
                datalist.empty();

                if (Array.isArray(data)) {
                    data.forEach(p => {
                        $('#project_list').append(
                            `<option value="${p.project_name} - ${p.project_no}" 
                                    data-name="${p.project_name}" 
                                    data-no="${p.project_no}"
                                    data-gst="${p.gst}"></option>`
                        );
                    });
                }
            })
            .catch(err => console.error('Error fetching projects:', err));

        // Fetch company GST data
        fetch(`<?php echo e(route('company.gst.data')); ?>?company_name=${encodeURIComponent(company)}`)
            .then(res => res.json())
            .then(data => {
                if (data.gst_number) {
                    $('#company_gst_number').val(data.gst_number);
                    $('#company_gst_state_code').val(data.gst_state_code);
                }
            })
            .catch(err => console.error('Error fetching GST data:', err));
    });

    // When user selects a project
    $('#project').on('input', function () {
        const value = $(this).val();
        const option = $(`#project_list option[value="${value}"]`);

        if (option.length) {
            $('#project_name').val(option.data('name'));
            $('#project_no').val(option.data('no'));
            $('#gst').val(option.data('gst'));
        } else {
            $('#project_name').val('');
            $('#project_no').val('');
            $('#gst').val('');
        }
    });
});

// Attach consumption handlers for dynamically loaded content
function attachConsumptionHandlers() {
    $('.btn-consumption').off('click').on('click', function() {
        const expenseId = $(this).data('expense-id');
        const button = $(this);
        const originalText = button.html();
        
        button.prop('disabled', true);
        button.html('<i class="fas fa-spinner fa-spin"></i> Loading...');
        
        showConsumptionHistory(expenseId);
        
        setTimeout(() => {
            button.prop('disabled', false);
            button.html(originalText);
        }, 1000);
    });
}

// Functions from purchase_expense.blade.php
function setInvoiceDataFromButton(button) {
    const id = $(button).data('id');
    const hsn = $(button).data('hsn');
    const quantity = parseFloat($(button).data('quantity')) || 0;
    const rate = parseFloat($(button).data('rate')) || 0;
    const description = $(button).data('description') || '';
    const denom = $(button).data('denom') || '';
    const sellQuantity = parseFloat($(button).data('sellquantity')) || 0;

    $('#item_id').val(id);
    $('#hsn_code').val(hsn);
    $('#available_rate').text(rate.toFixed(2));
    $('#available_quantity').text(quantity.toFixed(2));
    $('#available_hsn').text(hsn);
    $('#rate').val(rate);
    $('#new_description').val(description);
    $('#denom').val(denom);

    const balanceQty = (quantity - sellQuantity);
    $('#balance_quantity').text(balanceQty.toFixed(2));
}

function calculateAmount() {
    const rate = parseFloat($('#rate').val()) || 0;
    const quantity = parseFloat($('#quantity').val()) || 0;
    const hsn = $('#hsn_code').val() || '';
    const companyGstStateCode = $('#company_gst_state_code').val() || '';
    
    if (rate && quantity && hsn) {
        const totalCost = rate * quantity;
        const gstMatch = hsn.match(/-(\d+)/);
        
        if (gstMatch) {
            const gstPercentage = parseFloat(gstMatch[1]);
            
            if (companyGstStateCode === '37') {
                const gstAmount = (gstPercentage / 100) * totalCost;
                const cgst = gstAmount / 2;
                const sgst = gstAmount / 2;
                const igst = 0;
                const totalAmount = totalCost + gstAmount;
                
                $('#cgst').val(cgst.toFixed(2));
                $('#sgst').val(sgst.toFixed(2));
                $('#igst').val(igst.toFixed(2));
                $('#amount').val(totalCost.toFixed(2));
                $('#total_amount').val(totalAmount.toFixed(2));
            } else {
                const igst = (gstPercentage / 100) * totalCost;
                const totalAmount = totalCost + igst;
                
                $('#cgst').val(0);
                $('#sgst').val(0);
                $('#igst').val(igst.toFixed(2));
                $('#amount').val(totalCost.toFixed(2));
                $('#total_amount').val(totalAmount.toFixed(2));
            }
        }
    }
}

function validateQuantity() {
    const quantity = parseFloat($('#quantity').val()) || 0;
    const balanceQty = parseFloat($('#balance_quantity').text()) || 0;
    
    if (quantity <= 0 || quantity > balanceQty) {
        $('#quantity_error').show();
        $('#saveBtn').prop('disabled', true);
        return false;
    } else {
        $('#quantity_error').hide();
        $('#saveBtn').prop('disabled', false);
        return true;
    }
}

// Function to show consumption history
let isLoadingConsumptionHistory = false;

function showConsumptionHistory(expenseId) {
    if (isLoadingConsumptionHistory) {
        return;
    }
    
    isLoadingConsumptionHistory = true;
    
    $('#consumptionHistoryBody').empty();
    $('#consumptionHistoryBody').append('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading consumption history...</td></tr>');
    
    const modal = new bootstrap.Modal(document.getElementById('consumptionHistoryModal'));
    modal.show();
    
    fetch(`/purchase-expenses/${expenseId}/consumption`)
        .then(response => response.json())
        .then(data => {
            $('#consumptionHistoryBody').empty();
            
            if (data.length > 0) {
                data.forEach(item => {
                    const row = `
                        <tr>
                            <td>${item.company_name || ''}</td>
                            <td>${item.project_name || ''}</td>
                            <td>${parseFloat(item.quantity || 0).toFixed(2)}</td>
                            <td>${parseFloat(item.rate || 0).toFixed(2)}</td>
                            <td>${parseFloat(item.total || 0).toFixed(2)}</td>
                            <td>${item.date || ''}</td>
                            <td>
                                ${item.delivery_challan && item.delivery_challan !== 'default_image.jpg' ? 
                                    `<a href="/storage/${item.delivery_challan}" target="_blank">Delivery Challan</a>` : 
                                    'No file'
                                }
                            </td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm" 
                                    onclick="editConsumptionItem(
                                        '${item.company_name || ''}', 
                                        '${item.quantity || 0}', 
                                        '${item.rate || 0}', 
                                        '${item.hsn_code || ''}', 
                                        '${item.delivery_challan || ''}', 
                                        '${item.amount || 0}', 
                                        '${item.total || 0}', 
                                        '${item.purchase_invoice_id || ''}', 
                                        '${item.igst || 0}', 
                                        '${item.cgst || 0}', 
                                        '${item.sgst || 0}', 
                                        '${item.id || ''}'
                                    )">
                                    Edit
                                </button>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="deleteConsumptionItem('${item.id}', '${item.company_name || ''}', '${item.quantity || 0}')">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    `;
                    $('#consumptionHistoryBody').append(row);
                });
            } else {
                $('#consumptionHistoryBody').append('<tr><td colspan="9" class="text-center">No consumption history found</td></tr>');
            }
        })
        .catch(error => {
            console.error('Error fetching consumption history:', error);
            $('#consumptionHistoryBody').empty();
            $('#consumptionHistoryBody').append('<tr><td colspan="9" class="text-center text-danger">Error loading data</td></tr>');
        })
        .finally(() => {
            isLoadingConsumptionHistory = false;
        });
}

// Function to handle edit consumption item
function editConsumptionItem(companyName, quantity, rate, hsnCode, deliveryChallan, amount, total, purchaseId, igst, cgst, sgst, realId) {
    $('#edit_company_name').val(companyName);
    $('#edit_hsn_code').val(hsnCode);
    $('#edit_rate').val(rate);
    $('#edit_quantity').val(quantity);
    $('#edit_amount').val(amount);
    $('#edit_total_amount').val(total);
    $('#purchase_id').val(purchaseId);
    $('#real_qty').val(quantity);
    $('#edit_igst').val(igst);
    $('#edit_cgst').val(cgst);
    $('#edit_sgst').val(sgst);
    $('#real_id').val(realId);

    // Fetch company GST data for the edit modal
    fetch(`<?php echo e(route('company.gst.data')); ?>?company_name=${encodeURIComponent(companyName)}`)
        .then(res => res.json())
        .then(data => {
            if (data.gst_state_code) {
                $('#edit_company_gst_state_code').val(data.gst_state_code);
            }
        })
        .catch(err => console.error('Error fetching GST data for edit:', err));

    $('#consumptionHistoryModal').modal('hide');
    $('#editModal').modal('show');
}

function editInputChange() {
    let edit_rate = parseFloat(document.getElementById("edit_rate").value) || 0;
    let edit_quantity = parseFloat(document.getElementById("edit_quantity").value) || 0;
    let total_cost = edit_rate * edit_quantity;
    
    let edit_hsn = document.getElementById("edit_hsn_code").value || '';
    let edit_company_gst_state_code = document.getElementById("edit_company_gst_state_code").value || '';
    let gstMatch = edit_hsn.match(/-(\d+)/);
    
    if (gstMatch) {
        let gst = parseFloat(gstMatch[1]);
        
        if (edit_company_gst_state_code === '37') {
            let newCgstValue = (((gst / 100 * total_cost)) / 2);
            let newSgstValue = (((gst / 100 * total_cost)) / 2);
            let newAmount = total_cost;
            let currentActual_paid = total_cost + newCgstValue + newSgstValue;
            
            document.getElementById("edit_cgst").value = newCgstValue.toFixed(2);
            document.getElementById("edit_sgst").value = newSgstValue.toFixed(2);
            document.getElementById("edit_igst").value = '0';
            document.getElementById("edit_amount").value = newAmount.toFixed(2);
            document.getElementById("edit_total_amount").value = currentActual_paid.toFixed(2);
        } else {
            let newIgstValue = (gst / 100 * total_cost);
            let newAmount = total_cost;
            let currentActual_paid = total_cost + newIgstValue;
            
            document.getElementById("edit_igst").value = newIgstValue.toFixed(2);
            document.getElementById("edit_cgst").value = '0';
            document.getElementById("edit_sgst").value = '0';
            document.getElementById("edit_amount").value = newAmount.toFixed(2);
            document.getElementById("edit_total_amount").value = currentActual_paid.toFixed(2);
        }
    }
}

// Function to handle delete consumption item
function deleteConsumptionItem(id, companyName, quantity) {
    if (confirm(`Are you sure you want to delete this consumption record for ${companyName} (Qty: ${quantity})?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/project-expenses/${id}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '<?php echo e(csrf_token()); ?>';
        form.appendChild(csrfToken);
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        document.body.appendChild(form);
        form.submit();
    }
}

// Payment functionality
$(document).ready(function() {
    // Handle pay button click
    $('.btn-pay').on('click', function() {
        const invoiceId = $(this).data('invoice-id');
        const totalAmount = parseFloat($(this).data('total-amount')) || 0;
        const paidAmount = parseFloat($(this).data('paid-amount')) || 0;
        const companyName = $(this).data('company-name');
        
        // Update modal labels
        $('#label1').text('₹' + totalAmount.toFixed(2));
        $('#label2').text('₹' + paidAmount.toFixed(2));
        $('#label3').text('₹' + (totalAmount - paidAmount).toFixed(2));
        
        // Set hidden field
        $('#payment_item_id').val(invoiceId);
        
        // Set max amount for payment
        $('#payment_amount').attr('max', totalAmount - paidAmount);
        
        // Clear form
        $('#paymentForm')[0].reset();
        $('#payment_item_id').val(invoiceId);
    });

    // Handle paid amount button click
    $('.btn-paid-amount').on('click', function() {
        const invoiceId = $(this).data('invoice-id');
        const paidAmount = parseFloat($(this).data('paid-amount')) || 0;
        
        // Update modal title
        $('#paymentDetailsModalLabel').text(`Payment Details - Total Paid: ₹${paidAmount.toFixed(2)}`);
        
        // Clear previous data and show loading
        $('#paymentDetailsBody').empty();
        $('#paymentDetailsBody').append('<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading payment details...</td></tr>');
        
        // Fetch payment details
        fetch(`/purchase-total/${invoiceId}/payments`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                $('#paymentDetailsBody').empty();
                
                // Check if there's an error in the response
                if (data.error) {
                    $('#overallPaymentStatus').html('<span class="badge bg-danger fs-6"><i class="fas fa-exclamation-triangle me-1"></i>Error</span>');
                    $('#paymentDetailsBody').append(`<tr><td colspan="7" class="text-center text-danger">${data.error}</td></tr>`);
                    return;
                }
                
                const payments = data.payments || [];
                const invoice = data.invoice || {};
                
                if (payments.length > 0) {
                    // Calculate overall payment status based on invoice totals
                    const totalAmount = parseFloat(invoice.total_amount) || 0;
                    const paidAmount = parseFloat(invoice.pay_amount) || 0;
                    
                    let overallStatus, statusClass, statusIcon;
                    
                    if (paidAmount >= totalAmount) {
                        overallStatus = 'Completed';
                        statusClass = 'bg-success';
                        statusIcon = 'fas fa-check-circle';
                    } else if (paidAmount > 0) {
                        overallStatus = 'Pending';
                        statusClass = 'bg-danger';
                        statusIcon = 'fas fa-clock';
                    } else {
                        overallStatus = 'No Payments';
                        statusClass = 'bg-secondary';
                        statusIcon = 'fas fa-exclamation-circle';
                    }
                    
                    // Update the overall status display with payment amounts
                    const remainingAmount = totalAmount - paidAmount;
                    const statusText = remainingAmount > 0 ? 
                        `${overallStatus} (₹${remainingAmount.toFixed(2)} remaining)` : 
                        overallStatus;
                    
                    $('#overallPaymentStatus').html(`<span class="badge ${statusClass} fs-6"><i class="${statusIcon} me-1"></i>${statusText}</span>`);
                    
                    payments.forEach(payment => {
                        const row = `
                            <tr>
                                <td>${payment.payment_date}</td>
                                <td>${payment.payment_mode}</td>
                                <td>${payment.account_holder}</td>
                                <td class="text-end">₹${parseFloat(payment.amount).toFixed(2)}</td>
                                <td>${payment.refrence_no || ''}</td>
                                <td>${payment.remarks || ''}</td>
                                <td class="text-center">
                                    ${payment.photo && payment.photo !== 'default_image.jpg' ? 
                                        `<a href="/storage/${payment.photo}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>` : 
                                        'No file'
                                    }
                                </td>
                            </tr>
                        `;
                        $('#paymentDetailsBody').append(row);
                    });
                } else {
                    $('#overallPaymentStatus').html('<span class="badge bg-secondary fs-6"><i class="fas fa-exclamation-circle me-1"></i>No Payments</span>');
                    $('#paymentDetailsBody').append('<tr><td colspan="7" class="text-center">No payment details found</td></tr>');
                }
            })
            .catch(error => {
                console.error('Error fetching payment details:', error);
                $('#paymentDetailsBody').empty();
                $('#overallPaymentStatus').html('<span class="badge bg-danger fs-6"><i class="fas fa-exclamation-triangle me-1"></i>Error</span>');
                $('#paymentDetailsBody').append(`<tr><td colspan="7" class="text-center text-danger">Error loading data: ${error.message}</td></tr>`);
            });
    });
});

// Function to update account holders based on payment mode
function updateAccountHolders() {
    const paymentMode = $('#payment_mode').val();
    const accountSelect = $('#account_holder');
    
    // Clear existing options
    accountSelect.empty();
    accountSelect.append('<option value="">Select account holder</option>');
    
    if (paymentMode) {
        // Fetch account holders based on payment mode
        fetch(`/api/account-holders?payment_mode=${encodeURIComponent(paymentMode)}`)
            .then(response => response.json())
            .then(data => {
                if (Array.isArray(data)) {
                    data.forEach(account => {
                        accountSelect.append(
                            `<option value="${account.account_holder}" data-account-no="${account.account_no}">${account.account_holder} (${account.account_no})</option>`
                        );
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching account holders:', error);
            });
    }
}

// Function to validate payment amount
function validatePaymentAmount() {
    const amount = parseFloat($('#payment_amount').val()) || 0;
    const maxAmount = parseFloat($('#payment_amount').attr('max')) || 0;
    
    if (amount <= 0 || amount > maxAmount) {
        $('#pamount').show();
        return false;
    } else {
        $('#pamount').hide();
        return true;
    }
}

// Function to submit payment form
function submitPaymentForm() {
    if (!validatePaymentAmount()) {
        return;
    }

    const form = document.getElementById('paymentForm');
    const formData = new FormData(form);
    
    // Show loading state
    const submitBtn = event.target;
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
    submitBtn.disabled = true;

    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            alert(data.message);
            
            // Close modal
            $('#paymentModal').modal('hide');
            
            // Reload page to show updated data
            location.reload();
        } else {
            alert(data.message || 'Failed to record payment. Please try again.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred. Please try again.');
    })
    .finally(() => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/purchase/purchase_total_invoice.blade.php ENDPATH**/ ?>