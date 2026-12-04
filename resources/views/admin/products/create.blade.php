@extends('layouts.app')
@section('content')
  <h1 class="mb-4">Add new product</h1>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="/admin/products">
    @csrf

    <div class="mb-3">
      <label class="form-label">SKU</label>
      <input type="text" name="sku" value="{{ old('sku') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="item_name" value="{{ old('item_name') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Brand</label>
      <input type="text" name="brand" value="{{ old('brand') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Color</label>
      <input type="text" name="color" value="{{ old('color') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Image Path</label>
      <input type="text" name="image" value="{{ old('image') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Price</label>
      <input type="number" name="price" step="0.01" value="{{ old('price') }}" class="form-control">
    </div>
    <div class="mb-3">
      <label class="form-label">Court Type</label>
      <select name="court_type" class="form-select">
        <option value="indoor" @selected(old('court_type') == 'indoor')>Indoor</option>
        <option value="outdoor" @selected(old('court_type') == 'outdoor')>Outdoor</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="/admin/products" class="btn btn-secondary">Cancel</a>
  </form>
@endsection