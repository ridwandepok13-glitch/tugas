<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Proyek</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #198754;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        img {
            width: 200px;
            display: block;
            margin: 10px 0 15px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Proyek</h2>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.projects.update', $project->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Proyek</label>
        <input type="text" name="nama_proyek"
               value="{{ old('nama_proyek', $project->nama_proyek) }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required>{{ old('deskripsi', $project->deskripsi) }}</textarea>

        <label>Foto Proyek Saat Ini</label>

        @if ($project->foto)
            <img src="{{ asset('storage/' . $project->foto) }}" alt="Foto Proyek">
        @else
            <p>Belum ada foto.</p>
        @endif

        <label>Ganti Foto Proyek</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">

        <label>Teknologi</label>
        <input type="text" name="teknologi"
               value="{{ old('teknologi', $project->teknologi) }}">

        <label>Link Proyek</label>
        <input type="url" name="link"
               value="{{ old('link', $project->link) }}">

        <button type="submit">Simpan Perubahan</button>
    </form>

    <br>
    <a href="{{ route('admin.projects.index') }}">Kembali</a>
</div>

</body>
</html>