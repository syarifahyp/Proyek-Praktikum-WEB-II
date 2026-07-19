<!DOCTYPE html>
<html>
<head>
    <title>Halaman Usia 18+</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h3>🔞 Halaman Khusus Usia 18+</h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <h4>Selamat! Anda berusia 18 tahun atau lebih.</h4>
                        </div>

                        <div class="mt-3">
                            <p><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                            <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
                            <p><strong>Usia:</strong> {{ Auth::user()->usia }} tahun</p>
                            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        </div>

                        <div class="mt-3">
                            <div class="alert alert-info">
                                <h5>✅ Verifikasi Usia</h5>
                                <p>Anda telah berhasil mengakses halaman ini karena usia Anda {{ Auth::user()->usia }} tahun (≥ 18 tahun).</p>
                            </div>
                        </div>

                        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Home</a>
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>