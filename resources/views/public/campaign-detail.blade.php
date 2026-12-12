
@extends('layouts.public')

@section('title', 'Detail Campaign - Vyntara')

@section('content')

<section class="page-banner">
    <div class="container">
        <h1>Detail Campaign</h1>
        <p>Informasi lengkap campaign produk.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="row g-5 align-items-center">

            <div class="col-lg-6">
                <img
                    src="{{ str_starts_with($campaign->gambar, 'images/')
                        ? asset($campaign->gambar)
                        : asset('storage/'.$campaign->gambar) }}"
                    alt="{{ $campaign->nama_produk }}"
                    class="campaign-detail-image"
                    style="width:100%; height:450px; object-fit:cover; border-radius:20px;"
                >
            </div>

            <div class="col-lg-6">

                <span class="badge mb-3"
                      style="background:#eeeaff;color:#6c5ce7;">
                    {{ $campaign->platform }}
                </span>

                <h2 class="fw-bold mb-4">
                    {{ $campaign->nama_produk }}
                </h2>

                <div class="info-card">

                    <div class="d-flex justify-content-between py-3 border-bottom">
                        <span class="text-secondary">ID Campaign</span>
                        <strong>{{ $campaign->id_campaign }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-3 border-bottom">
                        <span class="text-secondary">Nama Produk</span>
                        <strong>{{ $campaign->nama_produk }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-3 border-bottom">
                        <span class="text-secondary">Platform</span>
                        <strong>{{ $campaign->platform }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-3 border-bottom">
                        <span class="text-secondary">Durasi</span>
                        <strong>{{ $campaign->durasi }}</strong>
                    </div>

                    <div class="d-flex justify-content-between py-3">
                        <span class="text-secondary">Biaya Campaign</span>
                        <strong style="color:#6c5ce7;">
                            Rp {{ number_format($campaign->biaya, 0, ',', '.') }}
                        </strong>
                    </div>

                </div>

                <a href="{{ route('public.campaign') }}"
                   class="btn-main mt-4">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Campaign
                </a>

            </div>

        </div>

    </div>
</section>

@endsection
