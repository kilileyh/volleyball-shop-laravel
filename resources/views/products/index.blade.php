@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Volleyballs</h1>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="{{ asset($product->image) }}" class="card-img-top p-3"
                         style="height: 250px; object-fit: contain;" alt="{{ $product->item_name }}">

                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="/products/{{ $product->product_id }}">{{ $product->item_name }}</a>
                        </h5>
                        <p class="card-text text-muted">{{ $product->brand }} · {{ ucfirst($product->court_type) }}</p>
                        <p class="fw-bold mb-0">${{ $product->price }}</p>
                    </div>

                    <div class="card-footer bg-white border-0 pb-3">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="/products/{{ $product->product_id }}" class="btn btn-outline-secondary">View details</a>

                            @auth
                                <form method="POST" action="/cart/{{ $product->product_id }}" class="d-flex gap-2">
                                    @csrf
                                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width: 70px;">
                                    <button type="submit" class="btn btn-primary">Add to cart</button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection