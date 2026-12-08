<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Proyek</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        img {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Detail Proyek</h1>

    @if($project->foto)
        <img src="{{ asset('storage/' . $project->foto) }}" alt="Foto Proyek">
    @endif

    <h2>{{ $project->nama_proyek }}</h2>

    <p><strong>Deskripsi:</strong></p>
    <p>{{ $project->deskripsi }}</p>

    <p><strong>Teknologi:</strong> {{ $project->teknologi ?? '-' }}</p>

    <p><strong>Link Proyek:</strong>
        @if($project->link)
            <a href="{{ $project->link }}" target="_blank">Lihat Proyek</a>
        @else
            -
        @endif
    </p>

    <a href="{{ route('admin.projects.index') }}">Kembali</a>
</div>

</body>
</html>