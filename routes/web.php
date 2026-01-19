<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LowStockController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SalesReturnController;
use App\Http\Controllers\ReportController;

// ==========================================
// DASHBOARD ROUTES
// ==========================================
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/v2', fn() => view('dashboard-v2'))->name('dashboard.v2');
Route::get('/dashboard/sales', fn() => view('sales-dashboard'))->name('dashboard.sales');

// ==========================================
// RESOURCE CONTROLLERS (Existing)
// ==========================================
Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);
Route::resource('customers', CustomerController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('invoices', InvoiceController::class);
Route::resource('orders', OrderController::class)->except(['create', 'edit', 'update']);
Route::resource('sales-returns', SalesReturnController::class);
Route::resource('stock-adjustment', StockAdjustmentController::class)->except(['edit', 'update']);
Route::resource('warehouses', WarehouseController::class);

// ==========================================
// INVENTORY ROUTES
// ==========================================
Route::get('/expired-products', fn() => view('expired-products.index'))->name('expired-products.index');
Route::get('/low-stocks', [LowStockController::class, 'index'])->name('low-stocks.index');
Route::get('/sub-categories', fn() => view('sub-categories.index'))->name('sub-categories.index');
Route::get('/brands', fn() => view('brands.index'))->name('brands.index');
Route::get('/units', fn() => view('units.index'))->name('units.index');
Route::get('/variant-attributes', fn() => view('variant-attributes.index'))->name('variant-attributes.index');
Route::get('/warranties', fn() => view('warranties.index'))->name('warranties.index');
Route::get('/barcode', fn() => view('barcode.index'))->name('barcode.index');
Route::get('/qrcode', fn() => view('qrcode.index'))->name('qrcode.index');

// ==========================================
// STOCK ROUTES
// ==========================================
Route::get('/manage-stocks', fn() => view('manage-stocks.index'))->name('manage-stocks.index');
Route::get('/stock-transfer', fn() => view('stock-transfer.index'))->name('stock-transfer.index');

// ==========================================
// SALES ROUTES
// ==========================================
Route::get('/pos-orders', fn() => view('pos-orders.index'))->name('pos-orders.index');
Route::get('/quotations', fn() => view('quotations.index'))->name('quotations.index');

// POS Routes
Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
Route::get('/pos/v2', fn() => view('pos.pos2'))->name('pos.v2');
Route::get('/pos/v3', fn() => view('pos.pos3'))->name('pos.v3');
Route::get('/pos/v4', fn() => view('pos.pos4'))->name('pos.v4');
Route::get('/pos/v5', fn() => view('pos.pos5'))->name('pos.v5');
Route::post('/pos/checkout', [OrderController::class, 'store'])->name('pos.checkout');

// ==========================================
// PROMO ROUTES
// ==========================================
Route::get('/coupons', fn() => view('coupons.index'))->name('coupons.index');
Route::get('/gift-cards', fn() => view('gift-cards.index'))->name('gift-cards.index');
Route::get('/discount-plans', fn() => view('discount-plans.index'))->name('discount-plans.index');
Route::get('/discounts', fn() => view('discounts.index'))->name('discounts.index');

// ==========================================
// PURCHASES ROUTES
// ==========================================
Route::get('/purchases', fn() => view('purchases.index'))->name('purchases.index');
Route::get('/purchase-orders', fn() => view('purchase-orders.index'))->name('purchase-orders.index');
Route::get('/purchase-returns', fn() => view('purchase-returns.index'))->name('purchase-returns.index');

// ==========================================
// FINANCE & ACCOUNTS ROUTES
// ==========================================
Route::get('/expenses', fn() => view('expenses.index'))->name('expenses.index');
Route::get('/expense-categories', fn() => view('expense-categories.index'))->name('expense-categories.index');
Route::get('/income', fn() => view('income.index'))->name('income.index');
Route::get('/income-categories', fn() => view('income-categories.index'))->name('income-categories.index');
Route::get('/bank-accounts', fn() => view('bank-accounts.index'))->name('bank-accounts.index');
Route::get('/money-transfer', fn() => view('money-transfer.index'))->name('money-transfer.index');
Route::get('/balance-sheet', fn() => view('balance-sheet.index'))->name('balance-sheet.index');
Route::get('/trial-balance', fn() => view('trial-balance.index'))->name('trial-balance.index');
Route::get('/cash-flow', fn() => view('cash-flow.index'))->name('cash-flow.index');
Route::get('/account-statement', fn() => view('account-statement.index'))->name('account-statement.index');

// ==========================================
// PEOPLES ROUTES
// ==========================================
Route::get('/billers', fn() => view('billers.index'))->name('billers.index');
Route::get('/stores', fn() => view('stores.index'))->name('stores.index');

// ==========================================
// HRM ROUTES
// ==========================================
Route::get('/employees', fn() => view('employees.index'))->name('employees.index');
Route::get('/departments', fn() => view('departments.index'))->name('departments.index');
Route::get('/designations', fn() => view('designations.index'))->name('designations.index');
Route::get('/shifts', fn() => view('shifts.index'))->name('shifts.index');
Route::get('/attendance/employee', fn() => view('attendance.employee'))->name('attendance.employee');
Route::get('/attendance/admin', fn() => view('attendance.admin'))->name('attendance.admin');
Route::get('/leaves/admin', fn() => view('leaves.admin'))->name('leaves.admin');
Route::get('/leaves/employee', fn() => view('leaves.employee'))->name('leaves.employee');
Route::get('/leave-types', fn() => view('leave-types.index'))->name('leave-types.index');
Route::get('/holidays', fn() => view('holidays.index'))->name('holidays.index');
Route::get('/payroll/salary', fn() => view('payroll.salary'))->name('payroll.salary');
Route::get('/payroll/payslip', fn() => view('payroll.payslip'))->name('payroll.payslip');

// ==========================================
// REPORTS ROUTES
// ==========================================
Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
Route::get('/reports/best-seller', fn() => view('reports.best-seller'))->name('reports.best-seller');
Route::get('/reports/purchase', fn() => view('reports.purchase'))->name('reports.purchase');
Route::get('/reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
Route::get('/reports/stock-history', fn() => view('reports.stock-history'))->name('reports.stock-history');
Route::get('/reports/sold-stock', fn() => view('reports.sold-stock'))->name('reports.sold-stock');
Route::get('/reports/invoice', fn() => view('reports.invoice'))->name('reports.invoice');
Route::get('/reports/supplier', fn() => view('reports.supplier'))->name('reports.supplier');
Route::get('/reports/supplier-due', fn() => view('reports.supplier-due'))->name('reports.supplier-due');
Route::get('/reports/customer', fn() => view('reports.customer'))->name('reports.customer');
Route::get('/reports/customer-due', fn() => view('reports.customer-due'))->name('reports.customer-due');
Route::get('/reports/product', fn() => view('reports.product'))->name('reports.product');
Route::get('/reports/product-expiry', fn() => view('reports.product-expiry'))->name('reports.product-expiry');
Route::get('/reports/product-quantity-alert', fn() => view('reports.product-quantity-alert'))->name('reports.product-quantity-alert');
Route::get('/reports/expense', fn() => view('reports.expense'))->name('reports.expense');
Route::get('/reports/income', fn() => view('reports.income'))->name('reports.income');
Route::get('/reports/tax', fn() => view('reports.tax'))->name('reports.tax');
Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
Route::get('/reports/annual', fn() => view('reports.annual'))->name('reports.annual');

// ==========================================
// USER MANAGEMENT ROUTES
// ==========================================
Route::get('/users', fn() => view('users.index'))->name('users.index');
Route::get('/roles', fn() => view('roles.index'))->name('roles.index');
Route::get('/delete-account', fn() => view('delete-account.index'))->name('delete-account.index');

// ==========================================
// SETTINGS ROUTES
// ==========================================
// General Settings
Route::get('/settings', fn() => view('settings.index'))->name('settings.index');
Route::get('/settings/general', fn() => view('settings.general'))->name('settings.general');
Route::get('/settings/security', fn() => view('settings.security'))->name('settings.security');
Route::get('/settings/notification', fn() => view('settings.notification'))->name('settings.notification');
Route::get('/settings/connected-apps', fn() => view('settings.connected-apps'))->name('settings.connected-apps');

// Website Settings
Route::get('/settings/company', fn() => view('settings.company'))->name('settings.company');
Route::get('/settings/localization', fn() => view('settings.localization'))->name('settings.localization');
Route::get('/settings/prefixes', fn() => view('settings.prefixes'))->name('settings.prefixes');
Route::get('/settings/preferences', fn() => view('settings.preferences'))->name('settings.preferences');
Route::get('/settings/appearance', fn() => view('settings.appearance'))->name('settings.appearance');
Route::get('/settings/social-auth', fn() => view('settings.social-auth'))->name('settings.social-auth');
Route::get('/settings/language', fn() => view('settings.language'))->name('settings.language');

// System Settings
Route::get('/settings/email', fn() => view('settings.email'))->name('settings.email');
Route::get('/settings/sms', fn() => view('settings.sms'))->name('settings.sms');
Route::get('/settings/otp', fn() => view('settings.otp'))->name('settings.otp');
Route::get('/settings/gdpr', fn() => view('settings.gdpr'))->name('settings.gdpr');
Route::get('/settings/payment-gateway', fn() => view('settings.payment-gateway'))->name('settings.payment-gateway');
Route::get('/settings/ban-ip', fn() => view('settings.ban-ip'))->name('settings.ban-ip');
Route::get('/settings/storage', fn() => view('settings.storage'))->name('settings.storage');

// App Settings
Route::get('/settings/invoice', fn() => view('settings.invoice'))->name('settings.invoice');
Route::get('/settings/printer', fn() => view('settings.printer'))->name('settings.printer');
Route::get('/settings/pos', fn() => view('settings.pos'))->name('settings.pos');
Route::get('/settings/custom-fields', fn() => view('settings.custom-fields'))->name('settings.custom-fields');

// Financial Settings
Route::get('/settings/tax-rates', fn() => view('settings.tax-rates'))->name('settings.tax-rates');
Route::get('/settings/currency', fn() => view('settings.currency'))->name('settings.currency');

// ==========================================
// AUTHENTICATION ROUTES (Guest Views)
// ==========================================
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/register', fn() => view('auth.register'))->name('register');
Route::get('/forgot-password', fn() => view('auth.forgot-password'))->name('password.request');
Route::get('/reset-password', fn() => view('auth.reset-password'))->name('password.reset');
