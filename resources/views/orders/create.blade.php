@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Form Pemesanan</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="customer_name" class="form-label">Nama Pelanggan</label>
                            <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required>
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="table_number" class="form-label">Nomor Meja</label>
                            <input type="number" class="form-control @error('table_number') is-invalid @enderror" id="table_number" name="table_number" value="{{ old('table_number') }}" min="1" required>
                            @error('table_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div id="menuItems">
                        <h5 class="mb-3">Pilih Menu</h5>
                        @if($menus->isEmpty())
                            <div class="alert alert-warning">Belum ada menu yang tersedia.</div>
                        @else
                            <div class="menu-item mb-3 border p-3 rounded">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label class="form-label">Menu</label>
                                        <select class="form-select menu-select" name="menu_items[0][menu_id]" required>
                                            <option value="">Pilih menu</option>
                                            @foreach($menus as $menu)
                                                <option value="{{ $menu->id }}" data-price="{{ $menu->price }}">{{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Jumlah</label>
                                        <input type="number" class="form-control quantity-input" name="menu_items[0][quantity]" min="1" value="1" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Subtotal</label>
                                        <input type="text" class="form-control subtotal-display" readonly>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end">
                                        <button type="button" class="btn btn-danger remove-item" style="display: none;">&times;</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <button type="button" class="btn btn-secondary mb-3" id="addItem" @if($menus->isEmpty()) disabled @endif>Tambah Item</button>

                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h5>Total: <span id="totalPrice">Rp 0</span></h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('menus.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Buat Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let itemCount = 1;

function updateSubtotal(item) {
    const menuSelect = item.querySelector('.menu-select');
    const quantityInput = item.querySelector('.quantity-input');
    const subtotalDisplay = item.querySelector('.subtotal-display');

    const selectedOption = menuSelect.options[menuSelect.selectedIndex];
    const price = selectedOption ? parseFloat(selectedOption.getAttribute('data-price')) || 0 : 0;
    const quantity = parseInt(quantityInput.value) || 0;
    const subtotal = price * quantity;

    subtotalDisplay.value = 'Rp ' + subtotal.toLocaleString('id-ID');
    updateTotal();
}

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal-display').forEach(display => {
        const value = display.value.replace(/[^\d]/g, '');
        total += parseInt(value) || 0;
    });
    document.getElementById('totalPrice').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

document.getElementById('addItem').addEventListener('click', function() {
    const menuItems = document.getElementById('menuItems');
    const newItem = document.querySelector('.menu-item').cloneNode(true);

    // Update input names
    newItem.querySelector('.menu-select').name = `menu_items[${itemCount}][menu_id]`;
    newItem.querySelector('.quantity-input').name = `menu_items[${itemCount}][quantity]`;
    newItem.querySelector('.subtotal-display').value = 'Rp 0';

    // Show remove button
    newItem.querySelector('.remove-item').style.display = 'block';

    menuItems.appendChild(newItem);
    itemCount++;

    // Add event listeners to new item
    addItemEventListeners(newItem);
});

function addItemEventListeners(item) {
    const menuSelect = item.querySelector('.menu-select');
    const quantityInput = item.querySelector('.quantity-input');
    const removeBtn = item.querySelector('.remove-item');

    menuSelect.addEventListener('change', () => updateSubtotal(item));
    quantityInput.addEventListener('input', () => updateSubtotal(item));

    if (removeBtn) {
        removeBtn.addEventListener('click', function() {
            item.remove();
            updateTotal();
        });
    }
}

// Add event listeners to initial item
addItemEventListeners(document.querySelector('.menu-item'));

// Initial total calculation
updateTotal();
</script>
@endsection
