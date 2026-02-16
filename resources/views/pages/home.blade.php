@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<!-- Bootstrap + Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .carousel-item img {
        width: 100%;
        height: 650px;
        object-fit: cover;
    }

    #homeCarousel {
        margin-top: -50px;
    }

    .carousel-caption {
        text-align: right;
    }

    .carousel-caption.left {
        text-align: left;
    }

    .carousel-caption h5 {
        font-size: 2.5rem;
        font-weight: bold;
    }

    .carousel-caption p {
        font-size: 1.5rem;
    }

    .carousel-caption.color-1 h5,
    .carousel-caption.color-1 p {
        color: #ff5733;
    }

    .carousel-caption.color-2 h5,
    .carousel-caption.color-2 p {
        color: #800000;
    }

    .carousel-caption.color-3 h5,
    .carousel-caption.color-3 p {
        color: #28a745;
    }

    .carousel-caption.color-4 h5,
    .carousel-caption.color-4 p {
        color: #ffc107;
    }

    .product-card {
        border-radius: 1.5rem;
        overflow: hidden;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .product-card:hover {
        transform: scale(1.03);
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
    }

    .product-image {
        height: 250px;
        object-fit: cover;
        border-top-left-radius: 1.5rem;
        border-top-right-radius: 1.5rem;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .btn-gradient {
        background: linear-gradient(135deg, #ffc107, #ff8c00);
        color: #000;
        border: none;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(255, 140, 0, 0.4);
        transition: all 0.3s ease-in-out;
    }

    .btn-gradient:hover {
        background: linear-gradient(135deg, #ffb300, #e07b00);
        color: #fff;
        box-shadow: 0 6px 20px rgba(255, 140, 0, 0.5);
    }

    .btn-outline-gold {
        border: 2px solid #ffc107;
        color: #ffc107;
        font-weight: 600;
        background: transparent;
        transition: all 0.3s ease-in-out;
    }

    .btn-outline-gold:hover {
        background-color: #ffc107;
        color: #000;
    }
</style>

<!-- Carousel -->
<div id="homeCarousel" class="carousel slide mb-5" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset('storage/images/products/ground3.jpg') }}" class="d-block w-100" alt="Image 1">
            <div class="carousel-caption color-1">
                <h5>Welcome to Our Store</h5>
                <p>Discover the best products here!</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="{{ asset('storage/images/products/ground5.jpg') }}" class="d-block w-100" alt="Image 2">
            <div class="carousel-caption left color-2">
                <h5>High-Quality Products</h5>
                <p>Only the best for you.</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="{{ asset('storage/images/products/home3.jpg') }}" class="d-block w-100" alt="Image 3">
            <div class="carousel-caption color-3">
                <h5>Exclusive Deals</h5>
                <p>Don't miss out on our offers!</p>
            </div>
        </div>
        <div class="carousel-item">
            <img src="{{ asset('storage/images/products/ground6.jpg') }}" class="d-block w-100" alt="Image 4">
            <div class="carousel-caption color-4">
                <h5>Shop Now</h5>
                <p>Experience the best shopping experience.</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<!-- Promo Section -->
<div class="text-center py-5 bg-warning">
    <h2 class="fw-bold">Limited Time Offer!</h2>
    <p>Get up to 50% off on selected items. Don't miss out!</p>
    <a href="#" class="btn btn-dark btn-lg rounded-pill">Shop Offers</a>
</div>

<!-- Product Grid Section -->
<div class="container py-5">
    <div class="row">
        @foreach ($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card product-card border-0">
                <img src="{{ asset('storage/' . $product->image) }}" class="product-image w-100" alt="{{ $product->name }}">
                <div class="card-body text-center">
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('pages.products.details', $product->id) }}"
                           class="btn btn-gradient rounded-pill px-4">
                            <i class="bi bi-eye-fill me-1"></i> View Details
                        </a>

                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination (if needed) -->
    <div class="d-flex justify-content-center mt-4">
        @if ($products->hasPages())
        <nav>
            <ul class="pagination justify-content-center">
                @foreach ($products->links()->elements as $element)
                @if (is_string($element))
                <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                @foreach ($element as $page => $url)
                @if ($page == $products->currentPage())
                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
                @endforeach
                @endif
                @endforeach
            </ul>
        </nav>
        @endif
    </div>
</div>

    </div>
</div>
@endsection
