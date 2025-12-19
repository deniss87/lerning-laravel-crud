@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <h1>Products</h1>

    <a href="{{ route('products.create') }}">+ Create product</a>

    <ul>
        @foreach($products as $product)
            <li>
                {{ $product->name }} — ${{ $product->price }}

                <a href="{{ route('products.edit', $product) }}">Edit</a>

                <form action="{{ route('products.destroy', $product) }}"
                      method="POST"
                      style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection
