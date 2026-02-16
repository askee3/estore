@extends('layouts.app')

@section('title', 'Women\'s Products')

@section('content')
<div class="container-fluid">
    <!-- Banner -->
    <div class="banner mb-4 position-relative text-left text-dark">
        <img src="{{ asset('storage/images/products/women1.jpg') }}" alt="Women's Clothing" class="w-100" style="height: 700px; object-fit: cover;">
        <div class="position-absolute" style="top: 50%; left: 10%; transform: translateY(-50%);">
            <h1 style="font-size: 2.5rem; font-weight: bold; color:rgb(244, 211, 215);">
                Elegance Meets Comfort<br>Explore Women’s Styles
            </h1>
            <a href="#" class="btn btn-lg mt-3 text-white fw-bold px-4 py-2 rounded-pill" style="background-color: #ffb6c1;">Shop Now</a>
        </div>
    </div>
</div>

<!-- Feature Section -->
<div class="text-center my-5">
    <h2 style="font-size: 2rem; font-weight: bold; color: #ffb6c1;">What Makes Our Collection Special?</h2>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-leaf" style="font-size: 2rem; color: #d46a8e;"></i>
                <h4 class="mt-2" style="color: #d46a8e;">Sustainable Fabrics</h4>
                <p style="color: gray;">Our clothes are made with eco-friendly materials to promote conscious fashion.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-star" style="font-size: 2rem; color: #d46a8e;"></i>
                <h4 class="mt-2" style="color: #d46a8e;">Timeless Designs</h4>
                <p style="color: gray;">Each piece is thoughtfully designed to blend elegance and trend.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature">
                <i class="fas fa-heart" style="font-size: 2rem; color: #d46a8e;"></i>
                <h4 class="mt-2" style="color: #d46a8e;">Loved by Customers</h4>
                <p style="color: gray;">Join thousands of happy customers who adore our fashion-forward picks.</p>
            </div>
        </div>
    </div>
</div>

<!-- Product Cards -->
<div class="container py-5">
    <div class="row">
        @foreach ($womenProducts as $product)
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
                    <a href="{{ route('pages.products.details', $product->id) }}" class="btn text-white fw-semibold rounded-pill" style="background-color: #ffb6c1;">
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
        {{ $womenProducts->links() }}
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
        background-color: #ffb6c1;
        border-color: #ffb6c1;
        color: white;
    }
</style>
@endsection
