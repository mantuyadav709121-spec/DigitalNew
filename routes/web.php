<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AddCategoryController;
use App\Http\Controllers\AddSubCategoryController;
use App\Http\Controllers\DenomController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\HsnController;
use App\Http\Controllers\GstController;
use App\Http\Controllers\StateController;
use App\Http\Controllers\DirectExpenseController;
use App\Http\Controllers\AddBankController;
use App\Http\Controllers\BankFormController;
use App\Http\Controllers\PaymentModeController;
use App\Http\Controllers\CompanyGstController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\SubGstController;
use App\Http\Controllers\AddProjectController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\QuotationShowController;
use App\Http\Controllers\PrintQuotesController;
use App\Http\Controllers\TotalItemConsumptionController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProjectExpenseController;
use App\Http\Controllers\GstrController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\InvoicePrintController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ProjectExpensesController;
use App\Http\Controllers\PurchaseExpenseController;
use App\Http\Controllers\PurchaseInvoiceController;
use App\Http\Controllers\PurchaseTotalController;
use App\Http\Controllers\DeliveryDetailController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\InputGstController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\HREmployeeController;
use App\Http\Controllers\ITEmployeeController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\CreatePostController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ManagerAssignmentController;
use Illuminate\Support\Facades\DB;







// Registration disabled - Only HR can create users
// Route::get('/register', [RegisteredUserController::class, 'create'])
//     ->middleware('guest')
//     ->name('register');

// Route::post('/register', [RegisteredUserController::class, 'store'])
//     ->middleware('guest');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');



Route::middleware(['auth'])->group(function () {
    // Controller-based route for index
    Route::get('/add_category', [AddCategoryController::class, 'index'])->name('add_category.index');

    // Form submit to store new category
    Route::post('/add_category', [AddCategoryController::class, 'store'])->name('add_category.store');

    // AJAX or POST request to update category
    Route::post('/add_category/update/{id}', [AddCategoryController::class, 'update'])->name('add_category.update');

    // Deletion route
    Route::get('/add_category/delete/{id}', [AddCategoryController::class, 'destroy'])->name('add_category.delete');

    // Optional alias route if you are using route('dd_menu.add_category') in Blade views
    Route::get('/add_category/view', function () {
        return redirect()->route('add_category.index');
    })->name('dd_menu.add_category'); // This ensures compatibility with old route names

    // Core Qualification routes
    Route::get('/core_qualification', [\App\Http\Controllers\CoreQualificationController::class, 'index'])->name('core_qualification.index');
    Route::post('/core_qualification', [\App\Http\Controllers\CoreQualificationController::class, 'store'])->name('core_qualification.store');
    Route::post('/core_qualification/update/{id}', [\App\Http\Controllers\CoreQualificationController::class, 'update'])->name('core_qualification.update');
    Route::get('/core_qualification/delete/{id}', [\App\Http\Controllers\CoreQualificationController::class, 'destroy'])->name('core_qualification.delete');
    Route::patch('/core_qualification/{id}/toggle-status', [\App\Http\Controllers\CoreQualificationController::class, 'toggleStatus'])->name('core_qualification.toggle-status');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/sub_category', [AddSubCategoryController::class, 'index'])->name('sub_category.index');
    Route::post('/sub_category', [AddSubCategoryController::class, 'store'])->name('sub_category.store');
    Route::post('/sub_category/update/{id}', [AddSubCategoryController::class, 'update'])->name('sub_category.update');
    Route::get('/sub_category/delete/{id}', [AddSubCategoryController::class, 'destroy'])->name('sub_category.delete');
});

Route::get('/denoms', [DenomController::class, 'index'])->name('denoms.index');
Route::post('/denoms', [DenomController::class, 'store'])->name('denoms.store');
Route::post('/denoms/update', [DenomController::class, 'update'])->name('denoms.update');
Route::get('/denoms/delete/{id}', [DenomController::class, 'destroy'])->name('denoms.destroy');

