@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Product</h1>

    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
            @error('name')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description">{{ $product->description }}</textarea>
            @error('description')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" class="form-control" name="price" step="0.01" value="{{ $product->price }}" required>
            @error('price')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" class="form-control" name="quantity" value="{{ $product->quantity }}" required>
            @error('quantity')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Category Dropdown (if applicable) -->
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" required>
    <option value="men">Men</option>
    <option value="women">Women</option>
    <option value="kids">Kids</option>
    <option value="electronics">Electronics</option>
    <option value="cars_moto">Cars & Moto</option>
</select>

            @error('category')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Current Image Display -->
        @if($product->image)
            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" width="150"><br>
                <small>Current image. You can upload a new one if needed.</small>
            </div>
        @endif

        <!-- Image Upload -->
        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" class="form-control" name="image" accept="image/*">
            @error('image')
            <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
