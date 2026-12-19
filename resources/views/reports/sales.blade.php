@extends('templates.layoutApp')

@section('title', 'Laporan Penjualan - POS Laravel')

@push('style')
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
  crossorigin="anonymous"
/>
<style>
  @media print {
    .app-header, .app-sidebar, .app-footer, .no-print {
      display: none !important;
    }
    .app-main {
      margin: 0 !important;
      padding: 0 !important;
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
        <h1 class="mb-0 fs-3">Laporan Penjualan</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Laporan Penjualan</li>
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
    <!-- Filter Rentang Tanggal -->
    <div class="card mb-3 no-print">
      <div class="card-body">
        <form method="GET" action="{{ route('reports.sales') }}" class="row g-3 align-items-end">
          <div class="col-md-4">
            <label for="start_date" class="form-label">Dari Tanggal</label>
            <input type="date" id="start_date" name="start_date" class="form-control" value="{{ $startDate }}" required>
          </div>
          <div class="col-md-4">
            <label for="end_date" class="form-label">Sampai Tanggal</label>
            <input type="date" id="end_date" name="end_date" class="form-control" value="{{ $endDate }}" required>
          </div>
          <div class="col-md-4">
            <button type="submit" class="btn btn-primary me-1">
              <i class="bi bi-funnel me-1"></i> Tampilkan
            </button>
            <a href="{{ route('reports.sales') }}" class="btn btn-secondary">
              Reset
            </a>
          </div>
        </form>
      </div>
    </div>

    <!-- Kartu Ringkasan -->
    <div class="row mb-3">
      <div class="col-md-4 col-12">
        <div class="small-box text-bg-info">
          <div class="inner">
            <h3>{{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
            <p>Jumlah Transaksi</p>
          </div>
          <i class="small-box-icon bi bi-receipt" aria-hidden="true"></i>
        </div>
      </div>

      <div class="col-md-4 col-12">
        <div class="small-box text-bg-success">
          <div class="inner">
            <h3>Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h3>
            <p>Total Omzet</p>
          </div>
          <i class="small-box-icon bi bi-cash-stack" aria-hidden="true"></i>
        </div>
      </div>

      <div class="col-md-4 col-12">
        <div class="small-box text-bg-warning">
          <div class="inner">
            <h3>{{ number_format($totalItemTerjual, 0, ',', '.') }}</h3>
            <p>Total Item Terjual</p>
          </div>
          <i class="small-box-icon bi bi-box-seam" aria-hidden="true"></i>
        </div>
      </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">
          Daftar Transaksi ({{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }})
        </h3>
        <div class="no-print">
          <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary me-1">
            <i class="bi bi-filetype-csv me-1"></i> Export CSV
          </button>
          <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer me-1"></i> Print
          </button>
        </div>
      </div>
      <div class="card-body">
        <div id="sales-table" aria-label="Tabel Laporan Penjualan"></div>
        <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2 no-print"></div>
      </div>
    </div>

    <!-- Tabel Produk Terlaris -->
    <div class="card">
      <div class="card-header">
        <h3 class="card-title mb-0">Produk Terlaris (Top 10)</h3>
      </div>
      <div class="card-body table-responsive p-0">
        <table class="table table-striped table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th width="60">#</th>
              <th>Produk</th>
              <th>Kategori</th>
              <th width="140" class="text-center">Qty Terjual</th>
              <th width="180" class="text-end">Total Penjualan</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($topProducts as $idx => $item)
              <tr>
                <td>{{ $idx + 1 }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category_name ?? '-' }}</td>
                <td class="text-center"><span class="badge text-bg-primary">{{ $item->total_qty }}</span></td>
                <td class="text-end">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">
                  Belum ada data penjualan pada rentang tanggal ini.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!--end::App Content-->
@endsection

@push('script')
<script
  src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
  crossorigin="anonymous"
></script>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const apiUrl = "{{ route('reports.sales.api', ['start_date' => $startDate, 'end_date' => $endDate]) }}";

    const table = new Tabulator('#sales-table', {
      ajaxURL: apiUrl,
      layout: 'fitColumns',
      pagination: 'local',
      paginationElement: document.getElementById('table-pagination'),
      paginationSize: 10,
      paginationSizeSelector: [10, 25, 50, 100],
      columns: [
        { title: 'Invoice', field: 'invoice_number', width: 190 },
        {
          title: 'Tanggal',
          field: 'transaction_date',
          width: 170,
          formatter: function(cell) {
            const val = cell.getValue();
            if (!val) return '-';
            return new Date(val).toLocaleString('id-ID', {
              dateStyle: 'medium',
              timeStyle: 'short',
            });
          }
        },
        {
          title: 'Member',
          field: 'member.name',
          formatter: (cell) => cell.getValue() || 'Umum',
        },
        {
          title: 'Kasir',
          field: 'user.name',
          formatter: (cell) => cell.getValue() || '-',
        },
        {
          title: 'Total',
          field: 'total_amount',
          formatter: (cell) => 'Rp ' + Number(cell.getValue() || 0).toLocaleString('id-ID'),
        },
      ],
    });

    table.on('renderComplete', () => {
      document.querySelectorAll('#table-pagination button').forEach((button) => {
        button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
      });
    });

    document.getElementById('export-csv').addEventListener('click', () => {
      table.download('csv', 'laporan-penjualan-{{ $startDate }}-sd-{{ $endDate }}.csv');
    });
    document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
  });
</script>
@endpush
