@extends('layouts.app')
@section('content')
  <h1 class="mb-4">Your orders</h1>

  @if ($orders->isEmpty())
    <p>You haven't placed any orders yet.</p>
  @else
    @foreach ($orders as $order)
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <strong>Order #{{ $order->order_id }}</strong>
          <span>{{ date('M j, Y', strtotime($order->order_date)) }}</span>
          <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="card-body">
          <p class="mb-1"><strong>Shipping to:</strong> {{ $order->street }}, {{ $order->city }}, {{ $order->state }} {{ $order->zip }}</p>
          <p><strong>Payment:</strong> {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}</p>

          <table class="table">
            <thead>
              <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($order->products as $product)
                <tr>
                  <td>{{ $product->item_name }}</td>
                  <td>${{ $product->pivot->unit_price }}</td>
                  <td>{{ $product->pivot->quantity }}</td>
                  <td>${{ number_format($product->pivot->quantity * $product->pivot->unit_price, 2) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>

          <p class="mb-1">
            Shipping:
            @if ($order->shipping_cost == 0)
              Free
            @else
              ${{ $order->shipping_cost }}
            @endif
          </p>
          <p class="fs-5 fw-bold">Total: ${{ number_format($order->total(), 2) }}</p>
        </div>
      </div>
    @endforeach
  @endif
@endsection