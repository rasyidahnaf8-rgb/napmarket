@extends('templates.layoutApp')

@section('title', 'User - POS Laravel')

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
        <h1 class="mb-0 fs-3">User</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">User</li>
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
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#createUserModal"
            >
              <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
              USER
            </button>
          </div>

          <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
              <input
                id="table-filter"
                type="search"
                class="form-control form-control-sm"
                style="max-width: 18rem"
                placeholder="Cari nama atau email user..."
                aria-label="Cari user"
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

            <div id="user-table" aria-label="Tabel User"></div>
            <div
              id="table-pagination"
              class="d-flex flex-wrap gap-2 justify-content-end mt-2"
            ></div>
          </div>

          <div class="card-footer text-secondary small">Daftar pengguna / kasir</div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--end::App Content-->
@endsection

@section('modal')
  @include('users.modal')
@endsection

@push('script')
<script
  src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
  crossorigin="anonymous"
></script>
<script>
  let table;

  // Hapus user lewat fetch DELETE + token CSRF
  function deleteUser(id) {
    if (!confirm('Apakah Anda yakin ingin menghapus user ini?')) {
      return;
    }

    fetch("{{ url('users') }}/" + id, {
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
        throw new Error(data.message || 'Gagal menghapus user.');
      }
      return data;
    })
    .then(data => {
      alert(data.message || 'User berhasil dihapus!');
      table.setData("{{ route('users.api') }}");
    })
    .catch(error => {
      alert(error.message || 'Terjadi kesalahan saat menghapus data.');
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    table = new Tabulator('#user-table', {
      ajaxURL: "{{ route('users.api') }}",
      layout: 'fitColumns',
      filterMode: 'local',
      pagination: 'local',
      paginationElement: document.getElementById('table-pagination'),
      paginationSize: 10,
      paginationSizeSelector: [10, 25, 50, 100],
      movableColumns: true,
      columns: [
        { title: 'ID', field: 'id', width: 80, headerSort: true },
        { title: 'Nama', field: 'name' },
        { title: 'Email', field: 'email' },
        {
          title: 'Aksi',
          field: 'id',
          formatter: function(cell) {
            const id = cell.getValue();
            const editUrl = "{{ url('users') }}/" + id + "/edit";
            return `<a href="${editUrl}" class="btn btn-sm btn-success me-1">Edit</a><button onclick="deleteUser(${id})" class="btn btn-sm btn-danger">Hapus</button>`;
          },
          headerSort: false,
          width: 160,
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
        table.setFilter([[
          { field: 'name', type: 'like', value: value },
          { field: 'email', type: 'like', value: value },
        ]]);
      } else {
        table.clearFilter();
      }
    });

    document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'users.csv'));
    document.getElementById('export-json').addEventListener('click', () => table.download('json', 'users.json'));
    document.getElementById('print-table').addEventListener('click', () => table.print(false, true));

    // Buka ulang modal otomatis jika validasi gagal
    @if ($errors->any())
      const createModal = new bootstrap.Modal(document.getElementById('createUserModal'));
      createModal.show();
    @endif
  });
</script>
@endpush
