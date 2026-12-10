@extends("layouts.admin")

@section("title", "Produk & Layanan")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-gold mb-0">Produk & Layanan</h3>
    <div class="d-flex gap-2">
        <a href="{{ route("admin.products.pdf") }}" target="_blank" class="btn btn-outline-warning btn-sm">Export PDF</a>
        <a href="{{ route("admin.products.create") }}" class="btn btn-gold btn-sm">+ Tambah Produk</a>
    </div>
</div>

<div class="card card-dark p-3">
    <table class="table table-dark-custom align-middle mb-0">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $item)
                <tr>
                    <td>
                        @if($item->image)
                            @php
                                $rawImg = trim((string) $item->image);
                                if (\Illuminate\Support\Str::startsWith($rawImg, ['data:image', 'http://', 'https://'])) {
                                    $imgUrl = $rawImg;
                                } else {
                                    $imgPath = ltrim($rawImg, '/');
                                    if (\Illuminate\Support\Str::startsWith($imgPath, ['uploads/', 'storage/'])) {
                                        $imgUrl = asset($imgPath);
                                    } elseif (file_exists(public_path('uploads/products/' . basename($imgPath)))) {
                                        $imgUrl = asset('uploads/products/' . basename($imgPath));
                                    } else {
                                        $imgUrl = asset('storage/' . $imgPath);
                                    }
                                }
                            @endphp
                            <img src="{{ $imgUrl }}" width="60" class="rounded" alt="{{ $item->name }}">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category }}</td>
                    <td>Rp {{ number_format($item->price, 0, ",", ".") }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route("admin.products.edit", $item->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form action="{{ route("admin.products.destroy", $item->id) }}" method="POST" onsubmit="return confirm('Hapus produk?')">
                            @csrf
                            @method("DELETE")
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-secondary">Belum ada produk.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection