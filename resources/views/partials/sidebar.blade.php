{{-- Sidebar Navigation --}}
<div class="sidebar" id="sidebar">
    {{-- Logo --}}
    <div class="sidebar-logo items-center active">
        <a href="{{ url('/') }}" class="logo logo-normal">
            <img src="{{ asset('assets/img/logo.svg') }}" alt="Img">
        </a>
        <a href="{{ url('/') }}" class="logo logo-white">
            <img src="{{ asset('assets/img/logo-white.svg') }}" alt="Img">
        </a>
        <a href="{{ url('/') }}" class="logo-small">
            <img src="{{ asset('assets/img/logo-small.png') }}" alt="Img">
        </a>
        <a id="toggle_btn" href="javascript:void(0);" class="flex items-center justify-center absolute end-[-13px] w-[25px] h-[25px] bg-primary text-white rounded-full opacity-100 cursor-pointer transition-all duration-300 hover:bg-primary-hover">
            <i data-feather="chevrons-left" class="feather-16"></i>
        </a>
    </div>
    
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                {{-- Main Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Main</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="subdrop flex items-center {{ request()->is('/') || request()->is('dashboard*') ? 'active' : '' }}">
                                <i class="ti ti-layout-grid text-[16px] me-2"></i><span>Dashboard</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ url('/') }}" class="flex items-center {{ request()->is('/') ? 'active' : '' }}">Admin Dashboard</a></li>
                                <li><a href="{{ route('dashboard.v2') }}" class="flex items-center {{ request()->is('dashboard/v2') ? 'active' : '' }}">Admin Dashboard 2</a></li>
                                <li><a href="{{ route('dashboard.sales') }}" class="flex items-center {{ request()->is('dashboard/sales') ? 'active' : '' }}">Sales Dashboard</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('pos') && !request()->is('pos/*') ? 'active' : '' }}">
                            <a href="{{ route('pos.index') }}" class="flex items-center">
                                <i class="ti ti-device-laptop text-[16px] me-2"></i><span>POS Terminal</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Inventory Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Inventory</h6>
                    <ul>
                        <li class="{{ request()->is('products*') && !request()->is('products/expired*') ? 'active' : '' }}">
                            <a href="{{ route('products.index') }}" class="flex items-center">
                                <i data-feather="box"></i><span>Products</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('products/create*') ? 'active' : '' }}">
                            <a href="{{ route('products.create') }}" class="flex items-center">
                                <i class="ti ti-table-plus text-[16px] me-2"></i><span>Create Product</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('expired-products*') ? 'active' : '' }}">
                            <a href="{{ route('expired-products.index') }}" class="flex items-center">
                                <i class="ti ti-progress-alert text-[16px] me-2"></i><span>Expired Products</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('low-stocks*') ? 'active' : '' }}">
                            <a href="{{ route('low-stocks.index') }}" class="flex items-center">
                                <i class="ti ti-trending-up-2 text-[16px] me-2"></i><span>Low Stocks</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('categories*') ? 'active' : '' }}">
                            <a href="{{ route('categories.index') }}" class="flex items-center">
                                <i class="ti ti-list-details text-[16px] me-2"></i><span>Category</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('sub-categories*') ? 'active' : '' }}">
                            <a href="{{ route('sub-categories.index') }}" class="flex items-center">
                                <i class="ti ti-carousel-vertical text-[16px] me-2"></i><span>Sub Category</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('brands*') ? 'active' : '' }}">
                            <a href="{{ route('brands.index') }}" class="flex items-center">
                                <i class="ti ti-triangles text-[16px] me-2"></i><span>Brands</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('units*') ? 'active' : '' }}">
                            <a href="{{ route('units.index') }}" class="flex items-center">
                                <i class="ti ti-brand-unity text-[16px] me-2"></i><span>Units</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('variant-attributes*') ? 'active' : '' }}">
                            <a href="{{ route('variant-attributes.index') }}" class="flex items-center">
                                <i class="ti ti-checklist text-[16px] me-2"></i><span>Variant Attributes</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('warranties*') ? 'active' : '' }}">
                            <a href="{{ route('warranties.index') }}" class="flex items-center">
                                <i class="ti ti-certificate text-[16px] me-2"></i><span>Warranties</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('barcode*') ? 'active' : '' }}">
                            <a href="{{ route('barcode.index') }}" class="flex items-center">
                                <i class="ti ti-barcode text-[16px] me-2"></i><span>Print Barcode</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('qrcode*') ? 'active' : '' }}">
                            <a href="{{ route('qrcode.index') }}" class="flex items-center">
                                <i class="ti ti-qrcode text-[16px] me-2"></i><span>Print QR Code</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Stock Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Stock</h6>
                    <ul>
                        <li class="{{ request()->is('manage-stocks*') ? 'active' : '' }}">
                            <a href="{{ route('manage-stocks.index') }}" class="flex items-center">
                                <i class="ti ti-stack-3 text-[16px] me-2"></i><span>Manage Stock</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('stock-adjustment*') ? 'active' : '' }}">
                            <a href="{{ route('stock-adjustment.index') }}" class="flex items-center">
                                <i class="ti ti-stairs-up text-[16px] me-2"></i><span>Stock Adjustment</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('stock-transfer*') ? 'active' : '' }}">
                            <a href="{{ route('stock-transfer.index') }}" class="flex items-center">
                                <i class="ti ti-stack-pop text-[16px] me-2"></i><span>Stock Transfer</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Sales Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Sales</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('orders*') ? 'active' : '' }}">
                                <i class="ti ti-layout-grid text-[16px] me-2"></i><span>Sales</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('orders.index') }}" class="flex items-center {{ request()->is('orders') ? 'active' : '' }}">Online Orders</a></li>
                                <li><a href="{{ route('pos-orders.index') }}" class="flex items-center {{ request()->is('pos-orders*') ? 'active' : '' }}">POS Orders</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('invoices*') ? 'active' : '' }}">
                            <a href="{{ route('invoices.index') }}" class="flex items-center">
                                <i class="ti ti-file-invoice text-[16px] me-2"></i><span>Invoices</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('sales-returns*') ? 'active' : '' }}">
                            <a href="{{ route('sales-returns.index') }}" class="flex items-center">
                                <i class="ti ti-receipt-refund text-[16px] me-2"></i><span>Sales Return</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('quotations*') ? 'active' : '' }}">
                            <a href="{{ route('quotations.index') }}" class="flex items-center">
                                <i class="ti ti-files text-[16px] me-2"></i><span>Quotation</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('pos*') ? 'active' : '' }}">
                                <i class="ti ti-device-laptop text-[16px] me-2"></i><span>POS</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('pos.index') }}" class="flex items-center">POS 1</a></li>
                                <li><a href="{{ route('pos.v2') }}" class="flex items-center">POS 2</a></li>
                                <li><a href="{{ route('pos.v3') }}" class="flex items-center">POS 3</a></li>
                                <li><a href="{{ route('pos.v4') }}" class="flex items-center">POS 4</a></li>
                                <li><a href="{{ route('pos.v5') }}" class="flex items-center">POS 5</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                {{-- Promo Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Promo</h6>
                    <ul>
                        <li class="{{ request()->is('coupons*') ? 'active' : '' }}">
                            <a href="{{ route('coupons.index') }}" class="flex items-center">
                                <i class="ti ti-ticket text-[16px] me-2"></i><span>Coupons</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('gift-cards*') ? 'active' : '' }}">
                            <a href="{{ route('gift-cards.index') }}" class="flex items-center">
                                <i class="ti ti-cards text-[16px] me-2"></i><span>Gift Cards</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('discount*') ? 'active' : '' }}">
                                <i class="ti ti-file-percent text-[16px] me-2"></i><span>Discount</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('discount-plans.index') }}" class="flex items-center">Discount Plan</a></li>
                                <li><a href="{{ route('discounts.index') }}" class="flex items-center">Discount</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                {{-- Purchases Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Purchases</h6>
                    <ul>
                        <li class="{{ request()->is('purchases') ? 'active' : '' }}">
                            <a href="{{ route('purchases.index') }}" class="flex items-center">
                                <i class="ti ti-shopping-bag text-[16px] me-2"></i><span>Purchases</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('purchase-orders*') ? 'active' : '' }}">
                            <a href="{{ route('purchase-orders.index') }}" class="flex items-center">
                                <i class="ti ti-file-unknown text-[16px] me-2"></i><span>Purchase Order</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('purchase-returns*') ? 'active' : '' }}">
                            <a href="{{ route('purchase-returns.index') }}" class="flex items-center">
                                <i class="ti ti-file-upload text-[16px] me-2"></i><span>Purchase Return</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Finance & Accounts Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Finance & Accounts</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('expenses*') ? 'active' : '' }}">
                                <i class="ti ti-file-stack text-[16px] me-2"></i><span>Expenses</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('expenses.index') }}" class="flex items-center">Expenses</a></li>
                                <li><a href="{{ route('expense-categories.index') }}" class="flex items-center">Expense Category</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('income*') ? 'active' : '' }}">
                                <i class="ti ti-file-pencil text-[16px] me-2"></i><span>Income</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('income.index') }}" class="flex items-center">Income</a></li>
                                <li><a href="{{ route('income-categories.index') }}" class="flex items-center">Income Category</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('bank-accounts*') ? 'active' : '' }}">
                            <a href="{{ route('bank-accounts.index') }}" class="flex items-center">
                                <i class="ti ti-building-bank text-[16px] me-2"></i><span>Bank Accounts</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('money-transfer*') ? 'active' : '' }}">
                            <a href="{{ route('money-transfer.index') }}" class="flex items-center">
                                <i class="ti ti-moneybag text-[16px] me-2"></i><span>Money Transfer</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('balance-sheet*') ? 'active' : '' }}">
                            <a href="{{ route('balance-sheet.index') }}" class="flex items-center">
                                <i class="ti ti-report-money text-[16px] me-2"></i><span>Balance Sheet</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('trial-balance*') ? 'active' : '' }}">
                            <a href="{{ route('trial-balance.index') }}" class="flex items-center">
                                <i class="ti ti-alert-circle text-[16px] me-2"></i><span>Trial Balance</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('cash-flow*') ? 'active' : '' }}">
                            <a href="{{ route('cash-flow.index') }}" class="flex items-center">
                                <i class="ti ti-zoom-money text-[16px] me-2"></i><span>Cash Flow</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('account-statement*') ? 'active' : '' }}">
                            <a href="{{ route('account-statement.index') }}" class="flex items-center">
                                <i class="ti ti-file-infinity text-[16px] me-2"></i><span>Account Statement</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Peoples Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Peoples</h6>
                    <ul>
                        <li class="{{ request()->is('customers*') ? 'active' : '' }}">
                            <a href="{{ route('customers.index') }}" class="flex items-center">
                                <i class="ti ti-users-group text-[16px] me-2"></i><span>Customers</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('billers*') ? 'active' : '' }}">
                            <a href="{{ route('billers.index') }}" class="flex items-center">
                                <i class="ti ti-user-up text-[16px] me-2"></i><span>Billers</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('suppliers*') ? 'active' : '' }}">
                            <a href="{{ route('suppliers.index') }}" class="flex items-center">
                                <i class="ti ti-user-dollar text-[16px] me-2"></i><span>Suppliers</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('stores*') ? 'active' : '' }}">
                            <a href="{{ route('stores.index') }}" class="flex items-center">
                                <i class="ti ti-home-bolt text-[16px] me-2"></i><span>Stores</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('warehouses*') ? 'active' : '' }}">
                            <a href="{{ route('warehouses.index') }}" class="flex items-center">
                                <i class="ti ti-archive text-[16px] me-2"></i><span>Warehouses</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- HRM Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">HRM</h6>
                    <ul>
                        <li class="{{ request()->is('employees*') ? 'active' : '' }}">
                            <a href="{{ route('employees.index') }}" class="flex items-center">
                                <i class="ti ti-user text-[16px] me-2"></i><span>Employees</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('departments*') ? 'active' : '' }}">
                            <a href="{{ route('departments.index') }}" class="flex items-center">
                                <i class="ti ti-compass text-[16px] me-2"></i><span>Departments</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('designations*') ? 'active' : '' }}">
                            <a href="{{ route('designations.index') }}" class="flex items-center">
                                <i class="ti ti-git-merge text-[16px] me-2"></i><span>Designation</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('shifts*') ? 'active' : '' }}">
                            <a href="{{ route('shifts.index') }}" class="flex items-center">
                                <i class="ti ti-arrows-shuffle text-[16px] me-2"></i><span>Shifts</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('attendance*') ? 'active' : '' }}">
                                <i class="ti ti-user-cog text-[16px] me-2"></i><span>Attendance</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('attendance.employee') }}" class="flex items-center">Employee</a></li>
                                <li><a href="{{ route('attendance.admin') }}" class="flex items-center">Admin</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('leaves*') ? 'active' : '' }}">
                                <i class="ti ti-calendar text-[16px] me-2"></i><span>Leaves</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('leaves.admin') }}" class="flex items-center">Admin Leaves</a></li>
                                <li><a href="{{ route('leaves.employee') }}" class="flex items-center">Employee Leaves</a></li>
                                <li><a href="{{ route('leave-types.index') }}" class="flex items-center">Leave Types</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('holidays*') ? 'active' : '' }}">
                            <a href="{{ route('holidays.index') }}" class="flex items-center">
                                <i class="ti ti-calendar-share text-[16px] me-2"></i><span>Holidays</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('payroll*') ? 'active' : '' }}">
                                <i class="ti ti-file-dollar text-[16px] me-2"></i><span>Payroll</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('payroll.salary') }}" class="flex items-center">Employee Salary</a></li>
                                <li><a href="{{ route('payroll.payslip') }}" class="flex items-center">Payslip</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

                {{-- Reports Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Reports</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-chart-bar text-[16px] me-2"></i><span>Sales Report</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('reports.sales') }}" class="flex items-center">Sales Report</a></li>
                                <li><a href="{{ route('reports.best-seller') }}" class="flex items-center">Best Seller</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('reports/purchase*') ? 'active' : '' }}">
                            <a href="{{ route('reports.purchase') }}" class="flex items-center">
                                <i class="ti ti-chart-pie-2 text-[16px] me-2"></i><span>Purchase Report</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-triangle-inverted text-[16px] me-2"></i><span>Inventory Report</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('reports.inventory') }}" class="flex items-center">Inventory Report</a></li>
                                <li><a href="{{ route('reports.stock-history') }}" class="flex items-center">Stock History</a></li>
                                <li><a href="{{ route('reports.sold-stock') }}" class="flex items-center">Sold Stock</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('reports/invoice*') ? 'active' : '' }}">
                            <a href="{{ route('reports.invoice') }}" class="flex items-center">
                                <i class="ti ti-businessplan text-[16px] me-2"></i><span>Invoice Report</span>
                            </a>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-user-star text-[16px] me-2"></i><span>Supplier Report</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('reports.supplier') }}" class="flex items-center">Supplier Report</a></li>
                                <li><a href="{{ route('reports.supplier-due') }}" class="flex items-center">Supplier Due Report</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-report text-[16px] me-2"></i><span>Customer Report</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('reports.customer') }}" class="flex items-center">Customer Report</a></li>
                                <li><a href="{{ route('reports.customer-due') }}" class="flex items-center">Customer Due Report</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-report-analytics text-[16px] me-2"></i><span>Product Report</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('reports.product') }}" class="flex items-center">Product Report</a></li>
                                <li><a href="{{ route('reports.product-expiry') }}" class="flex items-center">Product Expiry Report</a></li>
                                <li><a href="{{ route('reports.product-quantity-alert') }}" class="flex items-center">Product Quantity Alert</a></li>
                            </ul>
                        </li>
                        <li class="{{ request()->is('reports/expense*') ? 'active' : '' }}">
                            <a href="{{ route('reports.expense') }}" class="flex items-center">
                                <i class="ti ti-file-vector text-[16px] me-2"></i><span>Expense Report</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('reports/income*') ? 'active' : '' }}">
                            <a href="{{ route('reports.income') }}" class="flex items-center">
                                <i class="ti ti-chart-ppf text-[16px] me-2"></i><span>Income Report</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('reports/tax*') ? 'active' : '' }}">
                            <a href="{{ route('reports.tax') }}" class="flex items-center">
                                <i class="ti ti-chart-dots-2 text-[16px] me-2"></i><span>Tax Report</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('reports/profit-loss*') ? 'active' : '' }}">
                            <a href="{{ route('reports.profit-loss') }}" class="flex items-center">
                                <i class="ti ti-chart-donut text-[16px] me-2"></i><span>Profit & Loss</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('reports/annual*') ? 'active' : '' }}">
                            <a href="{{ route('reports.annual') }}" class="flex items-center">
                                <i class="ti ti-report-search text-[16px] me-2"></i><span>Annual Report</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- User Management Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">User Management</h6>
                    <ul>
                        <li class="{{ request()->is('users') ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}" class="flex items-center">
                                <i class="ti ti-shield-up text-[16px] me-2"></i><span>Users</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('roles*') ? 'active' : '' }}">
                            <a href="{{ route('roles.index') }}" class="flex items-center">
                                <i class="ti ti-jump-rope text-[16px] me-2"></i><span>Roles & Permissions</span>
                            </a>
                        </li>
                        <li class="{{ request()->is('delete-account*') ? 'active' : '' }}">
                            <a href="{{ route('delete-account.index') }}" class="flex items-center">
                                <i class="ti ti-trash-x text-[16px] me-2"></i><span>Delete Account Request</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Settings Section --}}
                <li class="submenu-open">
                    <h6 class="font-bold text-xs text-[#092C4C] mt-0 mb-2">Settings</h6>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center {{ request()->is('settings*') ? 'active' : '' }}">
                                <i class="ti ti-settings text-[16px] me-2"></i><span>General Settings</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('settings.general') }}" class="flex items-center">General</a></li>
                                <li><a href="{{ route('settings.security') }}" class="flex items-center">Security</a></li>
                                <li><a href="{{ route('settings.notification') }}" class="flex items-center">Notifications</a></li>
                                <li><a href="{{ route('settings.connected-apps') }}" class="flex items-center">Connected Apps</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-world text-[16px] me-2"></i><span>Website Settings</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('settings.company') }}" class="flex items-center">Company Settings</a></li>
                                <li><a href="{{ route('settings.localization') }}" class="flex items-center">Localization</a></li>
                                <li><a href="{{ route('settings.prefixes') }}" class="flex items-center">Prefixes</a></li>
                                <li><a href="{{ route('settings.preferences') }}" class="flex items-center">Preferences</a></li>
                                <li><a href="{{ route('settings.appearance') }}" class="flex items-center">Appearance</a></li>
                                <li><a href="{{ route('settings.social-auth') }}" class="flex items-center">Social Authentication</a></li>
                                <li><a href="{{ route('settings.language') }}" class="flex items-center">Language</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-tool text-[16px] me-2"></i><span>System Settings</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('settings.email') }}" class="flex items-center">Email Settings</a></li>
                                <li><a href="{{ route('settings.sms') }}" class="flex items-center">SMS Settings</a></li>
                                <li><a href="{{ route('settings.otp') }}" class="flex items-center">OTP Settings</a></li>
                                <li><a href="{{ route('settings.gdpr') }}" class="flex items-center">GDPR Settings</a></li>
                                <li><a href="{{ route('settings.payment-gateway') }}" class="flex items-center">Payment Gateway</a></li>
                                <li><a href="{{ route('settings.ban-ip') }}" class="flex items-center">Ban IP Address</a></li>
                                <li><a href="{{ route('settings.storage') }}" class="flex items-center">Storage Settings</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-apps text-[16px] me-2"></i><span>App Settings</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('settings.invoice') }}" class="flex items-center">Invoice Settings</a></li>
                                <li><a href="{{ route('settings.printer') }}" class="flex items-center">Printer Settings</a></li>
                                <li><a href="{{ route('settings.pos') }}" class="flex items-center">POS Settings</a></li>
                                <li><a href="{{ route('settings.custom-fields') }}" class="flex items-center">Custom Fields</a></li>
                            </ul>
                        </li>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="flex items-center">
                                <i class="ti ti-money text-[16px] me-2"></i><span>Financial Settings</span><span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li><a href="{{ route('settings.tax-rates') }}" class="flex items-center">Tax Rates</a></li>
                                <li><a href="{{ route('settings.currency') }}" class="flex items-center">Currencies</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</div>
