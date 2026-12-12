
@extends('layouts.public')

@section('title', 'Campaign - Vyntara')

@section('content')

<section class="page-banner">
    <div class="container">
        <h1>Campaign Kami</h1>
        <p>Jelajahi produk dan informasi campaign yang tersedia.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h2 class="section-title mb-1">Daftar Campaign</h2>
                <p class="text-secondary mb-0">
                    Pilih campaign untuk melihat informasi lebih lengkap.
                </p>
            </div>

            <span class="badge rounded-pill p-2"
                  style="background:#eeeaff;color:#6c5ce7;">
                {{ $campaigns->count() }} Campaign
            </span>
        </div>

        <div class="row g-4">

            @forelse($campaigns as $campaign)

                <div class="col-sm-6 col-lg-4">

                    <div class="campaign-card h-100">

                        <a href="{{ route('public.campaign.detail', $campaign->id_campaign) }}">
                            <img
                                src="{{ str_starts_with($campaign->gambar, 'images/')
                                    ? asset($campaign->gambar)
                                    : asset('storage/'.$campaign->gambar) }}"
                                class="campaign-image"
                                alt="{{ $campaign->nama_produk }}">
                        </a>

                        <div class="campaign-content">

                            <span class="badge mb-2"
                                  style="background:#eeeaff;color:#6c5ce7;">
                                {{ $campaign->platform }}
                            </span>

                            <h5>{{ $campaign->nama_produk }}</h5>

                            <p class="text-secondary small mb-3">
                                <i class="bi bi-calendar"></i>
                                {{ $campaign->durasi }}
                            </p>

                            <a href="{{ route('public.campaign.detail', $campaign->id_campaign) }}"
                               class="btn-main w-100 text-center">
                                Lihat Detail
                                <i class="bi bi-arrow-right"></i>
                            </a>

                        </div>
                    </div>

                </div>

            @empty

                <div class="col-12">
                    <div class="text-center p-5 rounded-4"
                         style="background:#f7f6ff;">
                        <i class="bi bi-images"
                           style="font-size:55px;color:#6c5ce7;"></i>

                        <h4 class="fw-bold mt-3">Belum Ada Campaign</h4>

                        <p class="text-secondary mb-0">
                            Campaign yang ditambahkan melalui Dashboard
                            akan ditampilkan di halaman ini.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>
</section>

@endsection
