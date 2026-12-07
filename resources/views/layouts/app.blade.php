<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Peduli Sosial - Platform Donasi Kemanusiaan')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            background-color: #f8fafc;
            margin: 0;
        }

        .container,
        .container-fluid {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: 4vw !important;
            padding-right: 4vw !important;
        }

        .navbar-brand img {
            height: 42px !important;
            width: auto;
        }

        main {
            width: 100%;
            min-height: 60vh;
        }

        @media (max-width: 768px) {
            .container,
            .container-fluid {
                padding-left: 4vw !important;
                padding-right: 4vw !important;
            }
        }
    </style>

    @yield('css')
</head>

<body>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @yield('js')

</body>
</html>