Route::get('/brands', [BrandController::class, 'index'])->name('brand.index');
Route::post('/brands/store', [BrandController::class, 'store'])->name('brand.store');
Route::post('/brands/update/{id}', [BrandController::class, 'update'])->name('brand.update');
Route::get('/brands/delete/{id}', [BrandController::class, 'delete'])->name('brand.delete');

Route::get('/hsn', [HsnController::class, 'index'])->name('hsn.index');
Route::post('/hsn', [HsnController::class, 'store'])->name('hsn.store');
Route::post('/hsn/update/{id}', [HsnController::class, 'update'])->name('hsn.update');
Route::get('/hsn/delete/{id}', [HsnController::class, 'destroy'])->name('hsn.destroy');

Route::get('/gst', [GstController::class, 'index'])->name('gst.index');
Route::post('/gst', [GstController::class, 'store'])->name('gst.store');
Route::post('/gst/update/{id}', [GstController::class, 'update'])->name('gst.update');
Route::get('/gst/delete/{id}', [GstController::class, 'destroy'])->name('gst.destroy');

Route::get('/states', [StateController::class, 'index'])->name('states.index');
Route::post('/states', [StateController::class, 'store'])->name('states.store');
Route::post('/states/{id}', [StateController::class, 'update'])->name('states.update');
Route::get('/states/delete/{id}', [StateController::class, 'destroy'])->name('states.destroy');

// Location Module
Route::resource('locations', LocationController::class);

// Expense Module
Route::get('/expenses', [DirectExpenseController::class, 'index'])->name('expenses.index');
Route::post('/expenses', [DirectExpenseController::class, 'store'])->name('expenses.store');
Route::post('/expenses/{id}', [DirectExpenseController::class, 'update'])->name('expenses.update');
Route::get('/expenses/delete/{id}', [DirectExpenseController::class, 'destroy'])->name('expenses.destroy');

Route::get('/add-bank', [AddBankController::class, 'index'])->name('add_bank.index');
Route::post('/add-bank', [AddBankController::class, 'store'])->name('add_bank.store');
Route::post('/add-bank/{id}', [AddBankController::class, 'update'])->name('add_bank.update');
Route::get('/add-bank/delete/{id}', [AddBankController::class, 'destroy'])->name('add_bank.destroy');

Route::get('/bank-form', [BankFormController::class, 'index'])->name('bank-form.index');
Route::post('/bank-form', [BankFormController::class, 'store'])->name('bank-form.store');
Route::delete('/bank-form/{id}', [BankFormController::class, 'destroy'])->name('bank-form.destroy');

Route::get('/payment-mode', [PaymentModeController::class, 'index'])->name('payment_mode.index');
Route::post('/payment-mode', [PaymentModeController::class, 'store'])->name('payment_mode.store');
Route::post('/payment-mode/update/{id}', [PaymentModeController::class, 'update'])->name('payment_mode.update');
Route::get('/payment-mode/delete/{id}', [PaymentModeController::class, 'destroy'])->name('payment_mode.destroy');

// Route::resource('company-gst', \App\Http\Controllers\CompanyGstController::class);
Route::resource('company-gst', CompanyGstController::class)->except(['create', 'show']);

// Route::resource('departments', DepartmentController::class);



Route::get('/department', [DepartmentController::class, 'index'])->name('department.index');
Route::post('/department', [DepartmentController::class, 'store'])->name('department.store');
Route::post('/department/update', [DepartmentController::class, 'update'])->name('department.update');
Route::delete('/department/{id}', [DepartmentController::class, 'destroy'])->name('department.destroy');




Route::get('/sub-gst', [SubGstController::class, 'index'])->name('sub_gst.index');
Route::post('/sub-gst', [SubGstController::class, 'store'])->name('sub_gst.store');
Route::post('/sub-gst/status', [SubGstController::class, 'toggleStatus'])->name('sub_gst.toggle_status');
Route::delete('/sub-gst/{id}', [SubGstController::class, 'delete'])->name('sub_gst.delete');
Route::get('/sub-gst/fetch-companies', [SubGstController::class, 'fetchCompanies'])->name('sub_gst.fetch_companies');


