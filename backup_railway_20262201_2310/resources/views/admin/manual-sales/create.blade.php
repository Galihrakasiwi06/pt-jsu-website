@extends('layouts.admin')

@section('title', 'Tambah Data Penjualan ')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center gap-4 mb-4">
            <a href="{{ route('admin.manual-sales.index') }}" 
               class="text-gray-600 hover:text-gray-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Tambah Data Penjualan </h1>
                <p class="text-gray-600 mt-1">Input data penjualan baru</p>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.manual-sales.store') }}" method="POST" id="manualSalesForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Period & Products -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Period Selection -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Periode Penjualan</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Periode *</label>
                            <select name="period_type" id="periodType" required onchange="handlePeriodChange()"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="daily">Harian</option>
                                <option value="weekly">Mingguan</option>
                                <option value="monthly">Bulanan</option>
                                <option value="yearly">Tahunan</option>
                            </select>
                        </div>
                        
                        <!-- Daily Input -->
                        <div id="dailyInput" class="period-input">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label>
                            <input type="date" name="sale_date" value="{{ old('sale_date', $defaultDates['current_date']) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <!-- Weekly Input -->
                        <div id="weeklyInput" class="period-input hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Minggu *</label>
                            <input type="week" name="sale_week" value="{{ old('sale_week', $defaultDates['current_week']) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <!-- Monthly Input -->
                        <div id="monthlyInput" class="period-input hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Bulan *</label>
                            <input type="month" id="monthInput" name="sale_month" value="{{ old('sale_month', $defaultDates['current_month']) }}"
                                   onchange="updateMonthlyDate()"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <!-- Monthly Day Input -->
                        <div id="monthlyDayInput" class="period-input hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label>
                            <input type="number" id="monthDay" name="monthly_day" value="{{ old('monthly_day', $defaultDates['current_day']) }}" min="1" max="31"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        
                        <!-- Yearly Input -->
                        <div id="yearlyInput" class="period-input hidden">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lengkap *</label>
                            <input type="date" name="yearly_date" value="{{ old('yearly_date', $defaultDates['current_date']) }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                    </div>
                    
                    <div id="periodInfo" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg text-sm text-blue-800">
                        <strong>Info:</strong> <span id="periodInfoText">Data akan dicatat untuk tanggal yang dipilih</span>
                    </div>
                </div>

                <!-- Customer Information -->
                <div class="bg-white rounded-lg shadow-md p-6" id="customerInfoSection">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Pelanggan</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pelanggan *</label>
                            <input type="text" id="customerName" name="customer_name" value="{{ old('customer_name') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon *</label>
                            <input type="text" id="customerPhone" name="customer_phone" value="{{ old('customer_phone') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" id="customerEmail" name="customer_email" value="{{ old('customer_email') }}"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Alamat *</label>
                            <textarea id="customerAddress" name="customer_address" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">{{ old('customer_address') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Products -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold text-gray-800">Produk</h2>
                        <button type="button" onclick="addProductRow()" 
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                            + Tambah Produk
                        </button>
                    </div>

                    <div id="productRows" class="space-y-4">
                        <!-- Product rows will be added here -->
                    </div>
                </div>
            </div>

            <!-- Right Column - Summary -->
            <div class="space-y-6">
                <!-- Order Summary -->
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-4">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Order</h2>
                    
                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal:</span>
                            <span id="subtotalDisplay" class="font-semibold">Rp 0</span>
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between text-lg font-bold text-gray-800">
                                <span>Total:</span>
                                <span id="totalDisplay">Rp 0</span>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status Pembayaran *</label>
                            <select name="payment_status" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="pending">Pending</option>
                                <option value="paid">Lunas</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Metode Pembayaran *</label>
                            <select name="payment_method" required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                                <option value="cash">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                            <textarea name="notes" rows="3"
                                      class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">{{ old('notes') }}</textarea>
                        </div>
                        
                        <div class="border-t pt-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="skip_stock_deduction" value="1" id="skipStockDeduction"
                                       class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                                <span class="ml-2 text-sm text-gray-700">
                                    <strong>Jangan kurangi stok</strong>
                                    <span class="block text-xs text-gray-500 mt-1">
                                        Centang jika ini adalah data rekap penjualan yang sudah terjadi (stok sudah berkurang sebelumnya)
                                    </span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-6 space-y-2">
                        <button type="submit" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-300">
                            Simpan Penjualan
                        </button>
                        <a href="{{ route('admin.manual-sales.index') }}" 
                           class="block w-full text-center bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg font-semibold transition duration-300">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
