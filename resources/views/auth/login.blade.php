<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Lapangan Olahraga</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;

            background-image:
                linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)),
                url('{{ asset('images/backgroundlogin.jpg') }}');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            border: 1px solid #e1e4e6;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-success {
            background: #176b4b;
            border-color: #176b4b;
        }

        .btn-success:hover {
            background: #12563c;
            border-color: #12563c;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h4 class="text-center mb-2">Login Admin</h4>

        <p class="text-center text-muted mb-4">
            Silakan login untuk mengelola data lapangan.
        </p>

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}"
                    placeholder="Masukkan username" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-success w-100">
                Login
            </button>

            <div class="mt-3 p-3 rounded text-center" style="background: #f1f5f2; border: 1px solid #dce8df;">

                <strong>Petunjuk Login</strong>

                <div class="mt-2">
                    Username: <b>admin</b>
                </div>

                <div>
                    Password: <b>admin123</b>
                </div>

            </div>

        </form>

        <div class="text-center mt-3">
            <a href="/" class="text-decoration-none text-muted">
                Kembali ke halaman utama
            </a>
        </div>

    </div>

</body>

</html>
