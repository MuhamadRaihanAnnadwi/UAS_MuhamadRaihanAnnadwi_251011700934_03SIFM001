
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2"
           href="{{ route('beranda') }}">

            <span class="brand-logo">
                <i class="bi bi-megaphone-fill"></i>
            </span>

            <span>VYNTARA.</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                       href="{{ route('beranda') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.tentang') ? 'active' : '' }}"
                       href="{{ route('public.tentang') }}">
                        Tentang
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.campaign*') ? 'active' : '' }}"
                       href="{{ route('public.campaign') }}">
                        Campaign
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('public.layanan') ? 'active' : '' }}"
                       href="{{ route('public.layanan') }}">
                        Layanan
                    </a>
                </li>

                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a href="{{ route('login') }}" class="btn-login">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Login Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<style>
    .brand-logo {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #6c5ce7;
        color: white;
        border-radius: 10px;
        font-size: 19px;
    }

    .navbar-brand {
        font-size: 23px;
        font-weight: bold;
        letter-spacing: 2px;
        color: #17172f;
    }

    .navbar-brand:hover {
        color: #6c5ce7;
    }
</style>