let productRowIndex = 0;
const products = @json($products);

// Handle period type change
function handlePeriodChange() {
    const periodType = document.getElementById('periodType').value;
    const periodInputs = document.querySelectorAll('.period-input');
    const customerName = document.getElementById('customerName');
    const customerPhone = document.getElementById('customerPhone');
    const customerAddress = document.getElementById('customerAddress');
    
    // Get required indicators
    const customerNameLabel = customerName.previousElementSibling;
    const customerPhoneLabel = customerPhone.previousElementSibling;
    const customerAddressLabel = customerAddress.previousElementSibling;
    
    // Hide all period inputs, remove required, and disable them
    periodInputs.forEach(input => {
        input.classList.add('hidden');
        input.querySelectorAll('input').forEach(inp => {
            inp.removeAttribute('required');
            inp.disabled = true;  // Disable hidden fields
            // Don't clear values - keep them for when user switches back
        });
    });
    
    // Show selected period input and enable it
    let infoText;
    let customerRequired = true; // Default: customer info required
    
    switch(periodType) {
        case 'daily':
            document.getElementById('dailyInput').classList.remove('hidden');
            document.getElementById('dailyInput').querySelectorAll('input').forEach(inp => {
                inp.setAttribute('required', 'required');
                inp.disabled = false;  // Enable visible field
            });
            infoText = 'Data akan dicatat untuk tanggal yang dipilih';
            customerRequired = true;
            break;
        case 'weekly':
            document.getElementById('weeklyInput').classList.remove('hidden');
            document.getElementById('weeklyInput').querySelectorAll('input').forEach(inp => {
                inp.setAttribute('required', 'required');
                inp.disabled = false;  // Enable visible field
            });
            infoText = 'Data akan dicatat untuk minggu yang dipilih (Senin - Minggu)';
            customerRequired = false; // Customer info optional for weekly
            break;
        case 'monthly':
            document.getElementById('monthlyInput').classList.remove('hidden');
            document.getElementById('monthlyDayInput').classList.remove('hidden');
            document.getElementById('monthlyInput').querySelectorAll('input').forEach(inp => {
                inp.setAttribute('required', 'required');
                inp.disabled = false;  // Enable visible field
            });
            document.getElementById('monthlyDayInput').querySelectorAll('input').forEach(inp => {
                inp.setAttribute('required', 'required');
                inp.disabled = false;  // Enable visible field
            });
            infoText = 'Pilih bulan dan tanggal untuk data penjualan';
            customerRequired = false; // Customer info optional for monthly
            break;
        case 'yearly':
            document.getElementById('yearlyInput').classList.remove('hidden');
            document.getElementById('yearlyInput').querySelectorAll('input').forEach(inp => {
                inp.setAttribute('required', 'required');
                inp.disabled = false;  // Enable visible field
            });
            infoText = 'Pilih tanggal lengkap untuk data penjualan tahunan';
            customerRequired = false; // Customer info optional for yearly
            break;
    }
    
    // Update customer fields required status
    if (customerRequired) {
        customerName.setAttribute('required', 'required');
        customerPhone.setAttribute('required', 'required');
        customerAddress.setAttribute('required', 'required');
        // Update labels to show asterisk
        customerNameLabel.innerHTML = 'Nama Pelanggan <span class="text-red-500">*</span>';
        customerPhoneLabel.innerHTML = 'No. Telepon <span class="text-red-500">*</span>';
        customerAddressLabel.innerHTML = 'Alamat <span class="text-red-500">*</span>';
    } else {
        customerName.removeAttribute('required');
        customerPhone.removeAttribute('required');
        customerAddress.removeAttribute('required');
        // Update labels to remove asterisk
        customerNameLabel.innerHTML = 'Nama Pelanggan';
        customerPhoneLabel.innerHTML = 'No. Telepon';
        customerAddressLabel.innerHTML = 'Alamat';
    }
    
    document.getElementById('periodInfoText').textContent = infoText;
}