// add project




Route::get('/add-project', [AddProjectController::class, 'index'])->name('add_project.index')->middleware('permission:view_projects');
Route::post('/add-project', [AddProjectController::class, 'store'])->name('add_project.store')->middleware('permission:create_projects');

Route::get('/autocomplete-company', [AddProjectController::class, 'autocompleteCompany'])->name('autocomplete.company')->middleware('permission:view_projects');
Route::get('/projects-by-company', [AddProjectController::class, 'projectsByCompany'])->name('projects.by_company')->middleware('permission:view_projects');
Route::post('/get-department-officers', [AddProjectController::class, 'getDepartmentOfficers'])->name('get.department_officers')->middleware('permission:view_projects');
Route::post('/get-officers', [AddProjectController::class, 'getDepartmentOfficers'])->name('get.officers')->middleware('permission:view_projects');
Route::delete('/add-project/{id}', [AddProjectController::class, 'destroy'])->name('add_project.destroy')->middleware('permission:delete_projects');

// Test routes without authentication first
Route::get('/hierarchy/test-pm', function() {
    return response()->json(['status' => 'success', 'message' => 'Test route working without auth']);
})->name('hierarchy.test_pm');

// PM status check route without auth
Route::get('/hierarchy/pm-status', [\App\Http\Controllers\UserHierarchyController::class, 'checkLocationPMStatus'])
    ->name('hierarchy.pm_status');

// Simple test route for debugging
Route::get('/test-simple', function() {
    return 'Simple test route working';
});

