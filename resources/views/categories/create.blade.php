@extends('layouts.master')

@section('title', 'Add Category')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="mb-7 flex items-center justify-between flex-wrap gap-2">
            <div>
                <h4 class="mb-1 text-[18px] font-bold flex items-center">Add Category</h4>
                <h6 class="text-sm font-normal text-gray-500">Create new category</h6>
            </div>
            <div>
                <a href="{{ route('categories.index') }}" class="btn bg-secondary border border-secondary text-white text-center hover:bg-secondary-hover hover:text-white">Back to List</a>
            </div>
        </div>

        <div class="card border bg-white rounded">
            <div class="card-body p-5">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-3">
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-1">
                            <div class="mb-3">
                                <label class="form-label">Slug <span class="text-danger">*</span></label>
                                <input type="text" name="slug" class="form-control border rounded p-2 w-full" required>
                            </div>
                        </div>
                        <div class="md:col-span-2">
                             <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control border rounded p-2 w-full" rows="3"></textarea>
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
