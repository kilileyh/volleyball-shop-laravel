@extends('layouts.app')
@section('content')
  <h1 class="mb-4">Admin: Products</h1>
  <a href="/admin/products/create" class="btn btn-primary mb-3">Add new product</a>
  <table class="table">
      <thead>
          <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Brand</th>
              <th>Court Type</th>
              <th>Price</th>
              <th>Actions</th>
          </tr>
      </thead>
      <tbody>
          @foreach ($products as $product)
          <tr>
              <td>{{ $product->product_id }}</td>
              <td>{{ $product->item_name }}</td>
              <td>{{ $product->brand }}</td>
              <td>{{ ucfirst($product->court_type) }}</td>
              <td>${{ $product->price }}</td>
              <td>
                   <a href="/admin/products/{{ $product->product_id }}/edit" class="btn btn-sm btn-secondary">Edit</a>
                   <form method="POST" action="/admin/products/{{ $product->product_id }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
              </td>
          </tr>
          @endforeach
      </tbody>
  </table>

@endsection 