@extends("layouts.admin")

@section("title", "Edit Produk")

@section("content")
<h3 class="fw-bold text-gold mb-4">Edit Produk & Layanan</h3>

<div class="card card-dark p-4">
    <form action="{{ route("admin.products.update", $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method("PUT")

        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="name" value="{{ $product->name }}" class="form-control" required>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label">Kategori</label>
                <input type="text" name="category" value="{{ $product->category }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="price" value="{{ $product->price }}" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="description" rows="3" class="form-control">{{ $product->description }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Gambar Saat Ini</label>
            <div class="mb-2">
                @if($product->image)
                    @php
                        $rawImg = trim((string) $product->image);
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
                    <img src="{{ $imgUrl }}" alt="{{ $product->name }}" width="140" class="rounded">
                @else
                    <span class="text-secondary small">Belum ada gambar.</span>
                @endif
            </div>

            <label class="form-label">Gambar Baru (Opsional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-gold">Update</button>
        <a href="{{ route("admin.products.index") }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection