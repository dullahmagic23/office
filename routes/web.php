<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WhatsappController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\Api\ApiNotificationController;

Route::get('/', function () {
    return Inertia::render('Dashboard');
})->middleware('auth');

Route::get('/dashboard', function () {
    $user = request()->user();
    $role = $user->getRoleNames()->first();
    $dashboardRoute = match ($role) {
        'Admin' => 'dashboard.admin',
        'Manager' => 'dashboard.manager',
        'Employee' => 'dashboard.employee',
        'Accountant' => 'dashboard.accountant',
        'Client' => 'dashboard.client',
        default => 'dashboard',
    };
    return redirect()->route($dashboardRoute);
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/company', [CompanyController::class, 'index'])->name('company.index');
    Route::get('/company/create', [CompanyController::class, 'create'])->middleware('role:Admin')->name('company.create');
    Route::post('/company', [CompanyController::class, 'store'])->name('company.store')->middleware('role:Admin');
    Route::get('/company/edit', [CompanyController::class, 'edit'])->middleware('role:Admin')->name('company.edit');
    Route::post('/company/{company}', [CompanyController::class, 'update'])->middleware('role:Admin')->name('company.update');
    Route::get('/reports', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/purchases', [\App\Http\Controllers\ReportController::class, 'purchases'])->name('reports.purchases');
    Route::get('/reports/expenses', [\App\Http\Controllers\ReportController::class, 'expenses'])->name('reports.expenses');
    Route::get('/reports/orders', [\App\Http\Controllers\ReportController::class, 'orders'])->name('reports.orders');
    Route::get('/reports/stationeries', [\App\Http\Controllers\ReportController::class, 'stationeries'])->name('reports.stationeries');
    // Export routes for reports
    Route::get('/reports/purchases/export/excel', [\App\Http\Controllers\ReportController::class, 'exportPurchasesExcel'])->name('reports.purchases.export.excel');
    Route::get('/reports/purchases/export/pdf', [\App\Http\Controllers\ReportController::class, 'exportPurchasesPDF'])->name('reports.purchases.export.pdf');
    Route::get('/reports/expenses/export/excel', [\App\Http\Controllers\ReportController::class, 'exportExpensesExcel'])->name('reports.expenses.export.excel');
    Route::get('/reports/expenses/export/pdf', [\App\Http\Controllers\ReportController::class, 'exportExpensesPDF'])->name('reports.expenses.export.pdf');
    Route::get('/reports/orders/export/excel', [\App\Http\Controllers\ReportController::class, 'exportOrdersExcel'])->name('reports.orders.export.excel');
    Route::get('/reports/orders/export/pdf', [\App\Http\Controllers\ReportController::class, 'exportOrdersPDF'])->name('reports.orders.export.pdf');
    Route::get('/reports/stationeries/export/excel', [\App\Http\Controllers\ReportController::class, 'exportStationeriesExcel'])->name('reports.stationeries.export.excel');
    Route::get('/reports/stationeries/export/pdf', [\App\Http\Controllers\ReportController::class, 'exportStationeriesPDF'])->name('reports.stationeries.export.pdf');
});

// Admin Dashboard (old closure-based, keep for reference)
Route::get('/dashboard/admin-old', function () {
    return Inertia::render('Dashboard/Admin');
})->middleware(['auth', 'verified'])->name('dashboard.admin-old');

// Admin Dashboard (controller-based, for stats)
Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard.admin');

Route::get('/dashboard/manager', function () {
    return Inertia::render('Dashboard/Manager');
})->middleware(['auth', 'verified'])->name('dashboard.manager');

Route::get('/dashboard/employee', function () {
    return Inertia::render('Dashboard/Employee');
})->middleware(['auth', 'verified'])->name('dashboard.employee');

Route::get('/dashboard/accountant', function () {
    return Inertia::render('Dashboard/Accountant');
})->middleware(['auth', 'verified'])->name('dashboard.accountant');

Route::get('/dashboard/client', function () {
    return Inertia::render('Dashboard/Client');
})->middleware(['auth', 'verified'])->name('dashboard.client');

Route::get('/dashboard/customizable', function () {
    return Inertia::render('Dashboard/Customizable');
})->name('dashboard.customizable');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('users', \App\Http\Controllers\UserController::class)
        ->middleware([
            'permission:users.view',
        ]);
    Route::resource('roles', \App\Http\Controllers\RoleController::class)
        ->middleware([
            'permission:roles.view',
        ]);
    Route::resource('permissions', \App\Http\Controllers\PermissionController::class)
        ->middleware([
            'permission:permissions.view',
        ]);
    Route::resource('clients', \App\Http\Controllers\ClientController::class)
        ->middleware([
            'permission:clients.view',
        ]);
    Route::resource('employees', \App\Http\Controllers\EmployeeController::class)
        ->middleware([
            'permission:employees.view',
        ]);
    Route::resource('orders', \App\Http\Controllers\OrderController::class)
        ->middleware([
            'permission:orders.view',
        ]);
    Route::resource('services', \App\Http\Controllers\ServiceController::class)
        ->middleware([
            'permission:services.view',
        ]);
    Route::post('/services/bulk-delete', [\App\Http\Controllers\ServiceController::class, 'bulkDelete'])->name('services.bulk-delete');
    Route::get('/services/export/excel', [\App\Http\Controllers\ServiceController::class, 'exportExcel'])->name('services.export.excel');
    Route::get('/services/export/pdf', [\App\Http\Controllers\ServiceController::class, 'exportPDF'])->name('services.export.pdf');
    Route::post('/services/bulk-assign-materials', [\App\Http\Controllers\ServiceController::class, 'bulkAssignMaterials'])->name('services.bulk-assign-materials');
    Route::post('/services/bulk-assign-employees', [\App\Http\Controllers\ServiceController::class, 'bulkAssignEmployees'])->name('services.bulk-assign-employees');
    Route::resource('stationeries', \App\Http\Controllers\StationeryController::class)
        ->middleware([
            'permission:stationeries.view',
        ]);
    Route::resource('categories', \App\Http\Controllers\CategoryController::class)
        ->middleware([
            'permission:categories.view',
        ]);
    Route::resource('expenses', \App\Http\Controllers\ExpenseController::class)
        ->middleware([
            'permission:expenses.view',
        ]);
    Route::resource('payrolls', \App\Http\Controllers\PayrollController::class)
        ->middleware([
            'permission:payrolls.view',
        ]);
    Route::get('payrolls/{payroll}/print', [\App\Http\Controllers\PayrollController::class, 'print'])->name('payrolls.print');
    Route::resource('bonuses', \App\Http\Controllers\BonusController::class)
        ->middleware([
            'permission:bonuses.view',
        ]);
    Route::resource('payments', \App\Http\Controllers\PaymentController::class)
        ->middleware([
            'permission:payments.view',
        ]);
    Route::resource('invoices', \App\Http\Controllers\InvoiceController::class)
        ->middleware([
            'permission:invoices.view',
        ]);
    Route::get('invoices/{invoice}/print', [\App\Http\Controllers\InvoiceController::class, 'print'])->name('invoices.print');
    Route::post('/stationeries/bulk-update-stock', [\App\Http\Controllers\StationeryController::class, 'bulkUpdateStock'])->name('stationeries.bulk-update-stock');
    Route::post('/stationeries/bulk-update-price', [\App\Http\Controllers\StationeryController::class, 'bulkUpdatePrice'])->name('stationeries.bulk-update-price');
    Route::resource('units', \App\Http\Controllers\UnitController::class)
        ->middleware([
            'permission:stationeries.view', // Or create a specific permission if needed
        ]);
    Route::resource('payment-methods', PaymentMethodController::class);
    Route::resource('purchases', PurchaseController::class)
        ->middleware([
            'permission:purchases.view',
        ]);
    Route::get('activities', [\App\Http\Controllers\ActivityController::class, 'index'])->name('activities.index')->middleware('role:Admin');
    Route::resource('vendors', \App\Http\Controllers\VendorController::class)
        ->middleware([
            'permission:vendors.view',
        ]);
    Route::resource('suppliers', \App\Http\Controllers\SupplierController::class)
        ->middleware([
            'permission:suppliers.view',
        ]);


    // Business Intelligence Routes
    Route::prefix('business-intelligence')->name('bi.')->middleware(['role:Admin'])->group(function () {
        Route::get('/', [\App\Http\Controllers\BusinessIntelligenceController::class, 'index'])->name('dashboard');
        Route::get('/clients', [\App\Http\Controllers\BusinessIntelligenceController::class, 'clientAnalytics'])->name('clients');
        Route::get('/revenue', [\App\Http\Controllers\BusinessIntelligenceController::class, 'revenueAnalytics'])->name('revenue');
        Route::get('/employees', [\App\Http\Controllers\BusinessIntelligenceController::class, 'employeeAnalytics'])->name('employees');
        Route::get('/financial', [\App\Http\Controllers\BusinessIntelligenceController::class, 'financialAnalytics'])->name('financial');
        Route::get('/operational', [\App\Http\Controllers\BusinessIntelligenceController::class, 'operationalAnalytics'])->name('operational');
        Route::get('/custom-reports', [\App\Http\Controllers\BusinessIntelligenceController::class, 'customReports'])->name('custom-reports');

        // Custom Reports Routes
        Route::get('/custom-reports/generate', [\App\Http\Controllers\BusinessIntelligenceController::class, 'generateReport'])->name('custom-reports.generate');
        Route::post('/custom-reports/save', [\App\Http\Controllers\BusinessIntelligenceController::class, 'saveReport'])->name('custom-reports.save');
        Route::delete('/custom-reports/{report}', [\App\Http\Controllers\BusinessIntelligenceController::class, 'deleteReport'])->name('custom-reports.delete');
        Route::get('/custom-reports/export', [\App\Http\Controllers\BusinessIntelligenceController::class, 'exportReport'])->name('custom-reports.export');

        Route::post('/generate-report', [\App\Http\Controllers\BusinessIntelligenceController::class, 'generateReport'])->name('generate-report');
        Route::post('/export-report', [\App\Http\Controllers\BusinessIntelligenceController::class, 'exportReport'])->name('export-report');
        Route::get('/live-metrics', [\App\Http\Controllers\BusinessIntelligenceController::class, 'getLiveMetrics'])->name('live-metrics');
        Route::get('/kpi-summary', [\App\Http\Controllers\BusinessIntelligenceController::class, 'getKPISummary'])->name('kpi-summary');
        Route::get('/client/{client}/lifetime-value', [\App\Http\Controllers\BusinessIntelligenceController::class, 'getClientLifetimeValue'])->name('client-lifetime-value');
        Route::get('/employee/{employee}/trends', [\App\Http\Controllers\BusinessIntelligenceController::class, 'getEmployeeTrends'])->name('employee-trends');
        Route::get('/outstanding-receivables-details', [\App\Http\Controllers\BusinessIntelligenceController::class, 'getDetailedOutstandingReceivables'])->name('outstanding-receivables-details');
        Route::get('/raw-order-data', [\App\Http\Controllers\BusinessIntelligenceController::class, 'getRawOrderData'])->name('raw-order-data');
        Route::post('/update-order-prices', [\App\Http\Controllers\BusinessIntelligenceController::class, 'updateOrderPrices'])->name('update-order-prices');
    });
    Route::get('/documents', [\App\Http\Controllers\DocumentController::class, 'index'])->name('documents.index');
    // Route::post(uri: '/documents', [\App\Http\Controllers\DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [\App\Http\Controllers\DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [\App\Http\Controllers\DocumentController::class, 'destroy'])->name('documents.destroy');
    Route::get('/search', [\App\Http\Controllers\SearchController::class, 'index']);
    Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [\App\Http\Controllers\CalendarController::class, 'events'])->name('calendar.events');
    Route::get('/dashboard-layout', [\App\Http\Controllers\DashboardLayoutController::class, 'show']);
    Route::post('/dashboard-layout', [\App\Http\Controllers\DashboardLayoutController::class, 'store']);
    Route::get('/api/notifications', [ApiNotificationController::class, 'index']);
    Route::post('/api/notifications/{notification}/read', [ApiNotificationController::class, 'markAsRead']);
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [\App\Http\Controllers\NotificationController::class, 'show'])->name('notifications.show');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead']);
    Route::resource('messages', MessageController::class);
    Route::get('/messages/create/bulk',[MessageController::class,'createBulk'])->name('messages.bulk');
    Route::post('/messages/create/bulk',[MessageController::class,'storeBulk'])->name('messages.bulk.store');
    Route::get('/messages/reports/{message_id}',[MessageController::class,'getDeliveryReport'])->name('messages.delivery.report');
    Route::post('/whatsapp/send', [WhatsappController::class, 'send'])->name('whatsapp.send');
    Route::post('/whatsapp/bulk', [WhatsappController::class, 'bulk'])->name('whatsapp.bulk');
    Route::get('/whatsapp/templates', [WhatsappController::class, 'templates'])->name('whatsapp.templates');
    Route::get('/whatsapp/messages',[WhatsappController::class,'index'])->name('whatsapp.messages.index');
    Route::get('/whatsapp/create',[WhatsappController::class,'create'])->name('whatsapp.create');
    Route::get('/whatsapp/create/bulk',[WhatsappController::class,'createBulk'])->name('whatsapp.bulk.create');
    Route::get('/whatsapp/show/{messaged_id}',[WhatsappController::class,'show'])->name('whatsapp.show');
    Route::get('/whatsapp/contacts/create', [WhatsappController::class, 'createContacts'])->name('whatsapp.contacts.create');
    Route::post('/whatsapp/contacts/store', [WhatsappController::class, 'storeContacts'])->name('whatsapp.contacts.store');
    Route::get('/whatsapp/contacts', [WhatsappController::class, 'contacts'])->name('whatsapp.contacts.index');
    Route::get('/whatsapp/contacts/{contact_id}/edit', [WhatsappController::class, 'editContact'])->name('whatsapp.contacts.edit');
    Route::put('/whatsapp/contacts/{contact_id}', [WhatsappController::class, 'updateContact'])->name('whatsapp.contacts.update');
    Route::delete('/whatsapp/contacts/{contact_id}', [WhatsappController::class, 'destroyContact'])->name('whatsapp.contacts.destroy');
    Route::get('/whatsapp/contacts/{contact_id}/messages', [WhatsappController::class, 'contactMessages'])->name('whatsapp.contacts.messages');
    Route::get('/whatsapp/contacts/{contact_id}/send-message', [WhatsappController::class, 'sendMessageToContact'])->name('whatsapp.contacts.send-message');
    Route::get('/whatsapp/contacts', [WhatsappController::class, 'contacts'])->name('whatsapp.contacts.index');
});

require __DIR__.'/auth.php';
// require __DIR__.'/api.php';
