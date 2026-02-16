@extends('layouts.app')

@section('title', 'Admin Details')

@section('content')
<div class="container">
    <h1 class="mb-4">Admin Details</h1>

    <div class="card p-4">
        <h3>{{ $admin->name }}</h3>
        <p><strong>Email:</strong> {{ $admin->email }}</p>
        <p><strong>Registered At:</strong> {{ $admin->created_at->format('d M Y') }}</p>

        <a href="{{ route('admins.index') }}" class="btn btn-secondary">Back to List</a>

        {{-- Admin-specific actions --}}
        @if(auth()->check() && auth()->user()->is_admin)
            {{-- Make sure to pass the correct product variable here --}}
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">Edit Product</a>
        @endif
    </div>
</div>
@endsection
