@extends('templates.layoutApp')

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
        <h1 class="mb-0 fs-3">Products</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Products</li>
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
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif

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

        <!--begin::Card-->
        <div class="card">
          <div class="card-header">
            <button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#createProductModal"
            >
              <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
              PRODUCT
            </button>
          </div>
          <!-- /.card-header -->

          <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
              <input
                id="table-filter"
                type="search"
                class="form-control form-control-sm"
                style="max-width: 16rem"
                placeholder="Filter products..."
                aria-label="Filter products"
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

            <div id="product-table" aria-label="Products"></div>
            <div
              id="table-pagination"
              class="d-flex flex-wrap gap-2 justify-content-end mt-2"
            ></div>
          </div>
          <!-- /.card-body -->

          <div class="card-footer">The footer of the card</div>
        </div>
        <!--end::Card-->
      </div>
    </div>
  </div>
</div>
<!--end::App Content-->
@endsection

@section('modal')
  @include('products.modal')
@endsection

@push('script')
<script
  src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
  crossorigin="anonymous"
></script>
<script>
  let table;

  function deleteProduct(id) {
    if (confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
      fetch("{{ url('products') }}/" + id, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      })
      .then(response => {
        if (!response.ok) {
          throw new Error('Gagal menghapus produk');
        }
        return response.json();
      })
      .then(data => {
        alert(data.message || 'Produk berhasil dihapus!');
        table.setData("{{ route('products.api') }}");
      })
      .catch(error => {
        console.error(error);
        alert('Terjadi kesalahan saat menghapus data.');
      });
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    table = new Tabulator('#product-table', {
      ajaxURL: "{{ route('products.api') }}",
      layout: 'fitColumns',
      filterMode: 'local',
      pagination: 'local',
      paginationElement: document.getElementById('table-pagination'),
      paginationSize: 10,
      paginationSizeSelector: [10, 25, 50, 100],
      movableColumns: true,
      columns: [
        {
          title: 'ID',
          field: 'id',
          width: 80,
          headerSort: true,
        },
        {
          title: 'Product Name',
          field: 'name',
        },
        {
          title: 'Price',
          field: 'price',
          formatter: function(cell) {
            const val = Number(cell.getValue());
            return isNaN(val) ? cell.getValue() : 'Rp ' + val.toLocaleString('id-ID');
          }
        },
        {
          title: 'Stock',
          field: 'stock',
          width: 120,
        },
        {
          title: 'Aksi',
          field: 'id',
          formatter: function(cell) {
            var id = cell.getValue();
            var editUrl = "{{ url('products') }}/" + id + "/edit";
            return `<a href="${editUrl}" class="btn btn-sm btn-success me-1">Edit</a><button onclick="deleteProduct(${id})" class="btn btn-sm btn-danger">Hapus</button>`;
          },
          headerSort: false,
          borderless: true,
          width: 200,
          hozAlign: 'center',
        },
      ],
    });

    table.on('tableBuilt', () => {
      const grid = document.getElementById('product-table');
      if (grid) {
        grid.removeAttribute('aria-owns');
        const holder = grid.querySelector('.tabulator-tableholder');
        if (holder) holder.setAttribute('role', 'rowgroup');
        const tab = grid.querySelector('.tabulator-table');
        if (tab) tab.setAttribute('role', 'presentation');
      }
    });

    table.on('renderComplete', () => {
      document.querySelectorAll('#table-pagination button').forEach((button) => {
        button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
      });
    });

    document.getElementById('table-filter').addEventListener('input', (e) => {
      const value = e.target.value;
      if (value) {
        table.setFilter([
          {
            field: 'name',
            type: 'like',
            value: value,
          },
        ]);
      } else {
        table.clearFilter();
      }
    });

    document.getElementById('export-csv').addEventListener('click', () => table.download('csv', 'products.csv'));
    document.getElementById('export-json').addEventListener('click', () => table.download('json', 'products.json'));
    document.getElementById('print-table').addEventListener('click', () => table.print(false, true));
  });
</script>
@endpush
