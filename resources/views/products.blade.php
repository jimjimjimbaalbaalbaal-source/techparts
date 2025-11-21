@extends('layouts')

@section('title', 'Product List | TechPartsHub')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 text-center fw-bold">Product List</h2>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- Search and Buttons Section --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        {{-- 🔍 Search Form --}}
        <form method="GET" action="{{ route('product.list') }}" class="d-flex align-items-center" style="gap: 8px;">
            <input type="text" name="search" class="form-control" placeholder="Search products..."
                   value="{{ $search ?? '' }}" style="width: 250px;">
            <button type="submit" class="btn btn-secondary">Search</button>
        </form>

        {{-- Buttons: Download PDF & Add Product --}}
        <div class="d-flex gap-2">
            {{-- Download PDF Button --}}
            <a href="{{ route('products.pdf') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf"></i> Download PDF
            </a>

            {{-- Add Product Button --}}
            <a href="{{ route('product.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> + Add Product
            </a>
        </div>

    </div>

    {{-- Showing result text --}}
    @if (!empty($search))
        <p class="text-muted">Showing results for: <strong>{{ $search }}</strong></p>
    @endif

    {{-- Product Table --}}
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>#</th>
                    <th>Product ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Price (₱)</th>
                    <th>Picture</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product->product_id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->cat }}</td>
                        <td>{{ $product->qty }}</td>
                        <td>{{ number_format($product->price, 2) }}</td>
                        <td>
                            {{-- Image Display Logic --}}
                            @if ($product->picture_id)
                                <img src="{{ asset('storage/' . $product->picture_id) }}" 
                                     alt="{{ $product->name }}" 
                                     width="60" height="60" 
                                     class="rounded">
                            @else
                                <span class="text-muted">No image</span>
                            @endif
                        </td>
                        
                        {{-- Action Buttons --}}
                        <td>
                            {{-- Edit Button --}}
                            <a href="{{ route('product.edit', $product->product_id) }}" class="btn btn-sm btn-warning">Edit</a>

                            {{-- Delete Form --}}
                            <form action="{{ route('product.delete', $product->product_id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this product?');" 
                                  style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection