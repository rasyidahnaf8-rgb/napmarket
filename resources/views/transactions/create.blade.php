@extends('templates.layoutApp')

@section('title', 'Transaksi Baru - POS Laravel')

@section('content')
<!--begin::App Content Header-->
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Transaksi Baru</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('transactions.index') }}">Transaksi</a></li>
            <li class="breadcrumb-item active" aria-current="page">Baru</li>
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

    <form id="transaction-form" method="POST" action="{{ route('transactions.store') }}">
      @csrf
      <div class="row">
        <!-- Kolom Kiri: Info Transaksi & Pilih Produk -->
        <div class="col-lg-8">
          <div class="card mb-3">
            <div class="card-header">
              <h3 class="card-title">Informasi Transaksi</h3>
            </div>
            <div class="card-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="user_id" class="form-label">Kasir <span class="text-danger">*</span></label>
                  <select class="form-select" id="user_id" name="user_id" required>
                    <option value="">-- Pilih Kasir --</option>
                    @foreach ($users as $user)
                      <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="member_id" class="form-label">Member (Opsional)</label>
                  <select class="form-select" id="member_id" name="member_id">
                    <option value="">-- Pelanggan Umum --</option>
                    @foreach ($members as $member)
                      <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                        {{ $member->member_code }} - {{ $member->name }}
                      </option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h3 class="card-title mb-0">Keranjang Belanja</h3>
              <button type="button" id="add-item-btn" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Baris Produk
              </button>
            </div>
            <div class="card-body">
              <div class="row g-2 align-items-end mb-3 pb-3 border-bottom">
                <div class="col-md-6">
                  <label for="product-picker" class="form-label">Pilih Produk</label>
                  <select id="product-picker" class="form-select">
                    <option value="">-- Pilih Produk --</option>
                    @foreach ($products as $product)
                      <option
                        value="{{ $product->id }}"
                        data-name="{{ $product->name }}"
                        data-price="{{ $product->price }}"
                        data-stock="{{ $product->stock }}"
                      >
                        {{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} (Stok: {{ $product->stock }})
                      </option>
                    @endforeach
                  </select>
                </div>
                <div class="col-md-3">
                  <label for="qty-picker" class="form-label">Qty</label>
                  <input type="number" id="qty-picker" class="form-control" min="1" value="1">
                </div>
                <div class="col-md-3">
                  <button type="button" id="add-to-cart-btn" class="btn btn-success w-100">
                    <i class="bi bi-cart-plus me-1"></i> Tambahkan
                  </button>
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                  <thead class="table-light">
                    <tr>
                      <th>Produk</th>
                      <th width="140">Harga</th>
                      <th width="110">Qty</th>
                      <th width="160">Subtotal</th>
                      <th width="80" class="text-center">Aksi</th>
                    </tr>
                  </thead>
                  <tbody id="cart-body">
                    <tr id="empty-cart-row">
                      <td colspan="5" class="text-center text-muted py-4">
                        Belum ada produk di keranjang.
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Pembayaran -->
        <div class="col-lg-4 mt-3 mt-lg-0">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title">Ringkasan Pembayaran</h3>
            </div>
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold">Total Belanja</span>
                <span id="total-display" class="fs-4 fw-bold text-primary">Rp 0</span>
              </div>

              <div class="mb-3">
                <label for="paid_amount" class="form-label">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                <input
                  type="number"
                  class="form-control form-control-lg"
                  id="paid_amount"
                  name="paid_amount"
                  min="0"
                  step="1"
                  value="{{ old('paid_amount', 0) }}"
                  required
                >
              </div>

              <div class="d-flex justify-content-between align-items-center p-2 rounded bg-body-secondary mb-3">
                <span class="fw-semibold">Kembalian</span>
                <span id="change-display" class="fs-5 fw-bold text-success">Rp 0</span>
              </div>

              <button type="submit" id="submit-btn" class="btn btn-primary btn-lg w-100" disabled>
                <i class="bi bi-check-circle me-1"></i> Simpan Transaksi
              </button>
              <a href="{{ route('transactions.index') }}" class="btn btn-secondary w-100 mt-2">
                Kembali
              </a>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
<!--end::App Content-->
@endsection

@push('script')
<script>
  const cart = [];

  function formatRupiah(angka) {
    return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
  }

  function renderCart() {
    const tbody = document.getElementById('cart-body');
    tbody.innerHTML = '';

    if (cart.length === 0) {
      tbody.innerHTML = `
        <tr id="empty-cart-row">
          <td colspan="5" class="text-center text-muted py-4">Belum ada produk di keranjang.</td>
        </tr>
      `;
    } else {
      cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>
            ${item.name}
            <div class="small text-muted">Stok tersedia: ${item.stock}</div>
            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
          </td>
          <td>${formatRupiah(item.price)}</td>
          <td>
            <input
              type="number"
              class="form-control form-control-sm"
              name="items[${index}][quantity]"
              min="1"
              max="${item.stock}"
              value="${item.quantity}"
              onchange="updateQty(${index}, this.value)"
            >
          </td>
          <td class="fw-semibold">${formatRupiah(subtotal)}</td>
          <td class="text-center">
            <button type="button" class="btn btn-sm btn-danger" onclick="removeItem(${index})">
              <i class="bi bi-trash"></i>
            </button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    recalculate();
  }

  function updateQty(index, value) {
    let qty = parseInt(value, 10);
    if (isNaN(qty) || qty < 1) qty = 1;
    if (qty > cart[index].stock) {
      alert(`Stok "${cart[index].name}" hanya tersedia ${cart[index].stock}.`);
      qty = cart[index].stock;
    }
    cart[index].quantity = qty;
    renderCart();
  }

  function removeItem(index) {
    cart.splice(index, 1);
    renderCart();
  }

  function recalculate() {
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const paid = parseInt(document.getElementById('paid_amount').value || 0, 10);
    const change = paid - total;

    document.getElementById('total-display').textContent = formatRupiah(total);

    const changeEl = document.getElementById('change-display');
    changeEl.textContent = formatRupiah(Math.max(0, change));
    if (change < 0) {
      changeEl.textContent = 'Kurang ' + formatRupiah(Math.abs(change));
      changeEl.classList.remove('text-success');
      changeEl.classList.add('text-danger');
    } else {
      changeEl.classList.remove('text-danger');
      changeEl.classList.add('text-success');
    }

    document.getElementById('submit-btn').disabled = (cart.length === 0 || change < 0);
  }

  function addSelectedProduct() {
    const picker = document.getElementById('product-picker');
    const qtyInput = document.getElementById('qty-picker');
    const option = picker.options[picker.selectedIndex];

    if (!option || !option.value) {
      alert('Silakan pilih produk terlebih dahulu.');
      return;
    }

    const productId = parseInt(option.value, 10);
    const name = option.dataset.name;
    const price = parseInt(option.dataset.price, 10);
    const stock = parseInt(option.dataset.stock, 10);
    const qty = parseInt(qtyInput.value, 10) || 1;

    if (qty < 1) {
      alert('Qty minimal 1.');
      return;
    }

    const existing = cart.find(i => i.product_id === productId);
    if (existing) {
      if (existing.quantity + qty > stock) {
        alert(`Stok "${name}" tidak mencukupi (maksimal ${stock}).`);
        return;
      }
      existing.quantity += qty;
    } else {
      if (qty > stock) {
        alert(`Stok "${name}" hanya tersedia ${stock}.`);
        return;
      }
      cart.push({ product_id: productId, name, price, stock, quantity: qty });
    }

    picker.value = '';
    qtyInput.value = 1;
    renderCart();
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('add-to-cart-btn').addEventListener('click', addSelectedProduct);
    document.getElementById('add-item-btn').addEventListener('click', () => {
      document.getElementById('product-picker').focus();
    });
    document.getElementById('paid_amount').addEventListener('input', recalculate);
  });
</script>
@endpush
