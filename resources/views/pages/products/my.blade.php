<!-- resources/views/products/my.blade.php -->

@extends('layouts.app')

@section('content')
<h1>My ssssssssssProducts</h1>
<div class="products">
    @foreach ($products as $product)
    <div class="product">
        <h2>{{ $product->name }}</h2>
        <p>{{ $product->description }}</p>
        <p>Price: ${{ $product->price }}</p>
    </div>
    @endforeach
</div>
@endsection