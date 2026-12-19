@extends('templates.layoutApp')

@section('title', 'Edit Member - POS Laravel')

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Edit Member</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('members.index') }}">Member</a></li>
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
            <h3 class="card-title">Edit Data Member {{ $member->member_code }}</h3>
          </div>

          <form method="POST" action="{{ route('members.update', $member->id) }}">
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
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
              @endif

              <div class="mb-3 row">
                <label for="member_code" class="col-sm-2 col-form-label">Kode Member</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control bg-body-secondary" id="member_code" value="{{ $member->member_code }}" readonly>
                  <small class="text-muted">Kode member dibuat otomatis dan tidak dapat diubah.</small>
                </div>
              </div>

              <div class="mb-3 row">
                <label for="name" class="col-sm-2 col-form-label">Nama Member</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $member->name) }}" required autofocus>
                </div>
              </div>

              <div class="mb-3 row">
                <label for="phone" class="col-sm-2 col-form-label">Telepon</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $member->phone) }}">
                </div>
              </div>

              <div class="mb-3 row">
                <label for="email" class="col-sm-2 col-form-label">Email</label>
                <div class="col-sm-10">
                  <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $member->email) }}">
                </div>
              </div>

              <div class="mb-3 row">
                <label for="address" class="col-sm-2 col-form-label">Alamat</label>
                <div class="col-sm-10">
                  <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="4">{{ old('address', $member->address) }}</textarea>
                </div>
              </div>
            </div>

            <div class="card-footer">
              <a href="{{ route('members.index') }}" class="btn btn-secondary">Batal</a>
              <button type="submit" class="btn btn-primary">Perbarui Member</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!--end::App Content-->
@endsection
