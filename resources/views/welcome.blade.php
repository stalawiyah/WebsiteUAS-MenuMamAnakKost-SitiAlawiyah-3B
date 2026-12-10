
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menu Mam Anak Kost</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #FFF9F2;
            color: #513B2E;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background-color: #FFFFFF;
        }

        .brand {
            font-size: 22px;
            font-weight: bold;
            color: #A85F3B;
        }

        .navbar a {
            text-decoration: none;
            color: #513B2E;
            margin-left: 20px;
        }

        .hero {
            text-align: center;
            padding: 120px 20px;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 17px;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            background-color: #A85F3B;
            color: white !important;
            padding: 13px 25px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">Menu Mam Anak Kost</div>

        <div>
            <a href="{{ route('katalog.index') }}">Katalog</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Daftar</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Selamat Datang di Menu Mam Anak Kost!</h1>

        <p>
            Temukan makanan enak, praktis, dan ramah di kantong.
        </p>

        <a href="{{ route('katalog.index') }}" class="btn">
            Lihat Katalog
        </a>
    </section>

</body>
</html>
