<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Proyek</title>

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
            box-shadow: 0 2px 8px #ddd;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            min-height: 100px;
        }

        button {
            background: #2878d0;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1859a5;
        }

        .kembali {
            display: inline-block;
            margin-top: 18px;
            color: #2878d0;
            text-decoration: none;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Tambah Proyek</h2>

    @if ($errors->any())
        <ul class="error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('admin.projects.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Nama Proyek</label>
        <input type="text" name="nama_proyek"
               value="{{ old('nama_proyek') }}" required>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required>{{ old('deskripsi') }}</textarea>

        <label>Foto Proyek</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">

        <label>Teknologi</label>
        <input type="text" name="teknologi"
               value="{{ old('teknologi') }}">

        <label>Link Proyek</label>
        <input type="url" name="link"
               value="{{ old('link') }}">

        <button type="submit">Simpan Proyek</button>

    </form>

    <a class="kembali" href="{{ route('admin.projects.index') }}">
        Kembali
    </a>

</div>

</body>
</html>