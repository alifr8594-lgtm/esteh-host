@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Kolom Produk -->
    <div class="col-md-8">
        <!-- Search Bar -->
        <div class="mb-3">
            <input type="text" id="searchProduct" class="form-control form-control-lg" 
                   placeholder="🔍 Cari menu (Es Teh, Kopi, Sirup...)">
        </div>

        <!-- Grid Produk -->
        <div class="row" id="productGrid">
            @forelse($products as $product)
            <div class="col-md-3 mb-3 product-item" data-name="{{ strtolower($product->name) }}">
                <div class="card product-card h-100 bg-warning" 
                     style="cursor: pointer;"
                     onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }})">
                    <div class="card-body text-center">
                        <h3>🥤</h3>
                        <h6 class="card-title">{{ $product->name }}</h6>
                        <p class="card-text">
                            <small>{{ $product->variant ?? '' }}</small><br>
                            <strong>Rp {{ number_format($product->price) }}</strong><br>
                            <span class="badge bg-success">Stok: {{ $product->stock }}</span>
                        </p>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-warning">Belum ada produk</div>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Kolom Keranjang -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5>🛒 Pesanan</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                <div id="cartItems">
                    <p class="text-muted text-center">Belum ada pesanan</p>
                </div>
            </div>
            <div class="card-footer">
                <h4>Total: <span class="text-danger" id="totalPrice">Rp 0</span></h4>
                
                <!-- FORM DIMULAI -->
                <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                    @csrf
                    
                    <!-- PENTING: Input hidden untuk items HARUS di dalam form -->
                    <div id="cartData"></div>
                    
                    <input type="hidden" name="payment_method" id="paymentMethod" value="cash">
                    
                    <div class="mb-2">
                        <label class="form-label">Metode Pembayaran:</label>
                        <select class="form-select" id="paymentSelect" onchange="updatePayment()">
                            <option value="cash">💵 Cash</option>
                            <option value="qris">📱 QRIS</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100 btn-lg" id="btnBayar" disabled>
                        💳 BAYAR
                    </button>
                </form>
                <!-- FORM SELESAI -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
let cart = [];

// Tambah ke keranjang
function addToCart(productId, productName, price) {
    console.log('=== ADD TO CART ===');
    console.log('Product ID:', productId);
    console.log('Product Name:', productName);
    console.log('Price:', price);
    
    const existingItem = cart.find(item => item.product_id === productId);
    
    if (existingItem) {
        existingItem.quantity++;
        existingItem.subtotal = existingItem.quantity * price;
    } else {
        cart.push({
            product_id: productId,
            name: productName,
            price: price,
            quantity: 1,
            subtotal: price
        });
    }
    
    console.log('Cart after add:', cart);
    updateCart();
}

// Update tampilan keranjang
function updateCart() {
    console.log('=== UPDATE CART ===');
    console.log('Current cart:', cart);
    
    const cartItems = document.getElementById('cartItems');
    const totalPrice = document.getElementById('totalPrice');
    const btnBayar = document.getElementById('btnBayar');
    const cartData = document.getElementById('cartData');
    
    if (cart.length === 0) {
        cartItems.innerHTML = '<p class="text-muted text-center">Belum ada pesanan</p>';
        totalPrice.textContent = 'Rp 0';
        btnBayar.disabled = true;
        if (cartData) cartData.innerHTML = '';
        return;
    }
    
    let html = '';
    let total = 0;
    
    cart.forEach((item, index) => {
        total += item.subtotal;
        html += `
            <div class="cart-item" style="border-bottom: 1px solid #ddd; padding: 10px 0;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${item.name}</strong><br>
                        <small>Rp ${item.price.toLocaleString()} x ${item.quantity}</small>
                    </div>
                    <div class="text-end">
                        <div class="mb-1">Rp ${item.subtotal.toLocaleString()}</div>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">
                            ✕ Hapus
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    cartItems.innerHTML = html;
    totalPrice.textContent = 'Rp ' + total.toLocaleString();
    btnBayar.disabled = false;
    
    // PENTING: Buat input hidden untuk form submission
    if (cartData) {
        let inputs = '';
        cart.forEach((item, index) => {
            inputs += `<input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">`;
            inputs += `<input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">`;
            inputs += `<input type="hidden" name="items[${index}][price]" value="${item.price}">`;
            inputs += `<input type="hidden" name="items[${index}][subtotal]" value="${item.subtotal}">`;
        });
        cartData.innerHTML = inputs;
        console.log('Generated inputs:', inputs);
    }
}

// Hapus dari keranjang
function removeFromCart(index) {
    console.log('Remove from cart index:', index);
    cart.splice(index, 1);
    updateCart();
}

// Update payment method
function updatePayment() {
    const select = document.getElementById('paymentSelect');
    const hidden = document.getElementById('paymentMethod');
    if (select && hidden) {
        hidden.value = select.value;
        console.log('Payment method updated to:', hidden.value);
    }
}

// Search produk
const searchInput = document.getElementById('searchProduct');
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchValue = e.target.value.toLowerCase();
        const products = document.querySelectorAll('.product-item');
        
        products.forEach(product => {
            const productName = product.getAttribute('data-name');
            if (productName && productName.includes(searchValue)) {
                product.style.display = 'block';
            } else {
                product.style.display = 'none';
            }
        });
    });
}

// Form submission - VALIDASI SEBELUM SUBMIT
const orderForm = document.getElementById('orderForm');
if (orderForm) {
    orderForm.addEventListener('submit', function(e) {
        console.log('=== FORM SUBMIT ===');
        console.log('Cart:', cart);
        console.log('Cart length:', cart.length);
        console.log('Payment method:', document.getElementById('paymentMethod').value);
        
        // Validasi client-side
        if (cart.length === 0) {
            e.preventDefault();
            alert('⚠️ Keranjang masih kosong! Silakan pilih produk terlebih dahulu.');
            return false;
        }
        
        // Tampilkan loading
        const btn = document.getElementById('btnBayar');
        const originalText = btn.innerHTML;
        btn.innerHTML = '⏳ Memproses...';
        btn.disabled = true;
        
        // Log semua form data yang akan dikirim
        const formData = new FormData(this);
        console.log('=== FORM DATA ===');
        for (let [key, value] of formData.entries()) {
            console.log(key, ':', value);
        }
    });
}

// Debug: Log saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded. Cart:', cart);
    console.log('Form element:', document.getElementById('orderForm'));
    console.log('CartData element:', document.getElementById('cartData'));
});
</script>
@endsection