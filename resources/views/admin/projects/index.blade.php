<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Proyek</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ddd;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 9px 12px;
            background: #2878d0;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .hapus {
            background: #dc3545;
        }

        .edit {
            background: #198754;
        }

        .detail {
            background: #6c757d;
        }

        .foto {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Kelola Proyek</h2>

    <a href="{{ route('admin.projects.create') }}" class="btn">
        + Tambah Proyek
    </a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Proyek</th>
                <th>Teknologi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($projects as $project)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if($project->foto)
                            <img src="{{ asset('storage/' . $project->foto) }}"
                                 class="foto"
                                 alt="Foto {{ $project->nama_proyek }}">
                        @else
                            Belum ada foto
                        @endif
                    </td>

                    <td>{{ $project->nama_proyek }}</td>

                    <td>{{ $project->teknologi }}</td>

                    <td>
                        <a href="{{ route('admin.projects.show', $project->id) }}"
                           class="btn detail">
                            Detail
                        </a>

                        <a href="{{ route('admin.projects.edit', $project->id) }}"
                           class="btn edit">
                            Edit
                        </a>

                        <form action="{{ route('admin.projects.destroy', $project->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn hapus"
                                    onclick="return confirm('Yakin ingin menghapus proyek ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5">Belum ada data proyek.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="/dashboard">Kembali ke Dashboard</a>

</div>

</body>
</html>