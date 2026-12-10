@extends('backend.layout')

@section('backend_content')
<section class="p3 my-3 container">
   @if (session('success'))
       <div class="alert alert-success">{{ session('success') }}</div>
   @endif

   <div class="row">
       <div class="col-6">
           <div class="card">
               <h5 class="card-header">Create Category</h5>
               <div class="card-body">
                   <form action="{{ route('category.store') }}" method="POST">
                       @csrf
                       <div class="mb-3">
                           <label for="category_name" class="form-label">Category Name</label>
                           <input type="text" name="category_name" class="form-control" id="category_name" value="{{ old('category_name') }}" placeholder="Enter category name">
                           @error('category_name')
                               <div class="text-danger mt-1">{{ $message }}</div>
                           @enderror
                       </div>
                       <button type="submit" class="btn btn-primary">Create Category</button>
                   </form>
               </div>
           </div>
       </div>
         <div class="col-6">
              <div class="card">
                <h5 class="card-header">Create Subcategory</h5>
                <div class="card-body">
                    <form action="{{ route('category.subcategories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Select Category</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->category_name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="sub_category_name" class="form-label">Subcategory Name</label>
                            <input type="text" name="sub_category_name" class="form-control" id="sub_category_name" value="{{ old('sub_category_name') }}" placeholder="Enter subcategory name">
                            @error('sub_category_name')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Create Subcategory</button>
                    </form>
                </div>
              </div>
   </div>
   </section>

@endsection
