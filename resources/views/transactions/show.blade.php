@extends('templates.layoutApp')

@section('title', 'Detail Transaksi ' . $transaction->invoice_number . ' - POS Laravel')

@push('style')
<style>
  @media print {
    .app-header, .app-sidebar, .app-footer, .no-print {
      display: none !important;
    }
    .app-main {
      margin: 0 !important;
      padding: 0 !important;
    }
    .card {
      border: none !important;
      box-shadow: none !important;
    }
  }
</style>
@endpush

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header no-print">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Detail Transaksi</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transaksi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $transaction->invoice_number }}</li>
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
    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
      </div>
    @endif

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <div>
              <h3 class="card-title mb-0">Struk Penjualan</h3>
              <div class="small text-secondary">{{ $transaction->invoice_number }}</div>
            </div>
            <div class="no-print">
              <button type="button" onclick="window.print()" class="btn btn-sm btn-primary me-1">
                <i class="bi bi-printer me-1"></i> Cetak Struk
              </button>
              <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-secondary">
                Kembali
              </a>
            </div>
          </div>

          <div class="card-body">
            <div class="text-center mb-4">
              <h4 class="fw-bold mb-1">POS Laravel</h4>
              <div class="text-muted small">Struk Bukti Pembayaran</div>
            </div>

            <div class="row mb-4">
              <div class="col-6">
                <table class="table table-sm table-borderless mb-0">
                  <tr>
                    <td class="text-muted" width="110">No. Invoice</td>
                    <td>: <strong>{{ $transaction->invoice_number }}</strong></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Tanggal</td>
                    <td>: {{ $transaction->transaction_date->format('d/m/Y H:i') }}</td>
                  </tr>
                </table>
              </div>
              <div class="col-6">
                <table class="table table-sm table-borderless mb-0">
                  <tr>
                    <td class="text-muted" width="90">Kasir</td>
                    <td>: {{ $transaction->user->name ?? '-' }}</td>
                  </tr>
                  <tr>
                    <td class="text-muted">Member</td>
                    <td>: {{ $transaction->member ? $transaction->member->member_code . ' - ' . $transaction->member->name : 'Pelanggan Umum' }}</td>
                  </tr>
                </table>
              </div>
            </div>

            <div class="table-responsive">
              <table class="table table-bordered align-middle">
                <thead class="table-light">
                  <tr>
                    <th width="50">#</th>
                    <th>Produk</th>
                    <th width="130" class="text-end">Harga</th>
                    <th width="80" class="text-center">Qty</th>
                    <th width="150" class="text-end">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($transaction->items as $idx => $item)
                    <tr>
                      <td>{{ $idx + 1 }}</td>
                      <td>{{ $item->product->name ?? 'Produk telah dihapus' }}</td>
                      <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                      <td class="text-center">{{ $item->quantity }}</td>
                      <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <th colspan="4" class="text-end">Total Belanja</th>
                    <th class="text-end fs-6">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</th>
                  </tr>
                  <tr>
                    <td colspan="4" class="text-end">Dibayar</td>
                    <td class="text-end">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
                  </tr>
                  <tr>
                    <td colspan="4" class="text-end">Kembalian</td>
                    <td class="text-end fw-semibold text-success">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
                  </tr>
                </tfoot>
              </table>
            </div>

            <p class="text-center text-muted small mt-4 mb-0">
              Terima kasih telah berbelanja!
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--end::App Content-->
@endsection
