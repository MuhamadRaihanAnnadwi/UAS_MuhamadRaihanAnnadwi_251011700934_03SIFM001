
@extends('layouts.public')

@section('title', 'Layanan - Vyntara')

@section('content')

<section class="page-banner">
    <div class="container">
        <h1>Layanan Vyntara</h1>
        <p>Fitur yang tersedia untuk membantu pengelolaan campaign iklan.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-database"></i>
                    </div>
                    <h5 class="fw-bold">Manajemen Campaign</h5>
                    <p class="text-secondary">
                        Mengelola data campaign mulai dari menambah,
                        melihat, mengubah, hingga menghapus data.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-image"></i>
                    </div>
                    <h5 class="fw-bold">Upload Gambar</h5>
                    <p class="text-secondary">
                        Menambahkan gambar produk untuk melengkapi
                        informasi campaign iklan.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h5 class="fw-bold">Pencarian Data</h5>
                    <p class="text-secondary">
                        Memudahkan pencarian dan pengaturan tampilan
                        data campaign.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </div>
                    <h5 class="fw-bold">Export PDF</h5>
                    <p class="text-secondary">
                        Mengunduh laporan campaign dalam format PDF
                        beserta gambar produk.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5 class="fw-bold">Login Admin</h5>
                    <p class="text-secondary">
                        Mengamankan halaman pengelolaan data melalui
                        proses autentikasi admin.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="bi bi-phone"></i>
                    </div>
                    <h5 class="fw-bold">Tampilan Responsif</h5>
                    <p class="text-secondary">
                        Website dapat digunakan melalui komputer
                        maupun perangkat mobile.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
