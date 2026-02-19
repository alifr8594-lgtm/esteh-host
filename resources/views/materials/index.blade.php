@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>📦 Manajemen Bahan Produk</h2>
    <div>
        <a href="{{ route('materials.low-stock') }}" class="btn btn-warning me-2">
            ⚠️ Stok Rendah
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMaterialModal">
            + Tambah Bahan
        </button>
    </div>
</div>

@if($materials->where('stock', '<=', \App\Models\Material::first()->min_stock ?? 0)->count() > 0)
<div class="alert alert-warning">
    <strong>⚠️ Peringatan:</strong> Ada {{ $materials->where('stock', '<=', \App\Models\Material::first()->min_stock ?? 0)->count() }} bahan dengan stok rendah!
</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Bahan</th>
            <th>Satuan</th>
            <th>Stok</th>
            <th>Stok Min</th>
            <th>Harga/Unit</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($materials as $index => $material)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $material->name }}</td>
            <td>{{ $material->unit }}</td>
            <td>
                <strong>{{ $material->stock }}</strong> {{ $material->unit }}
            </td>
            <td>{{ $material->min_stock }}</td>
            <td>Rp {{ number_format($material->price_per_unit) }}</td>
            <td>
                @if($material->isLowStock())
                    <span class="badge bg-danger">Stok Rendah</span>
                @else
                    <span class="badge bg-success">Aman</span>
                @endif
            </td>
            <td>
                <button class="btn btn-sm btn-success" onclick="restock({{ $material->id }}, '{{ $material->name }}')">
                    ➕ Restock
                </button>
                <button class="btn btn-sm btn-warning" onclick="useMaterial({{ $material->id }}, '{{ $material->name }}', {{ $material->stock }})">
                    ➖ Pakai
                </button>
                <button class="btn btn-sm btn-info" onclick="editMaterial({{ $material->id }})">
                    ✏️ Edit
                </button>
                <form action="{{ route('materials.destroy', $material->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">🗑️ Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Modal Tambah Bahan -->
<div class="modal fade" id="addMaterialModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('materials.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Bahan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Bahan</label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Es Batu, Gula, Teh">
                    </div>
                    <div class="mb-3">
                        <label>Satuan</label>
                        <select name="unit" class="form-select" required>
                            <option value="kg">Kilogram (kg)</option>
                            <option value="gram">Gram</option>
                            <option value="liter">Liter</option>
                            <option value="ml">Mililiter (ml)</option>
                            <option value="pcs">Pcs/Buah</option>
                            <option value="pack">Pack/Kemasan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Stok Awal</label>
                        <input type="number" name="stock" class="form-control" required min="0">
                    </div>
                    <div class="mb-3">
                        <label>Stok Minimum</label>
                        <input type="number" name="min_stock" class="form-control" required min="0" placeholder="Alert jika stok mencapai ini">
                    </div>
                    <div class="mb-3">
                        <label>Harga per Unit</label>
                        <input type="number" name="price_per_unit" class="form-control" required min="0">
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function restock(id, name) {
    const quantity = prompt(`Masukkan jumlah ${name} yang ditambahkan:`);
    if (quantity && quantity > 0) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/materials/${id}/restock`;
        form.innerHTML = `
            @csrf
            <input type="hidden" name="quantity" value="${quantity}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function useMaterial(id, name, maxStock) {
    const quantity = prompt(`Masukkan jumlah ${name} yang digunakan (max: ${maxStock}):`);
    if (quantity && quantity > 0 && quantity <= maxStock) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/materials/${id}/use`;
        form.innerHTML = `
            @csrf
            <input type="hidden" name="quantity" value="${quantity}">
        `;
        document.body.appendChild(form);
        form.submit();
    } else if (quantity > maxStock) {
        alert('Jumlah melebihi stok tersedia!');
    }
}

function editMaterial(id) {
    // Implementasi edit bisa ditambahkan sesuai kebutuhan
    alert('Fitur edit material - silakan implementasikan sesuai kebutuhan');
}
</script>
@endsection