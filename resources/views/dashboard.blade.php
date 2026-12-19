@extends('templates.layoutApp')

@section('title', 'Dashboard - POS Laravel')

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Dashboard</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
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
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-info">
          <div class="inner">
            <h3>{{ $totalCategories }}</h3>
            <p>Kategori</p>
          </div>
          <i class="small-box-icon bi bi-tags" aria-hidden="true"></i>
          <a href="{{ Route::has('categories.index') ? route('categories.index') : '#' }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat Data <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
          <div class="inner">
            <h3>{{ $totalProducts }}</h3>
            <p>Produk</p>
          </div>
          <i class="small-box-icon bi bi-box-seam" aria-hidden="true"></i>
          <a href="{{ route('products.index') }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat Data <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
          <div class="inner">
            <h3>{{ $totalMembers }}</h3>
            <p>Member</p>
          </div>
          <i class="small-box-icon bi bi-people" aria-hidden="true"></i>
          <a href="{{ Route::has('members.index') ? route('members.index') : '#' }}" class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat Data <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
          <div class="inner">
            <h3>{{ $totalUsers }}</h3>
            <p>User</p>
          </div>
          <i class="small-box-icon bi bi-person-badge" aria-hidden="true"></i>
          <a href="{{ Route::has('users.index') ? route('users.index') : '#' }}" class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
            Lihat Data <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="row mt-2">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Selamat Datang di Aplikasi POS Laravel</h5>
            <p class="card-text text-secondary mb-0">
              Gunakan menu di samping kiri untuk mengelola Master Data (Kategori, Produk, Member, dan User).
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--end::App Content-->
@endsection
