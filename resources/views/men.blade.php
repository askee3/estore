@extends('layouts.app')

@section('title', 'Men\'s Products')

@section('content')
<div class="container-fluid">
    <!-- Banner -->
    <div class="banner mb-4 position-relative text-left text-dark">
        <img src="{{ asset('storage/images/products/men3.jpg') }}" alt="Men's Clothing" class="w-100" style="height: 700px; object-fit: cover;">
        <div class="position-absolute" style="top: 50%; left: 10%; transform: translateY(-50%);">
            <h1 style="font-size: 2.5rem; font-weight: bold;">
                Discover the Latest Trends<br> in Men's Fashion and Style
            </h1>
            <a href="#" class="btn btn-lg mt-3 text-white fw-bold px-4 py-2 rounded-pill" style="background-color: #a1886f;">Shop Now</a>
        </div>
    </div>
</div>
<div class="text-center my-5">
        <h2 style="font-size: 2rem; font-weight: bold; color: #a1886f;">Why Shop With Us?</h2>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="feature">
                    <i class="fas fa-tshirt" style="font-size: 2rem; color: darkslategray;"></i>
                    <h4 style="margin-top: 10px; color: darkslategray;">Premium Quality</h4>
                    <p style="color: gray;">Our products are made from the finest materials to ensure durability and comfort.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature">
                    <i class="fas fa-tags" style="font-size: 2rem; color: darkslategray;"></i>
                    <h4 style="margin-top: 10px; color: darkslategray;">Affordable Prices</h4>
                    <p style="color: gray;">We offer competitive pricing without compromising on quality.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature">
                    <i class="fas fa-shipping-fast" style="font-size: 2rem; color: darkslategray;"></i>
                    <h4 style="margin-top: 10px; color: darkslategray;">Fast Shipping</h4>
                    <p style="color: gray;">Get your orders delivered quickly and efficiently to your doorstep.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Cards -->
<div class="container py-5">
    <div class="row">
        @foreach ($menProducts as $product)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden product-card">
                <!-- Product Image -->
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="card-img-top" style="height: 300px; object-fit: cover;">
                @else
                <img src="{{ asset('images/default-product.jpg') }}" alt="{{ $product->name }}" class="card-img-top" style="height: 300px; object-fit: cover;">
                @endif

                <!-- Buttons under image -->
                <div class="card-body text-center d-flex flex-column gap-2">
                    <a href="{{ route('pages.products.details', $product->id) }}" class="btn text-white fw-semibold rounded-pill" style="background-color: #a1886f;">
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

    <!-- Pagination: Show only page numbers -->
    <div class="d-flex justify-content-center mt-4">
        <nav>
            <ul class="pagination">
                <!-- Pagination links -->
                @foreach ($menProducts->links()->elements as $element)
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $menProducts->currentPage())
                                <li class="page-item active" aria-current="page">
                                    <span class="page-link">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </ul>
        </nav>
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
        background-color: #a1886f;
        border-color: #a1886f;
        color: white;
    }

    /* Pagination Style */
    .pagination li {
        display: inline-block;
        margin: 0 5px;
    }

    .pagination li a,
    .pagination li span {
        text-decoration: none;
        color: #007bff;
        font-weight: bold;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        transition: background-color 0.3s ease;
    }

    .pagination li a:hover {
        background-color: #007bff;
        color: #fff;
    }

    .pagination .active span {
        background-color:rgb(9, 18, 144);
        color: #fff;
        border: 1px solidrgb(6, 23, 208);
    }

    .pagination {
        margin-top: 20px;
    }
</style>
@endsection
