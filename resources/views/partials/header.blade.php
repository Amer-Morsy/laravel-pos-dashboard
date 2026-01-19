{{-- Header Component --}}
<div class="header">
    <div class="main-header h-[inherit]">
        {{-- Logo --}}
        <div class="header-left active">
            <a href="{{ url('/') }}" class="logo logo-normal">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="Img">
            </a>
            <a href="{{ url('/') }}" class="logo logo-white">
                <img src="{{ asset('assets/img/logo-white.svg') }}" alt="Img">
            </a>
            <a href="{{ url('/') }}" class="logo-small">
                <img src="{{ asset('assets/img/logo-small.png') }}" alt="Img">
            </a>
        </div>

        <a id="mobile_btn" class="mobile_btn" href="#sidebar">
            <span class="bar-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </a>

        {{-- Header Menu --}}
        <ul class="nav user-menu items-center justify-center relative h-full transition-all duration-[0.5s] ease-[ease] m-0 pr-6">
            {{-- Search --}}
            <li class="nav-item nav-searchinputs">
                <div class="top-nav-search">
                    <a href="javascript:void(0);" class="responsive-search hidden text-white text-xl h-[60px] leading-[60px] px-[15px]">
                        <i class="fa fa-search"></i>
                    </a>
                    <form action="{{ route('products.index') }}" method="GET" class="dropdown relative">
                        <div class="searchinputs input-group dropdown-toggle" id="dropdownMenuClickable" data-dropdown-toggle="search-dropdown">
                            <input type="text" name="search" placeholder="Search products..." class="focus:border-border-color focus:ring-0">
                            <div class="search-addon">
                                <span class="flex items-center justify-center cursor-pointer text-[#A6AAAF] rounded-[5px] absolute -translate-y-2/4 z-[9] start-2 top-1/2"><i class="ti ti-search"></i></span>
                            </div>
                            <span class="input-group-text">
                                <kbd class="flex items-center bg-secondary-transparent text-[10px] font-medium text-text-title py-0.5 p-1 rounded-[5px]"><img src="{{ asset('assets/img/icons/command.svg') }}" alt="img" class="me-1">K</kbd>
                            </span>
                        </div>
                        <div id="search-dropdown" class="dropdown-menu hidden w-full">
                            <!-- Search results will go here -->
                        </div>
                    </form>
                </div>
            </li>

            {{-- Quick Stats --}}
            <li class="nav-item dropdown relative link-nav hidden lg:block">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link flex items-center gap-2 text-sm" data-dropdown-toggle="stats-dropdown">
                    <i class="ti ti-chart-bar text-primary"></i>
                    <span class="text-gray-600">Quick Stats</span>
                </a>
                <div id="stats-dropdown" class="dropdown-menu hidden p-4 w-[320px]">
                    <h6 class="font-bold mb-3">Today's Summary</h6>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('orders.index') }}" class="p-3 bg-primary-transparent rounded-lg hover:bg-primary hover:text-white transition-all group">
                            <p class="text-xs text-gray-500 group-hover:text-white/80">Orders Today</p>
                            <p class="text-xl font-bold text-primary group-hover:text-white">{{ \App\Models\Order::whereDate('created_at', today())->count() }}</p>
                        </a>
                        <a href="{{ route('reports.sales') }}" class="p-3 bg-success-transparent rounded-lg hover:bg-success hover:text-white transition-all group">
                            <p class="text-xs text-gray-500 group-hover:text-white/80">Sales Today</p>
                            <p class="text-xl font-bold text-success group-hover:text-white">${{ number_format(\App\Models\Order::whereDate('created_at', today())->sum('total'), 0) }}</p>
                        </a>
                        <a href="{{ route('low-stocks.index') }}" class="p-3 bg-warning-transparent rounded-lg hover:bg-warning hover:text-white transition-all group">
                            <p class="text-xs text-gray-500 group-hover:text-white/80">Low Stock</p>
                            <p class="text-xl font-bold text-warning group-hover:text-white">{{ \App\Models\Product::where('stock', '<=', 10)->count() }}</p>
                        </a>
                        <a href="{{ route('customers.index') }}" class="p-3 bg-info-transparent rounded-lg hover:bg-info hover:text-white transition-all group">
                            <p class="text-xs text-gray-500 group-hover:text-white/80">Customers</p>
                            <p class="text-xl font-bold text-info group-hover:text-white">{{ \App\Models\Customer::count() }}</p>
                        </a>
                    </div>
                </div>
            </li>

            {{-- Add New Dropdown --}}
            <li class="nav-item dropdown relative link-nav">
                <a href="javascript:void(0);" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover hover:text-white btn-md inline-flex items-center" data-dropdown-toggle="new-dropdown">
                    <i class="ti ti-circle-plus me-1"></i>Add New
                </a>
                <div id="new-dropdown" class="dropdown-menu hidden p-5 w-[450px] dropdown-menu hidden-center">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-[8px]">
                        <div>
                            <a href="{{ route('products.create') }}" class="group block text-center border border-border-color rounded-[8px] p-[10px] hover:bg-primary-100 hover:border-primary-100 transition-all">
                                <span class="w-[36px] h-[36px] rounded-[8px] mx-auto mb-2 inline-flex items-center justify-center text-secondary bg-secondary-transparent group-hover:bg-primary group-hover:text-white transition-all">
                                    <i class="ti ti-package"></i>
                                </span>
                                <p class="text-[13px] text-text-default group-hover:text-primary">Product</p>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('categories.create') }}" class="group block text-center border border-border-color rounded-[8px] p-[10px] hover:bg-primary-100 hover:border-primary-100 transition-all">
                                <span class="w-[36px] h-[36px] rounded-[8px] mx-auto mb-2 inline-flex items-center justify-center text-secondary bg-secondary-transparent group-hover:bg-primary group-hover:text-white transition-all">
                                    <i class="ti ti-brand-codepen"></i>
                                </span>
                                <p class="text-[13px] text-text-default group-hover:text-primary">Category</p>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('customers.create') }}" class="group block text-center border border-border-color rounded-[8px] p-[10px] hover:bg-primary-100 hover:border-primary-100 transition-all">
                                <span class="w-[36px] h-[36px] rounded-[8px] mx-auto mb-2 inline-flex items-center justify-center text-secondary bg-secondary-transparent group-hover:bg-primary group-hover:text-white transition-all">
                                    <i class="ti ti-users"></i>
                                </span>
                                <p class="text-[13px] text-text-default group-hover:text-primary">Customer</p>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('suppliers.create') }}" class="group block text-center border border-border-color rounded-[8px] p-[10px] hover:bg-primary-100 hover:border-primary-100 transition-all">
                                <span class="w-[36px] h-[36px] rounded-[8px] mx-auto mb-2 inline-flex items-center justify-center text-secondary bg-secondary-transparent group-hover:bg-primary group-hover:text-white transition-all">
                                    <i class="ti ti-user-dollar"></i>
                                </span>
                                <p class="text-[13px] text-text-default group-hover:text-primary">Supplier</p>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('invoices.create') }}" class="group block text-center border border-border-color rounded-[8px] p-[10px] hover:bg-primary-100 hover:border-primary-100 transition-all">
                                <span class="w-[36px] h-[36px] rounded-[8px] mx-auto mb-2 inline-flex items-center justify-center text-secondary bg-secondary-transparent group-hover:bg-primary group-hover:text-white transition-all">
                                    <i class="ti ti-file-invoice"></i>
                                </span>
                                <p class="text-[13px] text-text-default group-hover:text-primary">Invoice</p>
                            </a>
                        </div>
                        <div>
                            <a href="{{ route('stock-adjustment.create') }}" class="group block text-center border border-border-color rounded-[8px] p-[10px] hover:bg-primary-100 hover:border-primary-100 transition-all">
                                <span class="w-[36px] h-[36px] rounded-[8px] mx-auto mb-2 inline-flex items-center justify-center text-secondary bg-secondary-transparent group-hover:bg-primary group-hover:text-white transition-all">
                                    <i class="ti ti-adjustments"></i>
                                </span>
                                <p class="text-[13px] text-text-default group-hover:text-primary">Adjustment</p>
                            </a>
                        </div>
                    </div>
                </div>
            </li>

            {{-- POS Button --}}
            <li class="nav-item pos-nav">
                <a href="{{ route('pos.index') }}" class="btn bg-dark border border-dark text-white text-center hover:bg-black hover:text-white btn-md inline-flex items-center">
                    <i class="ti ti-device-laptop me-1"></i>POS
                </a>
            </li>

            {{-- Fullscreen --}}
            <li class="nav-item nav-item-box">
                <a href="javascript:void(0);" id="btnFullscreen">
                    <i class="ti ti-maximize"></i>
                </a>
            </li>

            {{-- Quick Links --}}
            <li class="nav-item dropdown relative nav-item-box">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-dropdown-toggle="quicklinks-dropdown">
                    <i class="ti ti-apps"></i>
                </a>
                <div id="quicklinks-dropdown" class="dropdown-menu hidden p-4 w-[280px]">
                    <h6 class="font-bold mb-3">Quick Links</h6>
                    <div class="grid grid-cols-3 gap-2">
                        <a href="{{ route('products.index') }}" class="flex flex-col items-center p-2 rounded hover:bg-gray-100 transition-all">
                            <i class="ti ti-package text-xl text-primary mb-1"></i>
                            <span class="text-xs">Products</span>
                        </a>
                        <a href="{{ route('orders.index') }}" class="flex flex-col items-center p-2 rounded hover:bg-gray-100 transition-all">
                            <i class="ti ti-shopping-cart text-xl text-success mb-1"></i>
                            <span class="text-xs">Orders</span>
                        </a>
                        <a href="{{ route('invoices.index') }}" class="flex flex-col items-center p-2 rounded hover:bg-gray-100 transition-all">
                            <i class="ti ti-file-invoice text-xl text-info mb-1"></i>
                            <span class="text-xs">Invoices</span>
                        </a>
                        <a href="{{ route('customers.index') }}" class="flex flex-col items-center p-2 rounded hover:bg-gray-100 transition-all">
                            <i class="ti ti-users-group text-xl text-warning mb-1"></i>
                            <span class="text-xs">Customers</span>
                        </a>
                        <a href="{{ route('reports.sales') }}" class="flex flex-col items-center p-2 rounded hover:bg-gray-100 transition-all">
                            <i class="ti ti-chart-bar text-xl text-purple-500 mb-1"></i>
                            <span class="text-xs">Reports</span>
                        </a>
                        <a href="{{ url('/settings') }}" class="flex flex-col items-center p-2 rounded hover:bg-gray-100 transition-all">
                            <i class="ti ti-settings text-xl text-gray-500 mb-1"></i>
                            <span class="text-xs">Settings</span>
                        </a>
                    </div>
                </div>
            </li>

            {{-- Notifications --}}
            <li class="nav-item dropdown relative nav-item-box">
                <a href="javascript:void(0);" class="dropdown-toggle nav-link" data-dropdown-toggle="notification-dropdown">
                    <i class="ti ti-bell"></i>
                    @php
                        $lowStockCount = \App\Models\Product::where('stock', '<=', 10)->count();
                    @endphp
                    @if($lowStockCount > 0)
                    <span class="absolute -top-1 -right-1 w-5 h-5 text-xs bg-danger text-white rounded-full flex items-center justify-center">{{ $lowStockCount > 9 ? '9+' : $lowStockCount }}</span>
                    @endif
                </a>
                <div id="notification-dropdown" class="dropdown-menu hidden notifications w-[350px] right-0">
                    <div class="border-b border-border-color text-center text-[12px] px-[20px] py-[15px] flex items-center justify-between">
                        <h5 class="notification-title font-bold">Notifications</h5>
                        <a href="{{ route('low-stocks.index') }}" class="text-primary font-medium text-xs">View All</a>
                    </div>
                    <div class="noti-content">
                        @if($lowStockCount > 0)
                        <a href="{{ route('low-stocks.index') }}" class="flex items-center p-3 hover:bg-gray-50 border-b">
                            <span class="w-10 h-10 rounded-full bg-warning-transparent text-warning flex items-center justify-center me-3">
                                <i class="ti ti-alert-triangle"></i>
                            </span>
                            <div class="flex-1">
                                <p class="font-medium text-sm">Low Stock Alert</p>
                                <p class="text-xs text-gray-500">{{ $lowStockCount }} product(s) need restocking</p>
                            </div>
                        </a>
                        @else
                        <div class="p-4 text-center text-gray-500">
                            <i class="ti ti-check-circle text-success text-2xl mb-2"></i>
                            <p class="text-sm">All stock levels healthy!</p>
                        </div>
                        @endif
                    </div>
                </div>
            </li>

            {{-- Settings --}}
            <li class="nav-item nav-item-box">
                <a href="{{ url('/settings') }}"><i class="ti ti-settings"></i></a>
            </li>

            {{-- Profile --}}
            <li class="nav-item dropdown relative profile-nav">
                <a href="javascript:void(0);" class="nav-link userset" data-dropdown-toggle="profile-dropdown">
                    <span class="user-info p-0">
                        <span class="user-letter flex items-center justify-center text-white w-8 h-8 font-semibold text-[15px] rounded-[10px]">
                            <img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt="Img" class="img-fluid">
                        </span>
                    </span>
                </a>
                <div id="profile-dropdown" class="dropdown-menu menu-drop-user hidden">
                    <div class="bg-light mb-2 p-4 rounded-[5px] flex items-center">
                        <span class="user-img me-2">
                            <img src="{{ asset('assets/img/profiles/avator1.jpg') }}" alt="Img" class="w-10 h-10 shrink-0 rounded-[50%]">
                        </span>
                        <div>
                            <h6 class="font-medium">Admin</h6>
                            <p>Super Admin</p>
                        </div>
                    </div>
                    <a class="dropdown-item flex items-center font-medium px-4 py-2 hover:text-primary hover:bg-primary/5" href="#">
                        <i class="ti ti-user-circle me-2"></i>My Profile
                    </a>
                    <a class="dropdown-item flex items-center font-medium px-4 py-2 hover:text-primary hover:bg-primary/5" href="{{ url('/settings') }}">
                        <i class="ti ti-settings-2 me-2"></i>Settings
                    </a>
                    <hr class="my-2">
                    <a class="dropdown-item flex items-center font-medium text-danger px-4 py-2 hover:text-danger-hover hover:bg-primary/5" href="#">
                        <i class="ti ti-logout me-2"></i>Logout
                    </a>
                </div>
            </li>
        </ul>

        {{-- Mobile Menu --}}
        <div class="dropdown mobile-user-menu">
            <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-dropdown-toggle="mobile-dropdown"><i class="fa fa-ellipsis-v"></i></a>
            <div class="dropdown-menu hidden dropdown-menu hidden-right" id="mobile-dropdown">
                <a class="flex items-center font-medium px-4 py-2 hover:text-primary hover:bg-primary/5" href="#">My Profile</a>
                <a class="flex items-center font-medium px-4 py-2 hover:text-primary hover:bg-primary/5" href="{{ url('/settings') }}">Settings</a>
                <a class="flex items-center font-medium px-4 py-2 hover:text-primary hover:bg-primary/5" href="#">Logout</a>
            </div>
        </div>
    </div>
</div>
