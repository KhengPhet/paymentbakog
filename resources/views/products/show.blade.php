@extends('layouts.app')

@section('content')
<div class="container">

    <!-- Product name -->
    <h1>{{ $product->name }}</h1>

    <!-- Product image -->
    <img src="{{ $product->image }}" 
         class="img-fluid mb-3" 
         alt="{{ $product->name }}" 
         width="200">

    <!-- Product description -->
    <p>{{ $product->description }}</p>

    <!-- Product price -->
    <p>Price: {{ number_format($product->price, 0) }}</p>

    <!-- Checkout form -->
    <form action="{{ route('checkout', $product->id) }}" method="POST">
        @csrf
        <button class="btn btn-success">
            Generate KHQR to Pay
        </button>
    </form>
</div>
@endsection
