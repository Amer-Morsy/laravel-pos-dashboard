@extends('layouts.master')

@section('title', 'Products')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <!-- Page Header -->
        <div class="mb-7 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h4 class="mb-1 text-[18px] font-bold flex items-center">
                    Product List
                </h4>
                <h6 class="text-sm font-normal text-gray-500">Manage your products</h6>
            </div>

            <div>
                <a href="{{ route('products.create') }}" class="flex items-center gap-1 btn bg-primary border border-primary text-white text-center hover:bg-primary-hover hover:text-white">
                    <i class="ti ti-circle-plus"></i>Add Product
                </a>
            </div>
        </div>
        <!-- Page Header -->

        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400" role="alert">
                <span class="font-medium">Success!</span> {{ session('success') }}
            </div>
        @endif

        <div class="card border bg-white rounded">
            <div class="card-body p-0">
                <div class="table-responsive custom-table">
                    <table class="table table-nowrap datatable border w-full border">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">Product</th>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">SKU</th>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">Category</th>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">Price</th>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">Qty</th>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">Unit</th>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">Status</th>
                                <th class="text-left text-sm leading-normal px-5 py-2.5 bg-light text-gray-900 border-b font-semibold">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-borderColor">
                            @foreach($products as $product)
                            <tr class="even:bg-white dark:even-bg-white">
                                <td class="px-5 py-2.5 text-gray-500">
                                    <div class="flex items-center gap-2">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-10 h-10 rounded object-cover" alt="{{ $product->name }}">
                                        @else
                                            <div class="w-10 h-10 rounded bg-gray-200 flex items-center justify-center text-gray-500">
                                                <i class="ti ti-photo"></i>
                                            </div>
                                        @endif
                                        <span>{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-2.5 text-gray-500">{{ $product->sku }}</td>
                                <td class="px-5 py-2.5 text-gray-500">{{ $product->category->name }}</td>
                                <td class="px-5 py-2.5 text-gray-500">${{ number_format($product->price, 2) }}</td>
                                <td class="px-5 py-2.5 text-gray-500">{{ $product->quantity }}</td>
                                <td class="px-5 py-2.5 text-gray-500">{{ $product->unit }}</td>
                                <td class="px-5 py-2.5 text-gray-500">
                                    <span class="text-[11px] capitalize font-medium tracking-[0.5px] px-[0.45rem] py-[0.35rem] rounded-[5px] leading-none text-[11px] leading-[11px] px-2 py-[5px] {{ $product->status === 'active' ? 'bg-success' : 'bg-danger' }} text-white text-xs">
                                        {{ $product->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-2.5 text-gray-500">
                                    <div class="action-icon inline-flex gap-2 items-center">
                                        <a href="{{ route('products.edit', $product->id) }}" class="w-[30px] h-[30px] flex items-center justify-center border rounded-[5px] text-gray-700 hover:bg-light-900 hover:text-primary">
                                            <i class="ti ti-edit text-[16px]"></i>
                                        </a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="w-[30px] h-[30px] flex items-center justify-center border rounded-[5px] text-gray-700 hover:bg-light-900 hover:text-primary">
                                                <i class="ti ti-trash text-[16px]"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
