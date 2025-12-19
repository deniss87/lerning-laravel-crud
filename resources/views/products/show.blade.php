@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div style="display:flex; gap:40px; margin-top:40px;">
        <img
            src="{{ $product->image ?? 'https://picsum.photos/600/400' }}"
            style="width:50%; border-radius:12px;"
        >

        <div>
            <h1>{{ $product->name }}</h1>

            <p style="margin-top:16px;">
                {{ $product->description }}
            </p>

            <p class="product-price" style="font-size:24px;">
                ${{ number_format($product->price, 2) }}
            </p>

            <a href="{{ route('home') }}">← Back to catalog</a>
        </div>
    </div>
@endsection
