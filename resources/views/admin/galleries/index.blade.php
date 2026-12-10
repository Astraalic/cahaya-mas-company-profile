@extends("layouts.admin")

@section("title","Galeri Kegiatan")

@section("content")
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-gold mb-0">Galeri Kegiatan</h3>
    <a href="{{ route("admin.galleries.create") }}" class="btn btn-gold btn-sm">+ Upload Foto</a>
</div>

<div class="card card-dark p-3">
    <table class="table table-dark-custom align-middle mb-0">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galleries as $g)
                <tr>
                    <td>
                        @if($g->image)
                            @php
                                $rawImg = trim((string) $g->image);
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
                            <img src="{{ $imgUrl }}" width="70" class="rounded" alt="{{ $g->title }}">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $g->title }}</td>
                    <td>{{ $g->category }}</td>
                    <td>{{ $g->caption }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route("admin.galleries.edit", $g->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form action="{{ route("admin.galleries.destroy", $g->id) }}" method="POST" onsubmit="return confirm('Hapus foto?')">
                            @csrf
                            @method("DELETE")
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-secondary">Belum ada foto galeri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection