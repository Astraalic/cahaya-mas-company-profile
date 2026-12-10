@extends("layouts.public")

@section("title", "Galeri Kegiatan")

@section("content")
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-gold">Galeri Kegiatan</h2>
        <p class="text-secondary">Dokumentasi operasional dan fasilitas PT Cahaya Mas</p>
    </div>

    <div class="row g-4">
        @forelse($galleries as $gallery)
            <div class="col-md-4">
                <div class="card card-dark h-100">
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
                    <img src="{{ $imgUrl }}" class="img-cover" alt="{{ $gallery->title }}">

                    <div class="card-body">
                        <span class="badge badge-gold mb-2">{{ $gallery->category }}</span>
                        <h6 class="text-white mb-1">{{ $gallery->title }}</h6>
                        <p class="text-secondary small mb-0">{{ $gallery->caption }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-secondary">Belum ada foto galeri (dapat ditambahkan melalui Dashboard Admin).</p>
        @endforelse
    </div>
</div>
@endsection