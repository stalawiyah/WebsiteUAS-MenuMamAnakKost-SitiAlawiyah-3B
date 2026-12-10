
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menu Mam Anak Kost</title>

    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <style>
        .navbar-pengunjung {
            background-color: #FFFFFF;
            padding: 16px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(81, 59, 46, 0.08);
            margin-bottom: 25px;
        }

        .navbar-brand-pengunjung {
            color: #A85F3B;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar-menu-pengunjung a {
            color: #513B2E;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 600;
        }

        .navbar-menu-pengunjung a:hover {
            color: #A85F3B;
        }
    </style>
</head>

<body style="background-color: #FFF9F2;">

    <nav class="navbar-pengunjung">

        <a href="{{ route('katalog.index') }}" class="navbar-brand-pengunjung">
            Menu Mam Anak Kost
        </a>

        <div class="navbar-menu-pengunjung">
            <a href="{{ route('katalog.index') }}">
                <i class="fas fa-store"></i> Katalog
            </a>
            
        @php
            $jumlahKeranjang = collect(session('keranjang', []))->sum('jumlah');
        @endphp

        <a href="{{ route('keranjang.index') }}">
            <i class="fas fa-shopping-cart"></i>
            Keranjang

            <span style="
                background-color: #A85F3B;
                color: white;
                padding: 3px 8px;
                border-radius: 12px;
                font-size: 12px;
            ">
                {{ $jumlahKeranjang }}
            </span>
            </a>
            @auth
        <a href="{{ route('profile.edit') }}">
            <i class="fas fa-user"></i> Profil
        </a>
    @endauth
        <form method="POST" action="{{ route('logout') }}"
      style="display: inline; margin-left: 20px;">
    @csrf

    <button type="submit"
        style="border: none; background: none;
        color: #513B2E; font-weight: 600; cursor: pointer;">
        <i class="fas fa-sign-out-alt"></i> Logout
    </button>
</form>

        </div>

    </nav>

    <div class="container-fluid">
        @yield('content')
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

</body>
</html>
