<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand">ADMIN LAPANGAN OLAHRAGA</span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
        </form>
    </nav>

    <div class="container py-4">
        <h3>Dashboard Admin</h3>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}.</p>

        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted">Data Lapangan</h6>
                        <h3>{{ \App\Models\Lapangan::count() }}</h3>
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
