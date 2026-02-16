@extends('layouts.app')

@section('content')

<!-- Add this CSS to your Blade file or a linked CSS file -->
<style>
    /* Style for product cards */
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background-color: #f9f9f9;
    }

    .card:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    }

    .card-img-top {
        height: 200px;
        object-fit: cover;
        border-top-left-radius: 0.5rem;
        border-top-right-radius: 0.5rem;
    }

    .card-body {
        padding: 10px;
        text-align: center;
    }

    .btn {
        font-size: 0.9rem;
        padding: 8px 16px;
    }

    /* Dark Green Buttons */
    .btn-dark-green {
        background-color: #006400; /* Dark Green */
        border-color: #006400;
        color: white;
    }

    .btn-dark-green:hover {
        background-color: #004d00; /* Darker Green on hover */
        border-color: #004d00;
        color: white;
    }

    /* Outline Dark Green Button */
    .btn-outline-dark-green {
        border-color: #006400;
        color: #006400;
    }

    .btn-outline-dark-green:hover {
        background-color: #006400;
        border-color: #006400;
        color: white;
    }
</style>

<!-- Top Banner Image -->
<div class="container-fluid p-0 mb-4 text-center position-relative" style="position: relative;">
    <img src="{{ asset('storage/images/products/car12.jpg') }}" class="w-100" style="height: 550px; object-fit: cover;" alt="Top Banner">
    <div style="position: absolute; top: 50%; right: 10%; transform: translateY(-50%); color:rgb(11, 71, 11); font-weight: bold; font-size: 2rem; font-family: 'Georgia, serif'; text-align: right;">
        Discover the Beauty<br>Of Nature's Drive
        <br>
        <a href="{{ url('/shop') }}" class="btn btn-dark-green mt-3" style="font-size: 1rem; padding: 10px 20px;">Shop Now</a>
    </div>
</div><br><br>

<div class="container">

    <!-- Secondary Banner Image -->
    <div class="mb-5 d-flex justify-content-center align-items-center gap-3">
        <img src="{{ asset('storage/images/products/alpha2.png') }}" class="w-50" style="height: 350px; object-fit: cover;" alt="Secondary Banner 1">
        <img src="{{ asset('storage/images/products/alpha4.png') }}" class="w-50" style="height: 350px; object-fit: cover;" alt="Secondary Banner 2">
    </div>

    <div class="mb-5 d-flex justify-content-between align-items-center">
        <!-- Left: Popular Products -->
        <div>
            <h4 class="fw-bold text-black">Popular Products</h4>
        </div>

        <!-- Right: Other Categories -->
        <div>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link text-black fw-normal" href="{{ url('/cars') }}">Cars</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black fw-normal" href="{{ url('/motorcycles') }}">Motorcycles</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-black fw-normal" href="{{ url('/motorcycle-accessories') }}">Accessories</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Section Title -->
    @if ($products->count())
    <div class="row">
        @foreach ($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 border-0 rounded-4">
                <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                
                <!-- Buttons for "View Details" and "Add to Collection" -->
                <div class="card-body">
                    <a href="{{ route('pages.products.details', $product->id) }}" class="btn btn-dark-green">View Details</a>
                    <a href="#" class="btn btn-outline-dark-green">Add to Collection</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-center text-muted">No products found.</p>
    @endif
</div>

@endsection
