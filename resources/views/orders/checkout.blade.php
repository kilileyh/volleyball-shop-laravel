@extends('layouts.app')
@section('content')
  <h1 class="mb-4">Checkout</h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="/checkout">
    @csrf

    <div class="mb-3">
      <label class="form-label">Street</label>
      <input type="text" name="street" value="{{ old('street') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">City</label>
      <input type="text" name="city" value="{{ old('city') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">State</label>
      <input type="text" name="state" value="{{ old('state') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">ZIP code</label>
      <input type="text" name="zip" value="{{ old('zip') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Payment method</label>
      <select name="payment_method" class="form-select">
        <option value="credit_card" @selected(old('payment_method') == 'credit_card')>Credit card</option>
        <option value="paypal" @selected(old('payment_method') == 'paypal')>PayPal</option>
        <option value="bank_transfer" @selected(old('payment_method') == 'bank_transfer')>Bank transfer</option>
      </select>
    </div>

    <p class="mb-4">Shipping: $5.99 (free on orders of $100 or more)</p>

    <button type="submit" class="btn btn-primary">Place order</button>
  </form>
@endsection