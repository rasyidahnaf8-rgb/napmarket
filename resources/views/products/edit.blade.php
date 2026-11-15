@extends('templates.layoutApp')

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Edit Product</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div class="card card-primary card-outline">
          <div class="card-header">
            <h3 class="card-title">Edit Data Product #{{ $product->id }}</h3>
          </div>
          <!-- /.card-header -->

          <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="card-body">
              @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
              @endif

              <div class="mb-3 row">
                <label for="name" class="col-sm-2 col-form-label">Product Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required autofocus>
                </div>
              </div>

              <div class="mb-3 row">
                <label for="price" class="col-sm-2 col-form-label">Price</label>
                <div class="col-sm-10">
                  <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="any" required>
                </div>
              </div>

              <div class="mb-3 row">
                <label for="stock" class="col-sm-2 col-form-label">Stock</label>
                <div class="col-sm-10">
                  <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" step="1" required>
                </div>
              </div>

              <div class="mb-3 row">
                <label for="description" class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                  <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                </div>
              </div>

              <div class="mb-3 row">
                <label for="image" class="col-sm-2 col-form-label">Image</label>
                <div class="col-sm-10">
                  @if ($product->image)
                    <div class="mb-2">
                      @if (file_exists(public_path('uploads/products/' . $product->image)))
                        <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-height: 120px;">
                      @elseif (file_exists(public_path('assets/assets/img/' . $product->image)))
                        <img src="{{ asset('assets/assets/img/' . $product->image) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-height: 120px;">
                      @else
                        <span class="badge text-bg-secondary">{{ $product->image }}</span>
                      @endif
                    </div>
                  @endif
                  <input type="file" class="form-control" id="image" name="image" accept="image/*">
                  <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>
              </div>
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
              <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Update Product</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!--end::App Content-->
@endsection
