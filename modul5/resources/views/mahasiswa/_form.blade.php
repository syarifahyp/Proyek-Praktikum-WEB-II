<div class="form-group">
    <label>Nama:</label>
    <input type="text" name="nama" class="form-control" value="{{ $mahasiswa->nama ?? old('nama') }}" required>
</div>

<div class="form-group">
    <label>NIM:</label>
    <input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim ?? old('nim') }}" required>
</div>

<div class="form-group">
    <label>Alamat:</label>
    <textarea name="alamat" class="form-control" rows="3" required>{{ $mahasiswa->alamat ?? old('alamat') }}</textarea>
</div>