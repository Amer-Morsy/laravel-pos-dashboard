<!DOCTYPE html>
<html lang="en" data-layout-mode="light_mode">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS | {{ config('app.name') }}</title>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.png') }}">

    <!-- Animation CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/@simonwep/pickr/themes/nano.min.css') }}">

    <!-- Flowbite CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/flowbite.min.css') }}">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/owlcarousel/owl.theme.default.min.css') }}">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <div id="global-loader">
        <div class="whirly-loader"> </div>
    </div>

    <div class="main-wrapper pos-five">
        <!-- Header -->
        <div class="header pos-header">
            <div class="main-header h-[inherit]">
                <div class="header-left block flex items-center">
                    <a href="{{ route('dashboard') }}" class="logo logo-normal">
                        <img src="{{ asset('assets/img/logo.svg') }}" alt="Img">
                    </a>
                    <a href="{{ route('dashboard') }}" class="logo logo-white">
                        <img src="{{ asset('assets/img/logo-white.svg') }}" alt="Img">
                    </a>
                </div>

                <ul class="nav user-menu items-center justify-center relative h-full transition-all duration-[0.5s] ease-[ease] m-0 pr-6">
                    <li class="nav-item time-nav">
                        <span class="bg-teal text-white inline-flex items-center rounded"><img src="{{ asset('assets/img/icons/clock-icon.svg') }}" alt="img" class="me-2"> <span id="current-time">00:00:00</span></span>
                    </li>

                    <li class="nav-item pos-nav border-0 p-0">
                        <a href="{{ route('dashboard') }}" class="btn bg-purple btn-md inline-flex items-center">
                            <i class="ti ti-world me-1"></i>Dashboard
                        </a>
                    </li>

                    <li class="nav-item nav-item-box">
                        <a href="javascript:void(0);" id="btnFullscreen">
                            <i class="ti ti-maximize"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- /Header -->

        <div class="content p-4">
            <div class="grid grid-cols-12 gap-4">
                <div class="md:col-span-12 lg:col-span-12 xl:col-span-8">
                    <!-- Categories -->
                    <div class="tabs_wrapper d-flex flex-wrap border-bottom-0 pb-4">
                        <ul class="tabs owl-carousel owl-theme owl-product border-0">
                            <li class="active" id="all">
                                <a href="javascript:void(0);" class="block">
                                    <img src="{{ asset('assets/img/categories/category-01.png') }}" alt="Start" class="w-16 h-16 object-contain">
                                </a>
                                <h6 class="mt-2 text-sm font-medium">
                                    <a href="javascript:void(0);" class="text-gray-800 hover:text-gray-900">All</a>
                                </h6>
                            </li>
                            @foreach($categories as $category)
                            <li id="cat-{{ $category->id }}">
                                <a href="javascript:void(0);" class="block">
                                    <img src="{{ $category->image ? Storage::url($category->image) : asset('assets/img/categories/category-02.png') }}" alt="{{ $category->name }}" class="w-16 h-16 object-contain">
                                </a>
                                <h6 class="mt-2 text-sm font-medium">
                                    <a href="javascript:void(0);" class="text-gray-800 hover:text-gray-900">{{ $category->name }}</a>
                                </h6>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- /Categories -->

                    <!-- Products -->
                    <div class="pos-products">
                        <div class="tabs_container">
                            <!-- All Products -->
                            <div class="tab_content active" data-tab="all">
                                <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
                                    @foreach($products as $product)
                                    <div class="product-info card mb-0" onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})">
                                        <a href="javascript:void(0);" class="pro-img">
                                            <img src="{{ $product->image ? Storage::url($product->image) : asset('assets/img/products/pos-product-01.png') }}" alt="{{ $product->name }}">
                                        </a>
                                        <h6 class="cat-name"><a href="javascript:void(0);">{{ $product->category->name }}</a></h6>
                                        <h6 class="product-name"><a href="javascript:void(0);">{{ $product->name }}</a></h6>
                                        <div class="flex items-center justify-between price">
                                            <p class="text-gray-900 mb-0">${{ number_format($product->price, 2) }}</p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Category Products -->
                            @foreach($categories as $category)
                            <div class="tab_content hidden" data-tab="cat-{{ $category->id }}">
                                <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
                                    @foreach($category->products as $product)
                                    <div class="product-info card mb-0" onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }})">
                                        <a href="javascript:void(0);" class="pro-img">
                                            <img src="{{ $product->image ? Storage::url($product->image) : asset('assets/img/products/pos-product-01.png') }}" alt="{{ $product->name }}">
                                        </a>
                                        <h6 class="cat-name"><a href="javascript:void(0);">{{ $category->name }}</a></h6>
                                        <h6 class="product-name"><a href="javascript:void(0);">{{ $product->name }}</a></h6>
                                        <div class="flex items-center justify-between price">
                                            <p class="text-gray-900 mb-0">${{ number_format($product->price, 2) }}</p>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="md:col-span-12 lg:col-span-12 xl:col-span-4 ps-0 theiaStickySidebar lg:flex w-full">
                    <aside class="product-order-list bg-secondary-transparent flex-fill">
                        <div class="card">
                            <div class="card-body">
                                <div class="order-head flex items-center justify-between w-full">
                                    <div><h3>Order List</h3></div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-[11px] bg-dark text-white rounded px-2">#ORD001</span>
                                        <a class="text-danger text-[16px]" href="javascript:void(0);" onclick="clearCart()"><i class="ti ti-trash-x-filled"></i></a>
                                    </div>
                                </div>

                                <div class="product-added block-section">
                                    <div class="head-text flex items-center justify-between mb-3">
                                        <h5 class="me-2">Order Details</h5>
                                        <div class="bg-light text-gray-900 text-[12px] font-semibold py-2 px-2 border rounded">
                                            Items : <span class="text-teal" id="cart-count">0</span>
                                        </div>
                                    </div>

                                    <div class="product-wrap">
                                        <div id="cart-items" class="product-list border-0 p-0">
                                            <!-- Cart items will be added here -->
                                            <div class="empty-cart text-center" id="empty-cart-msg">
                                                <div class="text-[24px] mb-1"><i class="ti ti-shopping-cart"></i></div>
                                                <p class="font-bold">No Products Selected</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="order-total bg-total bg-white !p-0 mt-3">
                                    <h5 class="mb-3">Payment Summary</h5>
                                    <table class="table table-borderless w-full">
                                        <tr>
                                            <td>Sub Total</td>
                                            <td class="text-gray-900 text-right" id="subtotal">$0.00</td>
                                        </tr>
                                        <tr>
                                            <td class="font-bold border-t border-dashed !bg-white">Total Payable</td>
                                            <td class="text-gray-900 font-bold text-right border-t border-dashed !bg-white" id="total">$0.00</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 mt-3">
                            <a href="javascript:void(0);" class="btn bg-secondary border border-secondary text-white text-center hover:bg-secondary-hover hover:text-white flex items-center justify-center flex-1 m-0">
                                <i class="ti ti-shopping-cart me-2"></i>Place Order
                            </a>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/feather.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.slimscroll.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/js/flowbite.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/theia-sticky-sidebar/ResizeSensor.js') }}"></script>
    <script src="{{ asset('assets/plugins/theia-sticky-sidebar/theia-sticky-sidebar.js') }}"></script>
    <script src="{{ asset('assets/js/theme-script.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>

    <script>
        function updateTime() {
            const now = new Date();
            document.getElementById('current-time').innerText = now.toLocaleTimeString();
        }
        setInterval(updateTime, 1000);
        updateTime();

        let cart = [];

        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                existingItem.qty++;
            } else {
                cart.push({ id, name, price, qty: 1 });
            }
            renderCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id !== id);
            renderCart();
        }

        function updateQty(id, change) {
            const item = cart.find(item => item.id === id);
            if (item) {
                item.qty += change;
                if (item.qty <= 0) {
                    removeFromCart(id);
                } else {
                    renderCart();
                }
            }
        }

        function clearCart() {
            cart = [];
            renderCart();
        }

        function renderCart() {
            const cartContainer = document.getElementById('cart-items');
            const emptyMsg = document.getElementById('empty-cart-msg');
            const cartCount = document.getElementById('cart-count');
            const subtotalEl = document.getElementById('subtotal');
            const totalEl = document.getElementById('total');

            cartContainer.innerHTML = '';
            
            if (cart.length === 0) {
                cartContainer.appendChild(emptyMsg);
                emptyMsg.style.display = 'block';
            } else {
                emptyMsg.style.display = 'none';
                const table = document.createElement('table');
                table.className = 'table table-borderless';
                
                let tbodyContent = '<thead><tr><th class="font-bold bg-light">Item</th><th class="font-bold bg-light">QTY</th><th class="font-bold bg-light text-end">Cost</th></tr></thead><tbody>';
                let total = 0;

                cart.forEach(item => {
                    const itemTotal = item.price * item.qty;
                    total += itemTotal;
                    tbodyContent += `
                        <tr>
                            <td>
                                <div class="flex items-center">
                                    <a class="delete-icon mr-2" href="javascript:void(0);" onclick="removeFromCart(${item.id})"><i class="ti ti-trash-x-filled"></i></a>
                                    <h6 class="text-[13px] font-normal">${item.name}</h6>
                                </div>
                            </td>
                            <td>
                                <div class="qty-item m-0">
                                    <a href="javascript:void(0);" class="dec flex justify-center items-center" onclick="updateQty(${item.id}, -1)"><i class="ti ti-minus"></i></a>
                                    <input type="text" class="form-control text-center" value="${item.qty}" readonly>
                                    <a href="javascript:void(0);" class="inc flex justify-center items-center" onclick="updateQty(${item.id}, 1)"><i class="ti ti-plus"></i></a>
                                </div>
                            </td>
                            <td class="text-[13px] font-semibold text-gray-900 text-end">$${itemTotal.toFixed(2)}</td>
                        </tr>
                    `;
                });

                tbodyContent += '</tbody>';
                table.innerHTML = tbodyContent;
                cartContainer.appendChild(table);
            }

            const totalAmount = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            cartCount.innerText = cart.length;
            subtotalEl.innerText = '$' + totalAmount.toFixed(2);
            totalEl.innerText = '$' + totalAmount.toFixed(2);
        }
    </script>
</body>
</html>
