@extends("layouts.public")

@section("title", "Produk & Layanan")

@section("content")
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-gold">Produk & Pilar Bisnis</h2>
        <p class="text-secondary">Solusi unggulan dari berbagai sektor strategis PT Cahaya Mas</p>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-4">
                <div class="card card-dark h-100">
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
                        <img src="{{ $imgUrl }}" class="img-cover" alt="{{ $product->name }}">
                    @else
                        <div class="img-cover bg-dark d-flex align-items-center justify-content-center text-secondary">
                            <span>{{ $product->category }}</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-gold align-self-start mb-2">{{ $product->category }}</span>
                        <h5 class="card-title text-white">{{ $product->name }}</h5>
                        <p class="card-text text-secondary small flex-grow-1">{{ $product->description }}</p>
                        <div class="pt-2 border-top border-secondary border-opacity-25">
                            <span class="fw-bold text-gold">Rp {{ number_format($product->price, 0, ",", ".") }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-secondary">Belum ada data produk.</p>
        @endforelse
    </div>
</div>
@endsection