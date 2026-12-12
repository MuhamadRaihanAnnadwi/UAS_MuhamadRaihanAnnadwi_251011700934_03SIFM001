
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Vyntara')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            color: #25243a;
            background: #fff;
        }

        .navbar {
            padding: 18px 0;
            background: white;
            box-shadow: 0 2px 15px rgba(0,0,0,0.04);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #17172f;
        }

        .navbar-brand:hover {
            color: #6c5ce7;
        }

        .nav-link {
            color: #555 !important;
            font-weight: 500;
            margin: 0 8px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #6c5ce7 !important;
        }

        .btn-login,
        .btn-main {
            display: inline-block;
            background: #6c5ce7;
            color: white;
            padding: 11px 21px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: none;
        }

        .btn-login:hover,
        .btn-main:hover {
            background: #5848ce;
            color: white;
        }

        .page-banner {
            background: linear-gradient(120deg, #f0efff, #e9f4ff);
            padding: 65px 0;
            text-align: center;
        }

        .page-banner h1 {
            font-weight: 800;
            color: #17172f;
            margin-bottom: 12px;
        }

        .page-banner p {
            color: #686879;
            margin-bottom: 0;
        }

        .section {
            padding: 70px 0;
        }

        .section-title {
            font-weight: bold;
            color: #17172f;
            margin-bottom: 15px;
        }

        .info-card {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            height: 100%;
            box-shadow: 0 5px 25px rgba(0,0,0,0.05);
        }

        .info-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eeeaff;
            color: #6c5ce7;
            border-radius: 13px;
            font-size: 24px;
            margin-bottom: 18px;
        }

        .campaign-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 22px rgba(0,0,0,0.07);
            transition: 0.2s;
        }

        .campaign-card:hover {
            transform: translateY(-5px);
        }

        .campaign-image {
            width: 100%;
            height: 230px;
            object-fit: cover;
            display: block;
        }

        .campaign-content {
            padding: 20px;
        }

        .campaign-content h5 {
            font-weight: bold;
            color: #17172f;
        }

        .campaign-detail-image {
            width: 100%;
            max-height: 430px;
            object-fit: contain;
            background: #f4f5fa;
            border-radius: 15px;
            padding: 10px;
        }

        .footer {
            background: #111125;
            color: #b9b9d0;
            padding: 28px 0;
            text-align: center;
            font-size: 13px;
        }

        @media(max-width: 768px) {
            .page-banner {
                padding: 45px 15px;
            }

            .section {
                padding: 50px 0;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    @include('public.navbar')

    @yield('content')

    <footer class="footer">
        <div class="container">
            © 2026 Vyntara. All Rights Reserved.
            <br>
            Digital Campaign Management
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>
</html>
