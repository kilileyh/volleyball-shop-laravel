@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ $product->item_name }}</h1>

    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset($product->image) }}" class="img-fluid" alt="{{ $product->item_name }}">
        </div>

        <div class="col-md-6">
            <p>{{ $product->description }}</p>

            <p><strong>Brand:</strong> {{ $product->brand }}</p>
            <p><strong>Court Type:</strong> {{ ucfirst($product->court_type) }}</p>
            <p><strong>Color:</strong> {{ ucwords(str_replace('/', ', ', $product->color)) }}</p>

           <p class="fs-4"><strong>Price:</strong> ${{ $product->price }}</p>

            @auth
                <form method="POST" action="/cart/{{ $product->product_id }}" class="d-flex gap-2 mb-3">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 100px;">
                    <button type="submit" class="btn btn-primary">Add to cart</button>
                </form>
            @endauth

            @guest
                <a href="/login" class="btn btn-primary mb-3">Login to buy</a>
            @endguest

            <a href="/products" class="btn btn-secondary">Back to all products</a>
        </div>
    </div>
@endsection