// User Hierarchy Management Routes
Route::middleware(['auth'])->group(function () {
    Route::resource('hierarchy', \App\Http\Controllers\UserHierarchyController::class);
    Route::get('/new-hierarchy', [\App\Http\Controllers\NewHierarchyController::class, 'index'])->name('new_hierarchy.index');
    Route::get('/hierarchy/users-by-location', [\App\Http\Controllers\UserHierarchyController::class, 'getUsersByLocation'])
        ->name('hierarchy.users_by_location');
    Route::get('/hierarchy/project-manager-by-location', [\App\Http\Controllers\UserHierarchyController::class, 'getProjectManagerByLocation'])
        ->name('hierarchy.project_manager_by_location');
    Route::get('/hierarchy/check-multiple-location-pm', [\App\Http\Controllers\UserHierarchyController::class, 'checkMultipleLocationPM'])
        ->name('hierarchy.check_multiple_location_pm');
    Route::get('/hierarchy/check-location-pm-status', [\App\Http\Controllers\UserHierarchyController::class, 'checkLocationPMStatus'])
        ->name('hierarchy.check_location_pm_status');
    Route::get('/hierarchy-dashboard', [\App\Http\Controllers\HierarchyDashboardController::class, 'index'])
        ->name('hierarchy.dashboard');
    
    // Debug route - Remove in production
    Route::get('/hierarchy-debug', function() {
        return view('hierarchy.debug');
    })->name('hierarchy.debug');
    
    // Test manager assignment route
    Route::get('/test-manager-assignment/{locationId}/{positionLevel}', function($locationId, $positionLevel) {
        $debug = [
            'location_id' => $locationId,
            'position_level' => $positionLevel,
            'administrator' => null,
            'project_manager' => null,
            'assigned_manager' => null
        ];
        
        // Get Administrator
        $admin = \App\Models\UserHierarchy::where('position_level', 'administrator')
            ->where('is_active', true)
            ->with('user')
            ->first();
        
        if ($admin) {
            $debug['administrator'] = [
                'id' => $admin->user_id,
                'name' => $admin->user->name
            ];
        }
        
        // Get Project Manager for location
        $pm = \App\Models\UserHierarchy::where('location_id', $locationId)
            ->where('position_level', 'project_manager')
            ->where('is_active', true)
            ->with('user')
            ->first();
        
        if ($pm) {
            $debug['project_manager'] = [
                'id' => $pm->user_id,
                'name' => $pm->user->name
            ];
        }
        
        // Determine assigned manager
        if ($positionLevel === 'administrator') {
            $debug['assigned_manager'] = 'No Manager (Administrator)';
        } elseif ($positionLevel === 'project_manager') {
            $debug['assigned_manager'] = $admin ? $admin->user->name . ' (Administrator)' : 'No Administrator Found';
        } elseif ($positionLevel === 'hr_manager') {
            $debug['assigned_manager'] = 'Manual Assignment or No Manager';
        } else {
            $debug['assigned_manager'] = $pm ? $pm->user->name . ' (Project Manager)' : 'No Project Manager Found';
        }
        
        return response()->json($debug);
    })->name('test.manager_assignment');
    
    // Debug all hierarchy records route
    Route::get('/debug-hierarchy-records', function() {
        $hierarchies = \App\Models\UserHierarchy::with(['user', 'location', 'manager'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        $debug = [];
        foreach ($hierarchies as $hierarchy) {
            $debug[] = [
                'id' => $hierarchy->id,
                'user_name' => $hierarchy->user->name,
                'user_id' => $hierarchy->user_id,
                'location_name' => $hierarchy->location->name,
                'location_id' => $hierarchy->location_id,
                'position_level' => $hierarchy->position_level,
                'manager_id' => $hierarchy->manager_id,
                'manager_name' => $hierarchy->manager ? $hierarchy->manager->name : 'No Manager',
                'is_active' => $hierarchy->is_active,
                'created_at' => $hierarchy->created_at->format('Y-m-d H:i:s')
            ];
        }
        
        return response()->json([
            'total_records' => $hierarchies->count(),
            'records' => $debug
        ]);
    })->name('debug.hierarchy_records');
    
    // Fix wrong manager assignments route
    Route::get('/fix-manager-assignments', function() {
        $fixed = [];
        $errors = [];
        
        try {
            // Get all employees with wrong manager assignments
            $employees = \App\Models\UserHierarchy::where('position_level', 'employee')
                ->where('is_active', true)
                ->with(['user', 'location', 'manager'])
                ->get();
            
            foreach ($employees as $employee) {
                // Get the correct Project Manager for this location
                $projectManager = \App\Models\UserHierarchy::where('location_id', $employee->location_id)
                    ->where('position_level', 'project_manager')
                    ->where('is_active', true)
                    ->first();
                
                if ($projectManager && $employee->manager_id != $projectManager->user_id) {
                    $oldManagerName = $employee->manager ? $employee->manager->name : 'No Manager';
                    $newManagerName = $projectManager->user->name;
                    
                    // Update the manager_id
                    $employee->update(['manager_id' => $projectManager->user_id]);
                    
                    $fixed[] = [
                        'employee_id' => $employee->id,
                        'employee_name' => $employee->user->name,
                        'location' => $employee->location->name,
                        'old_manager' => $oldManagerName,
                        'new_manager' => $newManagerName,
                        'old_manager_id' => $employee->manager_id,
                        'new_manager_id' => $projectManager->user_id
                    ];
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Manager assignments fixed successfully',
                'fixed_count' => count($fixed),
                'fixed_records' => $fixed
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    })->name('fix.manager_assignments');
    
    // New Department Management Routes
    Route::resource('new-departments', \App\Http\Controllers\NewDepartmentController::class);
    Route::patch('/new-departments/{newDepartment}/toggle-status', [\App\Http\Controllers\NewDepartmentController::class, 'toggleStatus'])
        ->name('new-departments.toggle-status');
    
    // Wing Management Routes
    Route::resource('wings', \App\Http\Controllers\WingController::class);
    Route::patch('/wings/{wing}/toggle-status', [\App\Http\Controllers\WingController::class, 'toggleStatus'])
        ->name('wings.toggle-status');
});

// Route::group(['middleware' => ['auth']], function() {
    // Resourceful routes
    Route::get('/quotations', [QuotationController::class, 'index'])->name('quotations.index');
    Route::get('/quotations/create', [QuotationController::class, 'create'])->name('quotations.create');
    Route::post('/quotations', [QuotationController::class, 'store'])->name('quotations.store');
    
    // Additional custom routes
    Route::post('/quotations/get-projects', [QuotationController::class, 'getProjects'])->name('quotations.get-projects');
    Route::post('/quotations/get-company', [QuotationController::class, 'getCompany'])->name('quotations.get-company');
    Route::post('/quotations/get-subcategories', [QuotationController::class, 'getSubcategories'])->name('quotations.get-subcategories');
    // New route to add an item to an existing quotation (allow POST/PUT to avoid Method Not Allowed)
    Route::match(['post','put'], '/quotations/add-item', [QuotationShowController::class, 'addItem'])->name('quotations.add-item');
    Route::post('/quotations/get-brands', [QuotationController::class, 'getBrands'])->name('quotations.get-brands');
    Route::post('/quotations/get-templates', [QuotationController::class, 'getTemplates'])->name('quotations.get-templates');
    Route::post('/quotations/get-template-data', [QuotationController::class, 'getTemplateData'])->name('quotations.get-template-data');
    Route::post('/quotations/generate-quotation-number', [QuotationController::class, 'generateQuotationNumber'])->name('quotations.generate-quotation-number');
    // routes/web.php
    Route::get('/get-company-gst-type', [QuotationController::class, 'getCompanyGstType']);
// });

// Main quotation show route (list/view all quotations)
Route::get('/quotationShow', [QuotationShowController::class, 'show'])->name('quotations.show');

// Print routes
// Route::get('/quotations/print/{quotation_no}', [QuotationShowController::class, 'print'])->name('quotations.print');

Route::get('/quotations/print/{quotation_no}', [PrintQuotesController::class, 'print'])->name('quotations.print');

// Route to authorize quote (used via fetch in print view)
Route::post('/quotations/authorize', [PrintQuotesController::class, 'authorizeQuote'])->name('quotes.authorize');

Route::get('/quotations/print-with-percentage/{quotation_no}', [QuotationShowController::class, 'printWithPercentage'])->name('quotations.print1');


Route::get('/quotations/edit/{quotation_no}', [QuotationShowController::class, 'edit'])->name('quotations.edit');
Route::put('/quotations/update/{quotation_no}', [QuotationShowController::class, 'update'])->name('quotations.update');
Route::put('/quotations/update-item/{id}', [QuotationShowController::class, 'updateItem'])->name('quotations.update-item');
Route::delete('/quotations/delete-item/{id}', [QuotationShowController::class, 'deleteItem'])->name('quotations.delete-item');
Route::delete('/quotations/destroy/{quotation_no}', [QuotationShowController::class, 'destroy'])->name('quotations.destroy');

// Search options
Route::post('/quotations/search-options', [QuotationShowController::class, 'searchOptions'])->name('quotations.search-options');



// invoice route
// Total Item Consumption Routes
Route::get('/total-item-consumption', [TotalItemConsumptionController::class, 'index'])
    ->name('total.item.consumption');

// Create Invoice Routes
Route::get('/create-invoice', [InvoiceController::class, 'create'])->name('invoice.create');


Route::get('/invoice/draft', [InvoiceController::class, 'draft'])->name('invoice.draft');
Route::post('/invoice/store-draft', [InvoiceController::class, 'storeDraft'])->name('invoice.storeDraft');

// Keep legacy invoice listing route and provide the named route used in views
// Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoice.index');
Route::get('/invoice-show', [InvoiceController::class, 'index'])->name('invoices.index');

Route::post('/project-expense', [ProjectExpenseController::class, 'store'])->name('project.expense.store');
Route::post('/project-expense/edit', [ProjectExpenseController::class, 'edit'])->name('project.expense.edit');

Route::get('/create_invoice_print/{invoice_no}', [InvoicePrintController::class, 'show'])
    ->name('invoice.print');

// Invoice Payment Routes
Route::post('/invoice/payment/store', [InvoiceController::class, 'storePayment'])->name('invoice.payment.store');
Route::get('/invoice/{invoiceId}/payments', [InvoiceController::class, 'getPaymentDetails'])->name('invoice.payments');
Route::get('/invoice/payment/download/{filename}', [InvoiceController::class, 'downloadPaymentFile'])->name('invoice.payment.download');

// Input GST Routes
Route::get('/input-gst', [InputGstController::class, 'index'])->name('input-gst.index');
Route::post('/input-gst/payment/store', [InputGstController::class, 'storePayment'])->name('input-gst.payment.store');
Route::get('/input-gst/{invoiceId}/payments', [InputGstController::class, 'getPaymentDetails'])->name('input-gst.payments');
Route::get('/input-gst/{invoiceId}/invoice-payments', [InputGstController::class, 'getInvoicePaymentDetails'])->name('input-gst.invoice-payments');
Route::get('/input-gst/payment/download/{filename}', [InputGstController::class, 'downloadPaymentFile'])->name('input-gst.payment.download');

// Amount Type Routes
Route::get('/dd-menu/amount-type', [App\Http\Controllers\AmountTypeController::class, 'index'])->name('amount-types.index');
Route::post('/dd-menu/amount-type', [App\Http\Controllers\AmountTypeController::class, 'store'])->name('amount-types.store');
Route::put('/dd-menu/amount-type/{id}', [App\Http\Controllers\AmountTypeController::class, 'update'])->name('amount-types.update');
Route::delete('/dd-menu/amount-type/{id}', [App\Http\Controllers\AmountTypeController::class, 'destroy'])->name('amount-types.destroy');


            // Purchase routes with middleware protection
            Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
                Route::get('/purchase', [PurchaseController::class, 'index'])->name('purchase.index');
                Route::post('/purchase/store', [PurchaseController::class, 'store'])->name('purchase.store');
                Route::post('/purchase/subcategories', [PurchaseController::class, 'getSubcategories'])->name('purchase.subcategories');
                Route::post('/purchase/locations', [PurchaseController::class, 'getLocations'])->name('purchase.locations');
                Route::post('/purchase/addresses', [PurchaseController::class, 'getAddresses'])->name('purchase.addresses');     
                Route::post('/purchase/expenses', [PurchaseController::class, 'getExpenses'])->name('purchase.expenses');
                Route::get('/purchase/expenses', [PurchaseInvoiceController::class, 'index'])->name('purchase.expenses');
            });

            Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
                Route::post('/project-expenses', [ProjectExpensesController::class, 'store'])->name('project-expenses.store');
                Route::get('/purchase-expenses/{id}/consumption', [ProjectExpensesController::class, 'getConsumptionHistory'])
                    ->name('purchase-expenses.consumption');
                Route::get('/company-gst-data', [ProjectExpensesController::class, 'getCompanyGst'])
                    ->name('company.gst.data');
            });


                // Project Expenses Routes with middleware protection
                Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
                    Route::post('/project-expenses', [ProjectExpensesController::class, 'store'])
                        ->name('project-expenses.store');
                    Route::put('/project-expenses', [ProjectExpensesController::class, 'update'])
                        ->name('project-expenses.update');
                    Route::delete('/project-expenses/{id}', [ProjectExpensesController::class, 'destroy'])
                        ->name('project-expenses.destroy');
                });



