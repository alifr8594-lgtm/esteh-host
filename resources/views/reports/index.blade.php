@extends('layouts.app')

@section('content')
<h2>📊 Laporan Penjualan</h2>

<!-- Filter Periode -->
<div class="mb-4">
    <form method="GET" class="row g-3">
        <div class="col-auto">
            <select name="period" class="form-select" onchange="this.form.submit()">
                <option value="daily" {{ $period == 'daily' ? 'selected' : '' }}>Hari Ini</option>
                <option value="weekly" {{ $period == 'weekly' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="monthly" {{ $period == 'monthly' ? 'selected' : '' }}>Bulan Ini</option>
            </select>
        </div>
    </form>
</div>

<!-- Ringkasan -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Total Penjualan</h5>
                <h3>Rp {{ number_format($totalSales) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Cash</h5>
                <h3>Rp {{ number_format($cashSales) }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5>QRIS</h5>
                <h3>Rp {{ number_format($qrisSales) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Transaksi -->
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>No. Pesanan</th>
            <th>Waktu</th>
            <th>Items</th>
            <th>Total</th>
            <th>Pembayaran</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $index => $order)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $order->order_number }}</td>
            <td>{{ $order->created_at->format('d/m/y H:i') }}</td>
            <td>
                @foreach($order->items as $item)
                    {{ $item->product->name }} ({{ $item->quantity }}x)<br>
                @endforeach
            </td>
            <td>Rp {{ number_format($order->total_price) }}</td>
            <td>
                <span class="badge {{ $order->payment_method == 'cash' ? 'bg-success' : 'bg-info' }}">
                    {{ strtoupper($order->payment_method) }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

@section('scripts')
<script>
// Fungsi untuk update waktu real-time
function updateRealTime() {
    const elements = document.querySelectorAll('.realtime');
    const now = new Date();
    
    elements.forEach(element => {
        const dateTime = new Date(element.getAttribute('data-time'));
        const diffMs = now - dateTime; // selisih dalam milidetik
        const diffSeconds = Math.floor(diffMs / 1000);
        const diffMinutes = Math.floor(diffSeconds / 60);
        const diffHours = Math.floor(diffMinutes / 60);
        const diffDays = Math.floor(diffHours / 24);
        
        let timeText = '';
        
        // Format relative time
        if (diffSeconds < 60) {
            timeText = 'Baru saja';
        } else if (diffMinutes < 60) {
            timeText = `${diffMinutes} menit yang lalu`;
        } else if (diffHours < 24) {
            timeText = `${diffHours} jam yang lalu`;
        } else if (diffDays < 7) {
            timeText = `${diffDays} hari yang lalu`;
        } else {
            // Tampilkan tanggal lengkap jika sudah lama
            const day = String(dateTime.getDate()).padStart(2, '0');
            const month = String(dateTime.getMonth() + 1).padStart(2, '0');
            const year = dateTime.getFullYear();
            const hours = String(dateTime.getHours()).padStart(2, '0');
            const minutes = String(dateTime.getMinutes()).padStart(2, '0');
            timeText = `${day}/${month}/${year} ${hours}:${minutes}`;
        }
        
        element.textContent = timeText;
    });
}

// Update setiap detik
setInterval(updateRealTime, 1000);

// Update pertama kali saat halaman dimuat
document.addEventListener('DOMContentLoaded', updateRealTime);
</script>
@endsection