// Update monthly date validation
function updateMonthlyDate() {
    const monthInput = document.getElementById('monthInput').value;
    const dayInput = document.getElementById('monthDay');
    
    if (monthInput) {
        const [year, month] = monthInput.split('-');
        const daysInMonth = new Date(year, month, 0).getDate();
        dayInput.max = daysInMonth;
        
        if (parseInt(dayInput.value) > daysInMonth) {
            dayInput.value = daysInMonth;
        }
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Handle period change to show/hide correctly
    handlePeriodChange();
    addProductRow();
});

function addProductRow() {
    const container = document.getElementById('productRows');
    const row = document.createElement('div');
    row.className = 'border border-gray-200 rounded-lg p-4';
    row.id = `productRow${productRowIndex}`;
    
    row.innerHTML = `
        <div class="flex justify-between items-start mb-3">
            <h3 class="font-semibold text-gray-700">Produk #${productRowIndex + 1}</h3>
            <button type="button" onclick="removeProductRow(${productRowIndex})" 
                    class="text-red-600 hover:text-red-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="space-y-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Produk *</label>
                <select name="items[${productRowIndex}][product_id]" required onchange="updateProductInfo(${productRowIndex})"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                    <option value="">Pilih Produk</option>
                    ${products.map(p => `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}">${p.name} (Stok: ${p.stock})</option>`).join('')}
                </select>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah *</label>
                    <input type="number" name="items[${productRowIndex}][quantity]" min="1" value="1" required
                           onchange="calculateRowTotal(${productRowIndex})"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Satuan *</label>
                    <input type="number" name="items[${productRowIndex}][unit_price]" min="0" required readonly
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Subtotal</label>
                <input type="text" readonly class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 font-semibold"
                       id="rowTotal${productRowIndex}" value="Rp 0">
            </div>
        </div>
    `;
    
    container.appendChild(row);
    productRowIndex++;
}

function removeProductRow(index) {
    const row = document.getElementById(`productRow${index}`);
    if (row) {
        row.remove();
        calculateGrandTotal();
    }
}

function updateProductInfo(index) {
    const select = document.querySelector(`select[name="items[${index}][product_id]"]`);
    const option = select.options[select.selectedIndex];
    const price = option.dataset.price || 0;
    const stock = option.dataset.stock || 0;
    
    const priceInput = document.querySelector(`input[name="items[${index}][unit_price]"]`);
    priceInput.value = price;
    
    // Update quantity max based on available stock
    const quantityInput = document.querySelector(`input[name="items[${index}][quantity]"]`);
    quantityInput.max = stock;
    
    // Show stock warning if quantity exceeds stock
    if (parseInt(quantityInput.value) > parseInt(stock)) {
        quantityInput.value = stock;
        alert(`Stok tersedia hanya ${stock} kg. Jumlah telah disesuaikan.`);
    }
    
    calculateRowTotal(index);
}

function calculateRowTotal(index) {
    const quantity = document.querySelector(`input[name="items[${index}][quantity]"]`).value || 0;
    const price = document.querySelector(`input[name="items[${index}][unit_price]"]`).value || 0;
    const total = quantity * price;
    
    document.getElementById(`rowTotal${index}`).value = `Rp ${total.toLocaleString('id-ID')}`;
    calculateGrandTotal();
}

function calculateGrandTotal() {
    let grandTotal = 0;
    
    for (let i = 0; i < productRowIndex; i++) {
        const row = document.getElementById(`productRow${i}`);
        if (row) {
            const quantity = document.querySelector(`input[name="items[${i}][quantity]"]`)?.value || 0;
            const price = document.querySelector(`input[name="items[${i}][unit_price]"]`)?.value || 0;
            grandTotal += quantity * price;
        }
    }
    
    document.getElementById('subtotalDisplay').textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
    document.getElementById('totalDisplay').textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
}

</script>
@endpush
@endsection
