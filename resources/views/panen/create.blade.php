<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Hasil Panen</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .form-group { margin-bottom: 15px; }
        .text-danger { color: red; font-size: 14px; display: block; margin-top: 5px; }
        input { display: block; width: 300px; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 8px 15px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>

    <h2>Form Tambah Hasil Panen</h2>

    <form action="{{ route('panen.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="nama_komoditas">Nama Komoditas</label>
            <input type="text" name="nama_komoditas" id="nama_komoditas" value="{{ old('nama_komoditas') }}">
            @error('nama_komoditas')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="jumlah_kg">Jumlah (Kg)</label>
            <input type="text" name="jumlah_kg" id="jumlah_kg" value="{{ old('jumlah_kg') }}">
            @error('jumlah_kg')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Simpan Data</button>
    </form>

</body>
</html>