@extends('templates.layoutApp')

@section('title', 'Laporan Stok Produk - POS Laravel')

@push('style')
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
  crossorigin="anonymous"
/>
@endpush

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Laporan Stok Produk</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Laporan Stok</li>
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
    <!-- Ringkasan Stok -->
    <div class="row mb-3">
      <div class="col-md-6 col-12">
        <div class="small-box text-bg-primary">
          <div class="inner">
            <h3>{{ $totalProduk }}</h3>
            <p>Total Produk</p>
          </div>
          <i class="small-box-icon bi bi-box-seam" aria-hidden="true"></i>
        </div>
      </div>

      <div class="col-md-6 col-12">
        <div class="small-box text-bg-danger">
          <div class="inner">
            <h3>{{ $totalStokMenipis }}</h3>
            <p>Produk Stok Menipis (&le; 10)</p>
          </div>
          <i class="small-box-icon bi bi-exclamation-triangle" aria-hidden="true"></i>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title mb-0">Daftar Stok Produk</h3>
        <div>
          <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary me-1">
            <i class="bi bi-filetype-csv me-1"></i> Export CSV
          </button>
          <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-printer me-1"></i> Print
          </button>
        </div>
      </div>

      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
          <input
            id="table-filter"
            type="search"
            class="form-control form-control-sm"
            style="max-width: 18rem"
            placeholder="Cari nama produk..."
            aria-label="Cari produk"
          />
          <div class="form-check ms-2">
            <input class="form-check-input" type="checkbox" id="only-low-stock">
            <label class="form-check-label" for="only-low-stock">
              Tampilkan hanya stok menipis (&le; 10)
            </label>
          </div>
        </div>

        <div id="stock-table" aria-label="Tabel Laporan Stok Produk"></div>
        <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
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
    const table = new Tabulator('#stock-table', {
      ajaxURL: "{{ route('reports.stock.api') }}",
      layout: 'fitColumns',
      filterMode: 'local',
      pagination: 'local',
      paginationElement: document.getElementById('table-pagination'),
      paginationSize: 15,
      paginationSizeSelector: [10, 15, 25, 50, 100],
      columns: [
        { title: 'ID', field: 'id', width: 70 },
        { title: 'Nama Produk', field: 'name' },
        {
          title: 'Kategori',
          field: 'category.name',
          formatter: (cell) => cell.getValue() || '-',
        },
        {
          title: 'Harga',
          field: 'price',
          formatter: (cell) => 'Rp ' + Number(cell.getValue() || 0).toLocaleString('id-ID'),
        },
        {
          title: 'Stok',
          field: 'stock',
          width: 100,
          hozAlign: 'center',
        },
        {
          title: 'Status',
          field: 'stock',
          width: 150,
          hozAlign: 'center',
          formatter: function(cell) {
            const stock = Number(cell.getValue() || 0);
            if (stock <= 10) {
              return '<span class="badge text-bg-danger">Stok Menipis</span>';
            }
            return '<span class="badge text-bg-success">Aman</span>';
          }
        },
      ],
    });

    table.on('renderComplete', () => {
      document.querySelectorAll('#table-pagination button').forEach((button) => {
        button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
      });
    });

    function applyFilters() {
      const filters = [];
      const searchVal = document.getElementById('table-filter').value;
      const onlyLow = document.getElementById('only-low-stock').checked;

      if (searchVal) {
        filters.push({ field: 'name', type: 'like', value: searchVal });
      }
      if (onlyLow) {
        filters.push({ field: 'stock', type: '<=', value: 10 });
      }

      if (filters.length > 0) {
        table.setFilter(filters);
      } else {
        table.clearFilter();
      }
    }

    document.getElementById('table-filter').addEventListener('input', applyFilters);
    document.getElementById('only-low-stock').addEventListener('change', applyFilters);
    document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'laporan-stok-produk.csv'));
    document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
  });
</script>
@endpush
