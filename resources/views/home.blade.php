@extends("layouts.public")

@section("title", "Beranda")

@section("content")
<section class="py-5 text-center" style="background:linear-gradient(135deg,#161a23 0%,#0b0d11 100%);border-bottom:1px solid rgba(212,175,55,.2)">
    <div class="container py-5">
        <span class="badge badge-gold px-3 py-2 mb-3">OFFICIAL CORPORATE PROFILE</span>
        <h1 class="display-4 fw-bold text-white mb-3">{{ $profile->company_name ?? "PT Cahaya Mas Tbk" }}</h1>
        <p class="lead text-gold mb-4">{{ $profile->tagline ?? "Menerangi Masa Depan, Membangun Negeri Secara Berkelanjutan" }}</p>
        <p class="text-secondary mx-auto mb-4" style="max-width:720px">{{ $profile->about ?? "" }}</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route("public.produk") }}" class="btn btn-gold px-4 py-2">Jelajahi Unit Bisnis</a>
            <a href="{{ route("public.profil") }}" class="btn btn-outline-light px-4 py-2">Profil Perusahaan</a>
        </div>
    </div>
</section>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-gold mb-0">Unit Bisnis Unggulan</h3>
        <a href="{{ route("public.produk") }}" class="text-gold text-decoration-none small">Lihat Semua &rarr;</a>
    </div>

    <div class="row g-4 mb-5">
        @foreach($products as $product)
            <div class="col-md-4">
                <div class="card card-dark h-100">
                    @if($product->image)
                        @php
                            $rawProductImg = trim((string) $product->image);
                            if (\Illuminate\Support\Str::startsWith($rawProductImg, ['data:image', 'http://', 'https://'])) {
                                $imgUrl = $rawProductImg;
                            } else {
                                $imgPath = ltrim($rawProductImg, '/');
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
                    @endif

                    <div class="card-body d-flex flex-column">
                        <span class="badge badge-gold align-self-start mb-2">{{ $product->category }}</span>
                        <h5 class="text-white">{{ $product->name }}</h5>
                        <p class="text-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($product->description, 100) }}</p>
                        <div class="fw-bold text-gold">Rp {{ number_format($product->price, 0, ",", ".") }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-gold mb-0">Berita Terbaru</h3>
        <a href="{{ route("public.berita") }}" class="text-gold text-decoration-none small">Semua Berita &rarr;</a>
    </div>

    <div class="row g-4">
        @foreach($articles as $article)
            <div class="col-md-6">
                <div class="card card-dark h-100">
                    @if($article->image)
                        @php
                            $rawArticleImg = trim((string) $article->image);
                            if (\Illuminate\Support\Str::startsWith($rawArticleImg, ['data:image', 'http://', 'https://'])) {
                                $articleImgUrl = $rawArticleImg;
                            } else {
                                $articleImgPath = ltrim($rawArticleImg, '/');
                                if (\Illuminate\Support\Str::startsWith($articleImgPath, ['uploads/', 'storage/'])) {
                                    $articleImgUrl = asset($articleImgPath);
                                } elseif (file_exists(public_path('uploads/articles/' . basename($articleImgPath)))) {
                                    $articleImgUrl = asset('uploads/articles/' . basename($articleImgPath));
                                } else {
                                    $articleImgUrl = asset('storage/' . $articleImgPath);
                                }
                            }
                        @endphp
                        <img src="{{ $articleImgUrl }}" class="img-cover" alt="{{ $article->title }}">
                    @endif

                    <div class="card-body">
                        <div class="small text-gold mb-1">{{ $article->author }} • {{ $article->created_at->format("d M Y") }}</div>
                        <h5 class="text-white">{{ $article->title }}</h5>
                        <p class="text-secondary small mb-0">{{ \Illuminate\Support\Str::limit($article->content, 140) }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection