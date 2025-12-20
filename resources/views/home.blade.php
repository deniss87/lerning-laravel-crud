@extends('layouts.app')

@section('title', 'Laravel CRUD app')

@section('content')
    <h1>Product catalog</h1>

    <div class="products-grid">
        @foreach($products as $product)
            <a href="{{ route('products.show', $product) }}" class="product-card">
                <img
                    src="{{ $product->image ?? 'https://picsum.photos/400/300?random=' . $product->id }}"
                    class="product-image"
                    alt="{{ $product->name }}"
                >

                <div class="product-body">
                    <div class="product-title">
                        {{ $product->name }}
                    </div>

                    <div class="product-price">
                        ${{ number_format($product->price, 2) }}
                    </div>
                </div>
            </a>
        @endforeach
    </div>
    <div style="margin-top: 40px;">
      {{ $products->links('pagination.simple') }}
    </div>
@endsection
