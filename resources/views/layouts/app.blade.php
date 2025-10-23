<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('{{ asset('images/foto1.jpg') }}') 
                        no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }

        main {
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            margin-top: 30px;
        }

        .navbar {
            background-color: rgba(255, 123, 0, 0.9) !important;
            backdrop-filter: blur(4px);
        }

        .navbar-brand, .nav-link {
            color: white !important;
        }

        .nav-link:hover {
            text-decoration: underline;
        }

        footer {
            background-color: rgba(255, 123, 0, 0.9);
            color: white;
            backdrop-filter: blur(4px);
        }

        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            background: white;
        }
    </style>
</head>
<body>

    <x-navbar />

    <main class="container py-4">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>