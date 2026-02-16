@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<div class="container">

    <style>
    /* Scoped styles for product create page */
    .product-card { background:#fff; border-radius:.6rem; box-shadow:0 8px 30px rgba(2,6,23,.06); padding:1.25rem; }
    .form-section { padding: .5rem; }
    .image-preview { width:100%; height:220px; background:#f8fafc; border:1px dashed #e6eef7; border-radius:.5rem; display:flex; align-items:center; justify-content:center; color:#94a3b8; overflow:hidden; }
    .image-preview img { max-width:100%; max-height:100%; object-fit:contain; }
    .input-icon { width:42px; display:flex; align-items:center; justify-content:center; background:#f1f5f9; border:1px solid #e6eef7; border-right:0; }
    .input-group .form-control { border-left:0; }
    .help-text { font-size:.9rem; color:#6b7280; }
    .btn-primary { background: linear-gradient(90deg,#2563eb,#4f46e5); border: none; }
    .required { color:#dc2626; }
    </style>

    <div class="product-card">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="mb-0">Add New Product</h2>
                <div class="help-text">Quickly add a new product to your catalog</div>
            </div>
            <div>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Back to products</a>
            </div>
        </div>

        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-7 form-section">

                    <div class="form-group mb-3">
                        <label>Product Name <span class="required">*</span></label>
                        <div class="input-group">
                            <div class="input-icon"><i class="fas fa-tag"></i></div>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                        @error('description') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6 mb-3">
                            <label>Price <span class="required">*</span></label>
                            <div class="input-group">
                                <div class="input-icon"><i class="fas fa-dollar-sign"></i></div>
                                <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price') }}" required>
                            </div>
                            @error('price') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group col-md-6 mb-3">
                            <label>Quantity <span class="required">*</span></label>
                            <div class="input-group">
                                <div class="input-icon"><i class="fas fa-sort-numeric-up"></i></div>
                                <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 1) }}" required>
                            </div>
                            @error('quantity') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label>Category</label>
                        <select name="category" class="form-control">
                            <option value="men" {{ old('category')=='men' ? 'selected' : '' }}>Men</option>
                            <option value="women" {{ old('category')=='women' ? 'selected' : '' }}>Women</option>
                            <option value="kids" {{ old('category')=='kids' ? 'selected' : '' }}>Kids</option>
                            <option value="electronics" {{ old('category')=='electronics' ? 'selected' : '' }}>Electronics</option>
                            <option value="cars_moto" {{ old('category')=='cars_moto' ? 'selected' : '' }}>Cars & Moto</option>
                        </select>
                        @error('category') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Add Product</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>

                </div>

                <div class="col-md-5 form-section">
                    <label>Product Image</label>
                    <div class="image-preview mb-2" id="imagePreview">
                        <span>No image selected</span>
                    </div>
                    <div class="form-group">
                        <input type="file" name="image" id="imageInput" class="form-control-file" accept="image/*">
                        @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
                        <div class="help-text mt-2">Recommended: 800x800px, JPG or PNG. Max 2MB.</div>
                    </div>

                    {{-- optional future fields --}}
                    <div class="mt-4">
                        <label class="mb-1">Additional</label>
                        <div class="help-text">You can add tags, SKU, or other metadata later.</div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
    (function(){
        var input = document.getElementById('imageInput');
        var preview = document.getElementById('imagePreview');
        if(!input || !preview) return;
        input.addEventListener('change', function(e){
            var file = this.files && this.files[0];
            if(!file) { preview.innerHTML = '<span>No image selected</span>'; return; }
            if(!file.type.startsWith('image/')) { preview.innerHTML = '<span>Invalid file type</span>'; return; }
            var reader = new FileReader();
            reader.onload = function(ev){
                preview.innerHTML = '<img src="'+ev.target.result+'" alt="Preview">';
            };
            reader.readAsDataURL(file);
        });
    })();
    </script>

</div>
@endsection
