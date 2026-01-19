@extends('layouts.master')

@section('title', 'Edit Product')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="mb-7 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h4 class="mb-1 text-[18px] font-bold flex items-center">Edit Product</h4>
                <h6 class="text-sm font-normal text-gray-500">Update product details</h6>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn bg-secondary border border-secondary text-white text-center hover:bg-secondary-hover hover:text-white">Back to List</a>
            </div>
        </div>

        <div class="card border bg-white rounded">
            <div class="card-body p-5">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-x-5 gap-y-3">
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{ $product->name }}" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Slug <span class="text-danger">*</span></label>
                                <input type="text" name="slug" value="{{ $product->slug }}" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">SKU <span class="text-danger">*</span></label>
                                <input type="text" name="sku" value="{{ $product->sku }}" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control border rounded p-2 w-full" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                         <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Price <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Unit</label>
                                <input type="text" name="unit" value="{{ $product->unit }}" class="form-control border rounded p-2 w-full" placeholder="e.g. pc, kg">
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control border rounded p-2 w-full">
                                    <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                             <div class="mb-3">
                                <label class="form-label">Product Image</label>
                                <input type="file" name="image" class="form-control border rounded p-2 w-full">
                                @if($product->image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="Current Image" class="w-16 h-16 rounded object-cover">
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="md:col-span-3">
                             <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control border rounded p-2 w-full" rows="3">{{ $product->description }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover hover:text-white">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
