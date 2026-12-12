
@extends('layouts.public')

@section('title', 'Tentang Kami - Vyntara')

@section('content')

<section class="page-banner">
    <div class="container">
        <h1>Tentang Vyntara</h1>
        <p>Mengenal lebih dekat platform pengelolaan campaign iklan kami.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="row align-items-center g-5">

            <div class="col-lg-6">
                <div class="p-5 rounded-4" style="background:#f0efff;">
                    <i class="bi bi-megaphone-fill"
                       style="font-size:100px;color:#6c5ce7;"></i>
                    <h3 class="fw-bold mt-3">VYNTARA.</h3>
                    <p class="text-secondary mb-0">
                        Digital Campaign Management
                    </p>
                </div>
            </div>

            <div class="col-lg-6">
                <h2 class="section-title">Siapa Kami?</h2>

                <p class="text-secondary" style="line-height:1.9;">
                    Vyntara merupakan platform pengelolaan data campaign
                    iklan yang dirancang untuk membantu pencatatan dan
                    pengelolaan aktivitas promosi secara lebih terstruktur.
                </p>

                <p class="text-secondary" style="line-height:1.9;">
                    Melalui Vyntara, pengguna dapat menyimpan informasi
                    produk, gambar, platform iklan, durasi campaign,
                    serta biaya promosi dalam satu sistem.
                </p>

                <h4 class="fw-bold mt-4">Tujuan Kami</h4>

                <p class="text-secondary" style="line-height:1.9;">
                    Menyediakan sistem yang sederhana dan mudah digunakan
                    untuk membantu pengelolaan data campaign iklan.
                </p>
            </div>

        </div>

    </div>
</section>

@endsection
