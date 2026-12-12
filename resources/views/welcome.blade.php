
@extends('layouts.public')

@section('title', 'Beranda - Vyntara')

@section('content')

<section class="py-5" style="background:linear-gradient(120deg,#f0efff,#e9f4ff); min-height:75vh; display:flex; align-items:center;">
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
                    Vyntara merupakan sistem pengelolaan campaign iklan
                    yang membantu pencatatan produk, platform promosi,
                    durasi, dan biaya iklan secara praktis.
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
                        <h5 class="fw-bold">Vyntara Management</h5>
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

@endsection
