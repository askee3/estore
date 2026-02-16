@extends('layouts.app')

@section('title', 'Kids Products')

@section('content')
<div class="container-fluid">
    <!-- Banner -->
    <div class="banner mb-4 position-relative text-left text-dark">
        <img src="{{ asset('storage/images/products/kid.jpg') }}" alt="Kids Clothing" class="w-100" style="height: 700px; object-fit: cover;">
        <div class="position-absolute" style="top: 50%; left: 10%; transform: translateY(-50%);">
            <h1 style="font-size: 2.5rem; font-weight: bold; color:rgb(6, 66, 246);">
                Bright. Comfy. Cute.<br>Explore Kids Collection
            </h1>
            <a href="#" class="btn btn-lg mt-3 text-white fw-bold px-4 py-2 rounded-pill" style="background-color: #f77f00;">Shop Now</a>
        </div>
    </div>
</div>

<!-- Fun Features Section -->
<div class="text-center my-5">
    <h2 style="font-size: 2rem; font-weight: bold; color: #f77f00;">Why Parents Love Us</h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-smile-beam" style="font-size: 2rem; color: #fcbf49;"></i>
                <h4 class="mt-2" style="color: #fcbf49;">Kid-Approved Comfort</h4>
                <p style="color: gray;">Soft, breathable materials that keep kids comfy all day.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-palette" style="font-size: 2rem; color: #fcbf49;"></i>
                <h4 class="mt-2" style="color: #fcbf49;">Playful Colors & Prints</h4>
                <p style="color: gray;">Designed with fun patterns your kids will actually want to wear.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-shipping-fast" style="font-size: 2rem; color: #fcbf49;"></i>
                <h4 class="mt-2" style="color: #fcbf49;">Quick Delivery</h4>
                <p style="color: gray;">Because we know little ones don’t like to wait!</p>
            </div>
        </div>
    </div>
</div>

<!-- Product Cards -->
<div class="container py-5">
    <div class="row">
        @foreach ($kidsProducts as $product)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden product-card h-100">
                <!-- Product Image -->
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="card-img-top" style="height: 300px; object-fit: cover;">
                @else
                <img src="{{ asset('images/default-product.jpg') }}" alt="{{ $product->name }}" class="card-img-top" style="height: 300px; object-fit: cover;">
                @endif

                <!-- Buttons under image -->
                <div class="card-body text-center d-flex flex-column gap-2">
                    <a href="{{ route('pages.products.details', $product->id) }}" class="btn text-white fw-semibold rounded-pill" style="background-color: #f77f00;">
                        <i class="bi bi-eye me-1"></i> View Details
                    </a>
                    <a href="#" class="btn btn-outline-dark fw-semibold rounded-pill">
                        <i class="bi bi-plus-circle me-1"></i> Add to Collection
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $kidsProducts->links() }}
    </div>
</div>

<style>
    .product-card img {
        transition: transform 0.3s ease;
    }

    .product-card:hover img {
        transform: scale(1.03);
    }

    .btn-outline-dark:hover {
        background-color: #f77f00;
        border-color: #f77f00;
        color: white;
    }

    .feature i {
        margin-bottom: 0.5rem;
    }

    .feature h4 {
        font-weight: 600;
    }
</style>
@endsection