// Purchase Total routes with middleware protection
Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
    Route::get('/purchase_total', [PurchaseTotalController::class, 'index'])->name('purchase_total.index');
    Route::post('/purchase_total/filter', [PurchaseTotalController::class, 'filter'])->name('purchase_total.filter');
    Route::get('/purchase_total/edit/{id}', [PurchaseTotalController::class, 'edit'])->name('purchase_total.edit');
    Route::get('/purchase-total/{id}/details', [PurchaseTotalController::class, 'getPurchaseDetails'])->name('purchase_total.details');
    
    // Payment routes
    Route::post('/purchase/payment/store', [PurchaseTotalController::class, 'storePayment'])->name('purchase.payment.store');
    Route::get('/purchase-total/{id}/payments', [PurchaseTotalController::class, 'getPaymentDetails'])->name('purchase_total.payments');
    Route::get('/api/account-holders', [PurchaseTotalController::class, 'getAccountHolders'])->name('api.account-holders');
});

// Purchase DC Routes with middleware protection
Route::middleware(['auth', 'permission:manage_purchases'])->group(function () {
    Route::get('/purchase-dc', [App\Http\Controllers\PurchaseDcController::class, 'index'])->name('purchase.dc.index');
    Route::get('/purchase-dc/filter', [App\Http\Controllers\PurchaseDcController::class, 'filter'])->name('purchase.dc.filter');
    Route::post('/purchase-dc/view-draft', [App\Http\Controllers\PurchaseDcController::class, 'viewInDraft'])->name('purchase.dc.view-draft');
    Route::get('/purchase-dc/draft', [App\Http\Controllers\PurchaseDcController::class, 'draft'])->name('purchase.dc.draft');
    Route::post('/purchase-dc/store', [App\Http\Controllers\PurchaseDcController::class, 'store'])->name('purchase.dc.store');
    Route::get('/purchase-dc/created/{id}', [App\Http\Controllers\PurchaseDcController::class, 'created'])->name('purchase.dc.created');
    Route::get('/purchase-dc/print/{id}', [App\Http\Controllers\PurchaseDcController::class, 'print'])->name('purchase.dc.print');
    Route::post('/purchase-dc/upload-file/{id}', [App\Http\Controllers\PurchaseDcController::class, 'uploadFile'])->name('purchase.dc.upload-file');
    Route::get('/purchase-dc/total-created', [App\Http\Controllers\PurchaseDcController::class, 'totalCreated'])->name('purchase.dc.total-created');
});

