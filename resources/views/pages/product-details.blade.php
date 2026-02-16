@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="img-fluid">
        </div>
        <div class="col-md-6">
            <h1>{{ $product['name'] }}</h1>
            <p class="text-muted">${{ $product['price'] }}</p>
            <p>{{ $product['description'] }}</p>
            <button class="custom-button add-to-cart" data-id="{{ $product['id'] }}" data-name="{{ $product['name'] }}" data-price="{{ $product['price'] }}">🛒 Add to Cart</button>
        </div>
    </div>
</div>
@endsection