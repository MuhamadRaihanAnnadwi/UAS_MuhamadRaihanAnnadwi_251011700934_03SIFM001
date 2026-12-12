
@extends('layouts.public')

@section('title', 'Beranda - Vyntara')

@section('content')

<section class="py-5" style="background:linear-gradient(120deg,#f0efff,#e9f4ff);">
    <div class="container py-5">
        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <span class="badge rounded-pill mb-3 p-2"
                      style="background:#e3dfff;color:#5948ca;">
                    DIGITAL CAMPAIGN MANAGEMENT
                </span>

                <h1 class="fw-bold mb-4" style="font-size:48px;color:#17172f;">
                    Kelola Campaign Iklan dengan
                    <span style="color:#6c5ce7;">Lebih Mudah.</span>
                </h1>

                <p class="text-secondary mb-4" style="line-height:1.8;">
                    Vyntara membantu Anda mengelola data campaign iklan
                    secara praktis, mulai dari pencatatan produk,
                    platform promosi, durasi, hingga biaya iklan.
                </p>

                <a href="{{ route('public.campaign') }}" class="btn-main">
                    Lihat Campaign <i class="bi bi-arrow-right"></i>
                </a>

                <a href="{{ route('login') }}"
                   class="btn btn-outline-dark ms-2 p-2 px-3">
                    Login Admin
                </a>
            </div>

            <div class="col-lg-6">
                <div class="bg-white p-4 rounded-4 shadow">
                    <div class="d-flex justify-content-between mb-4">
                        <h5 class="fw-bold">Campaign Overview</h5>
                        <span class="badge text-bg-success">Active</span>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:#f7f6ff;">
                                <i class="bi bi-megaphone fs-3"
                                   style="color:#6c5ce7;"></i>
                                <p class="text-secondary mt-3 mb-1">Manajemen</p>
                                <h4 class="fw-bold">Campaign</h4>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="p-3 rounded-3" style="background:#f7f6ff;">
                                <i class="bi bi-bar-chart fs-3"
                                   style="color:#6c5ce7;"></i>
                                <p class="text-secondary mt-3 mb-1">Pengelolaan</p>
                                <h4 class="fw-bold">Data Iklan</h4>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded-3" style="background:#f7f6ff;">
                        <i class="bi bi-shield-check text-success"></i>
                        Sistem pengelolaan campaign yang praktis.
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- INFORMASI VYNTARA -->
<section class="section">
    <div class="container text-center">
        <h2 class="section-title">Selamat Datang di Vyntara</h2>
        <p class="text-secondary mb-5">
            Solusi sederhana untuk mengelola informasi campaign iklan.
        </p>

        <div class="row g-4 text-start">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon"><i class="bi bi-database"></i></div>
                    <h5 class="fw-bold">Manajemen Data</h5>
                    <p class="text-secondary mb-0">
                        Kelola informasi campaign dalam satu sistem.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon"><i class="bi bi-image"></i></div>
                    <h5 class="fw-bold">Galeri Campaign</h5>
                    <p class="text-secondary mb-0">
                        Lihat foto dan informasi produk campaign.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon"><i class="bi bi-file-earmark-pdf"></i></div>
                    <h5 class="fw-bold">Laporan PDF</h5>
                    <p class="text-secondary mb-0">
                        Cetak laporan data campaign dengan mudah.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CAMPAIGN TERBARU -->
<section class="section" style="background:#f8f7ff;">
    <div class="container">

        <div class="text-center mb-5">
            <span class="badge rounded-pill p-2 mb-2"
                  style="background:#eeeaff;color:#6c5ce7;">
                OUR CAMPAIGN
            </span>

            <h2 class="section-title">Campaign Terbaru</h2>

            <p class="text-secondary">
                Berikut beberapa campaign yang tersedia di Vyntara.
            </p>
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

                <div class="col-12 text-center">
                    <div class="p-5 rounded-4 bg-white">
                        <i class="bi bi-images"
                           style="font-size:50px;color:#6c5ce7;"></i>

                        <h4 class="fw-bold mt-3">Belum Ada Campaign</h4>

                        <p class="text-secondary mb-0">
                            Campaign terbaru akan muncul di sini
                            setelah ditambahkan oleh admin.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

        @if($campaigns->count() > 0)
            <div class="text-center mt-5">
                <a href="{{ route('public.campaign') }}" class="btn-main">
                    Lihat Semua Campaign
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        @endif

    </div>
</section>

@endsection
