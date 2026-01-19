@extends('layouts.master')

@section('title', 'Add Product')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="mb-7 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h4 class="mb-1 text-[18px] font-bold flex items-center">Add Product</h4>
                <h6 class="text-sm font-normal text-gray-500">Create new product</h6>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn bg-secondary border border-secondary text-white text-center hover:bg-secondary-hover hover:text-white">Back to List</a>
            </div>
        </div>

        <div class="card border bg-white rounded">
            <div class="card-body p-5">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-x-5 gap-y-3">
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Product Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Slug <span class="text-danger">*</span></label>
                                <input type="text" name="slug" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">SKU <span class="text-danger">*</span></label>
                                <input type="text" name="sku" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-control border rounded p-2 w-full" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                         <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Price <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="price" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Unit</label>
                                <input type="text" name="unit" class="form-control border rounded p-2 w-full" placeholder="e.g. pc, kg">
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control border rounded p-2 w-full">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                             <div class="mb-3">
                                <label class="form-label">Product Image</label>
                                <input type="file" name="image" class="form-control border rounded p-2 w-full">
                            </div>
                        </div>
                        <div class="md:col-span-3">
                             <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control border rounded p-2 w-full" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn bg-primary border border-primary text-white text-center hover:bg-primary-hover hover:text-white">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
