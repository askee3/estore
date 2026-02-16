@extends('layouts.app')

@section('title', 'Electronics Products')

@section('content')
<div class="container-fluid">
    <!-- Banner -->
    <div class="banner mb-4 position-relative text-white">
        <img src="{{ asset('storage/images/products/electronics2.jpg') }}" alt="Electronics" class="w-100" style="height: 700px; object-fit: cover;">
        <div class="position-absolute" style="top: 50%; left: 10%; transform: translateY(-50%);">
            <h1 style="font-size: 3rem; font-weight: bold; color: #00b4d8;">
                Discover the Latest<br>Electronics & Gadgets
            </h1>
            <a href="#" class="btn btn-lg mt-3 text-white fw-bold px-4 py-2 rounded-pill" style="background-color: #023e8a;">Shop Now</a>
        </div>
    </div>
</div>

<!-- Why Shop Tech With Us -->
<div class="text-center my-5">
    <h2 style="font-size: 2rem; font-weight: bold; color: #023e8a;">Your Tech Destination</h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-microchip" style="font-size: 2rem; color: #00b4d8;"></i>
                <h4 class="mt-2 text-dark">Latest Tech</h4>
                <p class="text-muted">Stay ahead with top-tier gadgets & innovations.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-shield-alt" style="font-size: 2rem; color: #00b4d8;"></i>
                <h4 class="mt-2 text-dark">Secure & Reliable</h4>
                <p class="text-muted">Quality checked and backed by warranty.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-rocket" style="font-size: 2rem; color: #00b4d8;"></i>
                <h4 class="mt-2 text-dark">Fast Delivery</h4>
                <p class="text-muted">Speedy service so you get your gear fast.</p>
            </div>
        </div>
    </div>
</div>

<!-- Product Cards -->
<div class="container py-5">
    <div class="row">
        @foreach ($electronicsProducts as $product)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden product-card h-100 bg-light">
                <!-- Product Image (fixed: show full image without zoom/crop) -->
                <div class="img-wrap" style="background-color:#f8f9fa; display:flex; align-items:center; justify-content:center; height:300px; overflow:hidden;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="card-img-top product-thumb">
                    @else
                        <img src="{{ asset('images/default-product.jpg') }}" alt="{{ $product->name }}" class="card-img-top product-thumb">
                    @endif
                </div>

                <!-- Buttons under image -->
                <div class="card-body text-center d-flex flex-column gap-2">
                    <a href="{{ route('pages.products.details', $product->id) }}" class="btn text-white fw-semibold rounded-pill" style="background-color: #0077b6;">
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
        {{ $electronicsProducts->links() }}
    </div>
</div>

<style>
    .product-card {
        transition: transform .22s ease, box-shadow .22s ease;
        border-radius: 12px;
    }

    /* ensure full image is visible (no zoom/crop) and centered */
    .product-thumb {
        max-width:100%;
        max-height:100%;
        width:auto;
        height:auto;
        object-fit: contain; /* show full image without cropping */
        object-position: center;
        display:block;
        transition: transform .28s ease;
    }

    /* subtle hover lift, but do not scale image (avoid zoom) */
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(15,23,42,0.12);
    }

    .product-card:hover .product-thumb {
        transform: none;
    }

    .btn-outline-dark:hover {
        background-color: #0077b6;
        border-color: #0077b6;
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
