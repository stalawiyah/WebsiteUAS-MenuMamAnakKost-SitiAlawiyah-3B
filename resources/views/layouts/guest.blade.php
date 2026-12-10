
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Menu Mam Anak Kost</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Figtree', sans-serif;
            background-color: #FFF9F2;
            color: #513B2E;
        }

        .guest-wrapper {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px 16px;
        }

        .guest-brand {
            font-size: 25px;
            font-weight: bold;
            color: #A85F3B;
            margin-bottom: 24px;
            text-decoration: none;
        }

        .guest-card {
            width: 100%;
            max-width: 440px;
            padding: 32px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(81, 59, 46, 0.12);
        }

        @media (max-width: 480px) {
            .guest-card {
                padding: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="guest-wrapper">

        <a href="/" class="guest-brand">
            Menu Mam Anak Kost
        </a>

        <div class="guest-card">
            {{ $slot }}
        </div>

    </div>
</body>
</html>
