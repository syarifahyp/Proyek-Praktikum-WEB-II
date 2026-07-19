<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">Admin Dashboard</div>
                    <div class="card-body">
                        <h2>Welcome to Admin Dashboard, {{ Auth::user()->name }}</h2>
                        <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                        <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>