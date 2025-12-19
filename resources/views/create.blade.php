@extends('layouts.app')

@section('content')
    <h1>Create product</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <input name="name" placeholder="Name" value="{{ old('name') }}">
        <br>

        <textarea name="description" placeholder="Description">{{ old('description') }}</textarea>
        <br>

        <input name="price" type="number" step="0.01" value="{{ old('price') }}">
        <br>

        <button type="submit">Save</button>
    </form>
@endsection 