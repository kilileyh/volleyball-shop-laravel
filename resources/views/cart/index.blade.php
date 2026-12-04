@extends('layouts.app')
@section('content')
  <h1 class="mb-4">Your cart</h1>

  @if ($products->isEmpty())
    <p>Your cart is empty.</p>
  @else
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Subtotal</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($products as $product)
          <tr>
            <td>{{ $product->item_name }}</td>
            <td>${{ $product->price }}</td>
            <td>
              <form method="POST" action="/cart/{{ $product->product_id }}" class="d-flex gap-2">
                @csrf
                @method('PUT')
                <input type="number" name="quantity" value="{{ $product->pivot->quantity }}" min="1" class="form-control" style="width: 80px;">
                <button type="submit" class="btn btn-sm btn-outline-secondary">Update</button>
              </form>
            </td>
            <td>${{ number_format($product->price * $product->pivot->quantity, 2) }}</td>
            <td>
              <form method="POST" action="/cart/{{ $product->product_id }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">Remove</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <p class="fs-4"><strong>Total:</strong> ${{ number_format($total, 2) }}</p>

    <a href="/checkout" class="btn btn-primary">Proceed to checkout</a>
  @endif
@endsection