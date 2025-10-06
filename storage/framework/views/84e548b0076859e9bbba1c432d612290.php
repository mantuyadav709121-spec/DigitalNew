

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
    <style>
        .filter-card {
            margin-bottom: 20px;
        }
        .table-container {
            margin-top: 20px;
        }
        .card-header {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }
        .card-header label {
            font-weight: 600;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid m-0 p-0">
    <div class="row m-0 p-0">
        <!-- Filter Section -->
        <div class="col-12 filter-card m-0 p-0">
            <div class="card shadow-sm m-0 p-0">
                <div class="card-body m-0 p-0">
                <div class="card-header bg-gradient bg-primary text-white">
                    <form id="filterForm" method="GET" action="<?php echo e(route('quotations.show')); ?>" class="d-flex flex-wrap gap-3 w-100">
                        
                        <!-- Financial Year -->
                        <div class="col-md-3">
                            <label for="financial_year" class="form-label mb-0 text-white">Financial Year</label>
                            <select class="form-select form-select-sm" id="financial_year" name="financial_year" onchange="this.form.submit()">
                                <?php $__currentLoopData = $financialYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($year); ?>" 
                                        <?php echo e(request('financial_year', $defaultFinancialYear) == $year ? 'selected' : ''); ?>>
                                        <?php echo e($year); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <!-- Month -->
                        <div class="col-md-3">
                            <label for="invoice_month" class="form-label mb-0 text-white">Month</label>
                            <select class="form-select form-select-sm" id="invoice_month" name="invoice_month" onchange="this.form.submit()">
                                <option value="">All Months</option>
                                <?php $__currentLoopData = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($index+1); ?>" 
                                        <?php echo e(request('invoice_month') == $index+1 ? 'selected' : ''); ?>>
                                        <?php echo e($month); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Quotations Table -->
        <div class="col-12 table-container">
            <div class="card shadow-sm">
                <div class="card-body">
                    <table id="datatable" class="table table-bordered table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Quotation No</th>
                                <th>Company Name</th>
                                <th>Date</th>
                                <th>Subject</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quotation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($quotation->quotation_no); ?></td>
                                    <td><?php echo e($quotation->company_name); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($quotation->quotation_date)->format('d-m-Y')); ?></td>
                                    <td><?php echo e($quotation->project_name_no); ?></td>
                                    <td class="text-end"><?php echo e(number_format((float)$quotation->total_amount, 2)); ?></td>
                                    <td class="text-center">
                                        <?php if($quotation->authorized == 1): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Authorized
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <?php if(auth()->user()->hasPermission('view_quotations')): ?>
                                                <a href="<?php echo e(route('quotations.print', $quotation->quotation_no)); ?>" 
                                                   class="btn btn-sm btn-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if(auth()->user()->hasPermission('view_quotations')): ?>
                                                <button onclick="showPercentageInput('<?php echo e($quotation->quotation_no); ?>')" 
                                                        class="btn btn-sm btn-info" title="View with Percentage">
                                                    <i class="fas fa-percentage"></i>
                                                </button>
                                            <?php endif; ?>
                                            
                                            <?php if (! ($quotation->authorized == 1)): ?>
                                                <?php if(auth()->user()->hasPermission('edit_quotations')): ?>
                                                    <a href="<?php echo e(route('quotations.edit', $quotation->quotation_no)); ?>" 
                                                       class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if(auth()->user()->hasPermission('delete_quotations')): ?>
                                                    <form action="<?php echo e(route('quotations.destroy', $quotation->quotation_no)); ?>" 
                                                          method="POST" style="display:inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Are you sure to delete this quotation?')"
                                                                title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                    
                    <!-- Pagination -->
                    <div class="mt-3">
                        <?php echo e($quotations->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Percentage Input Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="percentageForm" method="GET">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="exampleModalLabel">SUPPORTING QUOTATION</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label for="percentage" class="form-label">Percentage</label>
                        <input type="number" class="form-control" name="percentage" id="percentage">
                    </div>
                    
                    <div class="mb-3">
                        <label for="company_option" class="form-label">Company Name</label>
                        <select id="company_option" class="form-select" name="option" required>
                            <option value="vishwakarma enterprises">Vishwakarma</option>
                            <option value="M & S">M & S</option>
                            <option value="ANB">ANB</option>
                            <option value="shreeyaan enterprises">Shreeyaan</option>
                            <option value="digital engineering enterprises">Digital</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="format" class="form-label">Quotation Format</label>
                        <select id="format" class="form-select" name="format" required>
                            <?php for($i = 1; $i <= 10; $i++): ?>
                                <option value="<?php echo e($i); ?>">Format <?php echo e($i); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="format" class="form-label">Inquiry Number</label>
                        <input type="number" class="form-control" name="inquiry_no" id="inquiry_no">
                    </div>
                    <div class="mb-3">
                        <label for="format" class="form-label">Inquiry Data</label>
                        <input type="date" class="form-control" name="inquiry_date" id="inquiry_date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">View Quotation</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    $('#datatable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        // Preserve server-side HTML ordering (do not apply initial client-side sort)
        order: []
    });
});

// Show percentage modal
function showPercentageInput(quotationNo) {
    let url = "<?php echo e(url('/quotations/print-with-percentage')); ?>/" + quotationNo;
    $('#percentageForm').attr('action', url);
    $('#exampleModal').modal('show');
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/quotations/quotation_show.blade.php ENDPATH**/ ?>