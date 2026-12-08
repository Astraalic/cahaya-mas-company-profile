@extends("layouts.public")

@section("title", "Berita & Siaran Pers")

@section("content")
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-gold">Berita & Siaran Pers</h2>
        <p class="text-secondary">Informasi terkini seputar kegiatan dan pencapaian korporasi</p>
    </div>

    <div class="row g-4">
        @forelse($articles as $article)
            <div class="col-md-6">
                <div class="card card-dark h-100">
                    @if($article->image)
                        @php
                            $imgPath = ltrim((string) $article->image, '/');
                            if (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])) {
                                $imgUrl = $imgPath;
                            } elseif (\Illuminate\Support\Str::startsWith($imgPath, 'storage/')) {
                                $imgUrl = asset($imgPath);
                            } else {
                                $imgUrl = asset('storage/' . $imgPath);
                            }
                        @endphp
                        <img src="{{ $imgUrl }}" class="img-cover" alt="{{ $article->title }}">
                    @endif

                    <div class="card-body">
                        <div class="small text-gold mb-1">Oleh {{ $article->author }} • {{ $article->created_at->format("d M Y") }}</div>
                        <h5 class="card-title text-white">{{ $article->title }}</h5>
                        <p class="card-text text-secondary small mb-0" style="white-space:pre-line">{{ $article->content }}</p>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center text-secondary">Belum ada artikel berita.</p>
        @endforelse
    </div>
</div>
@endsection