// GSTR Routes
Route::middleware('auth')->group(function () {
    Route::get('/gstr/prepare', [GstrController::class, 'prepareGstr'])->name('gstr.prepare');
    Route::post('/gstr/draft', [GstrController::class, 'createDraft'])->name('gstr.draft');
    Route::get('/gstr/draft', [GstrController::class, 'showDraft'])->name('gstr.draft.show');
    Route::post('/gstr/prepare-final', [GstrController::class, 'prepareGstrFinal'])->name('gstr.prepare.final');
    Route::post('/gstr/validate-quarter', [GstrController::class, 'validateQuarter'])->name('gstr.validate.quarter');
    Route::get('/gstr/all-prepared', [GstrController::class, 'allPreparedGstr'])->name('gstr.all.prepared');
    Route::get('/gstr/export', [GstrController::class, 'exportPreparedGstr'])->name('gstr.export');
});

Route::middleware('auth')->group(function () {
    Route::resource('delivery-details', DeliveryDetailController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Role Management Routes (View and Edit Only)
    Route::middleware('permission:manage_roles')->group(function () {
        Route::get('/roles', [\App\Http\Controllers\RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/{role}', [\App\Http\Controllers\RoleController::class, 'show'])->name('roles.show');
        Route::get('/roles/{role}/edit', [\App\Http\Controllers\RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [\App\Http\Controllers\RoleController::class, 'update'])->name('roles.update');
    });
    
    // User Management Routes (View and Role Assignment Only)
    Route::middleware('permission:manage_users')->group(function () {
        Route::get('/users', [\App\Http\Controllers\UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [\App\Http\Controllers\UserManagementController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [\App\Http\Controllers\UserManagementController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [\App\Http\Controllers\UserManagementController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/change-role', [\App\Http\Controllers\UserManagementController::class, 'changeRole'])->name('users.change-role');
    });
});

// AJAX routes (outside auth middleware for easier access)
Route::get('/search-companies', [DeliveryDetailController::class, 'searchCompanies'])->name('search-companies');
Route::get('/get-addresses', [AddressController::class, 'getAddresses']);
Route::get('/delivery-details/all-addresses', [DeliveryDetailController::class, 'getAllDeliveryAddresses'])->name('delivery-details.all-addresses');
// Route::get('/test-companies', function() {
//     $companies = DB::table('company_gst')->select('id', 'company_name')->limit(5)->get();
//     $total = DB::table('company_gst')->count();
//     return response()->json([
//         'total_companies' => $total,
//         'sample_companies' => $companies
//     ]);
// });






// Test route to verify HR routes
Route::get('/test-hr', function () {
    return 'HR routes are working!';
})->name('test.hr');

// HR Employee Management Routes
Route::middleware(['auth'])->group(function () {
    Route::prefix('hr')->name('hr.')->group(function () {
        Route::get('/dashboard', [HREmployeeController::class, 'dashboard'])->name('dashboard');
        Route::resource('employees', HREmployeeController::class);
    });
});

// IT Employee Management Routes
Route::middleware(['auth'])->group(function () {
    Route::prefix('it')->name('it.')->group(function () {
        Route::get('/dashboard', [ITEmployeeController::class, 'dashboard'])->name('dashboard');
        Route::get('/employees', [ITEmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/{employee}', [ITEmployeeController::class, 'show'])->name('employees.show');
        Route::post('/employees/{employee}/approve', [ITEmployeeController::class, 'approve'])->name('employees.approve');
        Route::post('/employees/{employee}/reject', [ITEmployeeController::class, 'reject'])->name('employees.reject');
    });
});

// Group Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::post('/groups/update/{id}', [GroupController::class, 'update'])->name('groups.update');
    Route::get('/groups/delete/{id}', [GroupController::class, 'destroy'])->name('groups.destroy');
});

// Create Post Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/create_post', [CreatePostController::class, 'index'])->name('create_post.index');
    Route::post('/create_post', [CreatePostController::class, 'store'])->name('create_post.store');
    Route::post('/create_post/update/{id}', [CreatePostController::class, 'update'])->name('create_post.update');
    Route::get('/create_post/delete/{id}', [CreatePostController::class, 'destroy'])->name('create_post.destroy');
});

// Assignment Management Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/assignment', [AssignmentController::class, 'index'])->name('assignment.index');
    Route::get('/assignment/history', [AssignmentController::class, 'history'])->name('assignment.history');
    Route::post('/assignment', [AssignmentController::class, 'store'])->name('assignment.store');
    Route::post('/assignment/update/{id}', [AssignmentController::class, 'update'])->name('assignment.update');
    Route::post('/assignment/unassign/{id}', [AssignmentController::class, 'unassign'])->name('assignment.unassign');
    Route::get('/assignment/delete/{id}', [AssignmentController::class, 'destroy'])->name('assignment.destroy');
    Route::post('/assignment/get-posts-by-group', [AssignmentController::class, 'getPostsByGroup'])->name('assignment.get-posts-by-group');
    Route::post('/assignment/get-available-employees', [AssignmentController::class, 'getAvailableEmployees'])->name('assignment.get-available-employees');
});

// Manager Assignment Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/manager_assignment', [ManagerAssignmentController::class, 'index'])->name('manager_assignment.index');
    Route::post('/manager_assignment', [ManagerAssignmentController::class, 'store'])->name('manager_assignment.store');
    Route::post('/manager_assignment/update/{id}', [ManagerAssignmentController::class, 'update'])->name('manager_assignment.update');
    Route::get('/manager_assignment/delete/{id}', [ManagerAssignmentController::class, 'destroy'])->name('manager_assignment.destroy');
    Route::post('/manager_assignment/get-employees-by-group', [ManagerAssignmentController::class, 'getEmployeesByGroup'])->name('manager_assignment.get-employees-by-group');
    Route::post('/manager_assignment/get-managers-by-group', [ManagerAssignmentController::class, 'getManagersByGroup'])->name('manager_assignment.get-managers-by-group');
    Route::post('/manager_assignment/get-parent-group', [ManagerAssignmentController::class, 'getParentGroup'])->name('manager_assignment.get-parent-group');
});

require __DIR__.'/auth.php';
