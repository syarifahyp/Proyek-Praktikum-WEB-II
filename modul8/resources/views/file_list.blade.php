<!DOCTYPE html>
<html>
<head>
    <title>Daftar File</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .thumbnail {
            width: auto;
            height: auto;
            max-height: 250px; 
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .table td {
            vertical-align: middle;
            text-align: center;
        }
        .table th {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Daftar File</h2>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('upload.form') }}" class="btn btn-primary mb-3">
            <i class="fas fa-upload"></i> Upload File Baru
        </a>

        <table class="table table-bordered">
            <thead class="thead-light">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Foto</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($files as $index => $file)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $file->path) }}" 
                                 alt="{{ $file->name }}" 
                                 class="thumbnail">
                        </td>
                        <td>
                            <form action="{{ route('files.delete', $file->id) }}" method="POST" style="display: inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus file ini?')">
                                    <i class="fas fa-trash"></i> del
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Belum ada file yang diupload</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>