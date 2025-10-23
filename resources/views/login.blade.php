<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Restoku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            /* Background gambar makanan */
            background: url('https://images.unsplash.com/photo-1600891964092-4316c288032e?auto=format&fit=crop&w=1600&q=80') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Roboto Slab', serif;
        }

        .card {
            background: rgba(255, 255, 255, 0.95); /* putih sedikit transparan */
            border-radius: 20px;
            padding: 2.5rem 2rem;
            width: 26rem;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
            border: 2px solid #FFD700; /* border kuning */
        }

        h4 {
            color: #ff8c42;
            text-align: center;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        label {
            color: #ff8c42;
            font-weight: 500;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid #ffb347;
            padding: 0.6rem 1rem;
            background: #fff;
            color: #333;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #ff8c42;
            box-shadow: 0 0 12px rgba(255, 140, 66, 0.3);
            background: #fff;
            color: #333;
        }

        .btn-custom {
            background: linear-gradient(90deg, #ff9a3c, #ff6f00);
            border: none;
            border-radius: 12px;
            color: white;
            font-weight: bold;
            padding: 0.6rem;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: scale(1.05);
            background: linear-gradient(90deg, #ffb347, #ff8c00);
        }

        .alert {
            background-color: rgba(255, 0, 0, 0.8);
            border: none;
            color: #fff;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="card">
        <h4>Login ke Restoku</h4>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('doLogin') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-custom w-100 mt-3">Masuk</button>
        </form>
    </div>
</body>
</html>
