@extends('templates.layoutApp')

@section('title', 'Transaksi - POS Laravel')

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
        <h1 class="mb-0 fs-3">Transaksi</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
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
        @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
          </div>
        @endif

        <div class="card">
          <div class="card-header">
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">
              <i class="bi bi-cart-plus me-1" aria-hidden="true"></i>
              TRANSAKSI BARU
            </a>
          </div>

          <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
              <input
                id="table-filter"
                type="search"
                class="form-control form-control-sm"
                style="max-width: 18rem"
                placeholder="Cari invoice..."
                aria-label="Cari transaksi"
              />
              <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                Export CSV
              </button>
              <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                Export JSON
              </button>
              <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-printer me-1" aria-hidden="true"></i>
                Print
              </button>
            </div>

            <div id="transaction-table" aria-label="Tabel Transaksi"></div>
            <div
              id="table-pagination"
              class="d-flex flex-wrap gap-2 justify-content-end mt-2"
            ></div>
          </div>

          <div class="card-footer text-secondary small">Riwayat transaksi penjualan</div>
        </div>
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
  let table;

  // Hapus transaksi dan kembalikan stok lewat fetch DELETE + token CSRF
  function deleteTransaction(id) {
    if (!confirm('Hapus transaksi ini? Stok produk akan dikembalikan secara otomatis.')) {
      return;
    }

    fetch("{{ url('transactions') }}/" + id, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })
    .then(async response => {
      const data = await response.json();
      if (!response.ok) {
        throw new Error(data.message || 'Gagal menghapus transaksi.');
      }
      return data;
    })
    .then(data => {
      alert(data.message || 'Transaksi berhasil dihapus!');
      table.setData("{{ route('transactions.api') }}");
    })
    .catch(error => {
      alert(error.message || 'Terjadi kesalahan saat menghapus transaksi.');
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    table = new Tabulator('#transaction-table', {
      ajaxURL: "{{ route('transactions.api') }}",
      layout: 'fitColumns',
      filterMode: 'local',
      pagination: 'local',
      paginationElement: document.getElementById('table-pagination'),
      paginationSize: 10,
      paginationSizeSelector: [10, 25, 50, 100],
      movableColumns: true,
      columns: [
        { title: 'Invoice', field: 'invoice_number', width: 190, headerSort: true },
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
          formatter: function(cell) {
            return cell.getValue() || 'Umum';
          }
        },
        {
          title: 'Kasir',
          field: 'user.name',
          formatter: function(cell) {
            return cell.getValue() || '-';
          }
        },
        {
          title: 'Total',
          field: 'total_amount',
          formatter: function(cell) {
            const val = Number(cell.getValue());
            return isNaN(val) ? cell.getValue() : 'Rp ' + val.toLocaleString('id-ID');
          }
        },
        {
          title: 'Aksi',
          field: 'id',
          formatter: function(cell) {
            const id = cell.getValue();
            const showUrl = "{{ url('transactions') }}/" + id;
            return `<a href="${showUrl}" class="btn btn-sm btn-info text-white me-1">Detail</a><button onclick="deleteTransaction(${id})" class="btn btn-sm btn-danger">Hapus</button>`;
          },
          headerSort: false,
          width: 170,
          hozAlign: 'center',
        },
      ],
    });

    table.on('renderComplete', () => {
      document.querySelectorAll('#table-pagination button').forEach((button) => {
        button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
      });
    });

    document.getElementById('table-filter').addEventListener('input', (e) => {
      const value = e.target.value;
      if (value) {
        table.setFilter('invoice_number', 'like', value);
      } else {
        table.clearFilter();
      }
    });

    document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'transactions.csv'));
    document.getElementById('export-json').addEventListener('click', () => table.download('json', 'transactions.json'));
    document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
  });
</script>
@endpush
