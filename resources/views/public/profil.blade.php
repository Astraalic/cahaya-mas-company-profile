@extends("layouts.public")

@section("title", "Profil Perusahaan")

@section("content")
<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-gold">Profil {{ $profile->company_name ?? "PT Cahaya Mas" }}</h2>
        <p class="text-secondary">{{ $profile->tagline ?? "" }}</p>
    </div>

    <div class="card card-dark p-4 mb-4">
        <h4 class="text-gold mb-3">Tentang Perusahaan</h4>
        <p class="text-light mb-0" style="line-height:1.8">{{ $profile->about ?? "-" }}</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card card-dark h-100 p-4">
                <h4 class="text-gold mb-3">Visi</h4>
                <p class="text-light mb-0">{{ $profile->vision ?? "-" }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-dark h-100 p-4">
                <h4 class="text-gold mb-3">Misi</h4>
                <p class="text-light mb-0" style="white-space:pre-line">{{ $profile->mission ?? "-" }}</p>
            </div>
        </div>
    </div>

    <div class="card card-dark p-4">
        <h5 class="text-gold mb-3">Kantor Pusat & Kontak</h5>
        <p class="mb-1"><strong>Alamat:</strong> {{ $profile->address ?? "-" }}</p>
        <p class="mb-1"><strong>Email:</strong> {{ $profile->email ?? "-" }}</p>
        <p class="mb-0"><strong>Telepon:</strong> {{ $profile->phone ?? "-" }}</p>
    </div>
</div>
@endsection