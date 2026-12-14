<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6f7;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #252a2e;
        }

        .content {
            padding: 35px 15px;
        }

        .card {
            border: 1px solid #e1e4e6;
            border-radius: 5px;
        }

        .btn-success {
            background: #176b4b;
            border-color: #176b4b;
        }

        .btn-success:hover {
            background: #12563c;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand mb-0">ADMIN LAPANGAN OLAHRAGA</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
    </nav>

    <div class="container content">
        <h3>Dashboard Admin</h3>
        <p class="text-muted">
            Selamat datang, {{ auth()->user()->name }}.
        </p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-white">
                    <div class="card-body">
                        <p class="text-muted mb-2">Jumlah Data Lapangan</p>
                        <h2 class="mb-0">
                            {{ \App\Models\Lapangan::count() }}
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.lapangan.index') }}" class="btn btn-success">
                Kelola Data Lapangan
            </a>
        </div>
    </div>

</body>

</html>
