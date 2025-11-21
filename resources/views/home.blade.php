@extends('layouts')

@section('title', 'Home | TechPartsHub')

@section('content')

<section class="bg-light py-5 text-center">
    <div class="container">
        <h1 class="display-4 fw-bold">Welcome to TechPartsHub</h1>
        <p class="lead">Your trusted source for high-quality computer components and accessories.</p>
        
        {{-- Search Form --}}
        <form action="{{ route('product.view') }}" method="GET" class="d-flex justify-content-center mt-4" style="max-width: 500px; margin: auto;">
            <input 
                class="form-control me-2" 
                type="search" 
                name="search" 
                placeholder="Search products..." 
                value="{{ $search ?? '' }}">
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <h2 class="mb-4 text-center">
            @if(!empty($search))
                Search Results for: "{{ $search }}"
            @else
                Available Products
            @endif
        </h2>

        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        {{-- Product Image --}}
                        {{-- This checks if the image exists and displays it --}}
                        <div class="d-flex justify-content-center align-items-center bg-light" style="height: 200px; overflow: hidden;">
                            @if ($product->picture_id)
                                <img 
                                    src="{{ asset('storage/'. $product->picture_id) }}" 
                                    alt="{{ $product->name}}" 
                                    class="img-fluid"
                                    style="max-height: 100%; max-width: 100%; object-fit: contain;"
                                >
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </div>
                        
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">Category: {{ $product->cat}}</p>
                            <p class="fw-bold fs-5">₱{{ number_format($product->price, 2) }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">No products found.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection