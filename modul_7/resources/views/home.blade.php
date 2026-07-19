<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Home</div>
                    <div class="card-body">
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <h2>Welcome, {{ Auth::user()->name }}</h2>
                        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
                        <p><strong>Usia:</strong> {{ Auth::user()->usia }} tahun</p>

                        <div class="mt-3">
                            @if(Auth::user()->role == 'admin')
                                <a href="{{ route('admin') }}" class="btn btn-primary">Admin Dashboard</a>
                            @endif
                            @if(Auth::user()->role == 'owner')
                                <a href="{{ route('owner') }}" class="btn btn-success">Owner Dashboard</a>
                            @endif
                            <!-- TUGAS: Link ke halaman usia 18+ -->
                            <a href="{{ route('usia') }}" class="btn btn-warning">Halaman Usia (18+)</a>
                        </div>

                        <a href="{{ route('logout') }}" class="btn btn-danger mt-2">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>