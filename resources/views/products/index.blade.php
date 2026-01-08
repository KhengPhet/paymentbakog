@extends('layouts.app')

@section("content")
<div class="container">
    <h1>Products List</h1>

    <div class="row">
        <!-- Loop through products -->
        @foreach ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card mb-3">

                    <!-- Product image -->
                    <img src="{{ $product->image }}" 
                         class="card-img-top" 
                         alt="{{ $product->name }}">

                    <div class="card-body">
                        <!-- Product name -->
                        <h5 class="card-title">{{ $product->name }}</h5>

                        <!-- Product description -->
                        <p class="card-text">{{ $product->description }}</p>

                        <!-- Product price -->
                        <p class="card-text">
                            Price: {{ number_format($product->price, 0) }}
                        </p>

                        <!-- View detail button -->
                        <a href="{{ route('product.show', $product->id) }}" 
                           class="btn btn-primary">
                           View Details
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
