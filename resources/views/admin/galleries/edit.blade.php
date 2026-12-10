@extends("layouts.admin")

@section("title", "Edit Galeri")

@section("content")
<h3 class="fw-bold text-gold mb-4">Edit Foto Galeri</h3>

<div class="card card-dark p-4">
    <form action="{{ route("admin.galleries.update", $gallery->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method("PUT")

        <div class="mb-3">
            <label class="form-label">Judul Kegiatan</label>
            <input type="text" name="title" value="{{ $gallery->title }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="category" value="{{ $gallery->category }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="caption" rows="2" class="form-control">{{ $gallery->caption }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Saat Ini</label>
            <div class="mb-2">
                @if($gallery->image)
                    @php
                        $rawImg = trim((string) $gallery->image);
                        if (\Illuminate\Support\Str::startsWith($rawImg, ['data:image', 'http://', 'https://'])) {
                            $imgUrl = $rawImg;
                        } else {
                            $imgPath = ltrim($rawImg, '/');
                            if (\Illuminate\Support\Str::startsWith($imgPath, ['uploads/', 'storage/'])) {
                                $imgUrl = asset($imgPath);
                            } elseif (file_exists(public_path('uploads/galleries/' . basename($imgPath)))) {
                                $imgUrl = asset('uploads/galleries/' . basename($imgPath));
                            } else {
                                $imgUrl = asset('storage/' . $imgPath);
                            }
                        }
                    @endphp
                    <img src="{{ $imgUrl }}" alt="{{ $gallery->title }}" width="140" class="rounded">
                @else
                    <span class="text-secondary small">Belum ada foto.</span>
                @endif
            </div>

            <label class="form-label">Ganti Foto (Opsional)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-gold">Update</button>
        <a href="{{ route("admin.galleries.index") }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection