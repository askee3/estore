@extends('layouts.app')

@section('content')
<style>/* Global Styles */
/* Global Styles */
body {
    font-family: 'Roboto', sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

/* Container */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px;
}

/* Title */
h2 {
    font-size: 2.5rem;
    font-weight: 700;
    color: #343a40;
    margin-bottom: 30px;
}

/* Card Styles */
.card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
}

/* Card Image */
.card-img-top {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease-in-out;
}

.card-img-top:hover {
    transform: scale(1.05);
}

/* Card Body */
.card-body {
    padding: 20px;
}

.card-body.text-center {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100px; /* Adjust height as per need */
}

/* View Details Button */
.btn-primary {
    background-color: #007bff;
    border: none;
    color: #fff;
    padding: 10px 20px;
    font-size: 1rem;
    font-weight: 600;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
}

/* Card Columns for Responsive Layout */
.row {
    display: flex;
    flex-wrap: wrap;
    gap: 30px;
}

.col-md-4 {
    flex: 1 1 calc(33.333% - 30px);
    max-width: calc(33.333% - 30px);
    margin-bottom: 30px;
}

@media (max-width: 991px) {
    .col-md-4 {
        flex: 1 1 calc(50% - 30px);
        max-width: calc(50% - 30px);
    }
}

@media (max-width: 767px) {
    .col-md-4 {
        flex: 1 1 100%;
        max-width: 100%;
    }
}

/* Empty Search Result */
p {
    font-size: 1.2rem;
    color: #6c757d;
    text-align: center;
    margin-top: 50px;
}

</style>

<div class="container">
    <h2 class="text-center mb-4">Search Results</h2>
    
    @if ($products->count())
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <!-- Handle missing image -->
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('path/to/default-image.jpg') }}" class="card-img-top" alt="{{ $product->name }}">
                        <div class="card-body text-center">
                            <!-- View Details Button -->
                            <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No products found.</p>
    @endif
    
</div>
@endsection

