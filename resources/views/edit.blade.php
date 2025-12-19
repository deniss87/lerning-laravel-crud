@extends('layouts.app')

@section('content')
    <h1>Edit product</h1>

    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')

        <input name="name" value="{{ old('name', $product->name) }}">
        <br>

        <textarea name="description">{{ old('description', $product->description) }}</textarea>
        <br>

        <input name="price" type="number" step="0.01"
               value="{{ old('price', $product->price) }}">
        <br>

        <button type="submit">Update</button>
    </form>
@endsection
