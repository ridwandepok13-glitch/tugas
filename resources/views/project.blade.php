<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project - UNPAM Prodi SI</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            color: #212529;
        }

        .navbar {
            background: #3269f5;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            color: white;
            font-size: 22px;
            text-decoration: none;
        }

        .menu a {
            color: #cbd9ff;
            text-decoration: none;
            margin-left: 15px;
        }

        .menu a:hover { color: white; }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .search {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 25px;
        }

        .projects {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 7px;
            padding: 22px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        .card h3 {
            margin-top: 0;
            color: #3269f5;
        }

        .card p { line-height: 1.6; }

        .button {
            display: inline-block;
            background: #3269f5;
            color: white;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 5px;
            margin-top: 10px;
        }

        /* PAGINATION */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 35px 0;
        }

        .pagination p {
            margin: 0;
            color: #666;
        }

        .pagination nav {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Tombol panah kiri dan kanan */
        .pagination nav div:first-child {
            display: block;
        }

        .pagination nav svg {
            width: 16px;
            height: 16px;
            display: inline-block;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 13px;
            border: 1px solid #ddd;
            background: white;
            color: #3269f5;
            text-decoration: none;
            border-radius: 4px;
        }

        .pagination span[aria-current="page"] {
            background: #3269f5;
            color: white;
            border-color: #3269f5;
        }

        .pagination span[aria-current="page"] span {
            background: #3269f5;
            color: white;
            border-color: #3269f5;
        }

        .pagination a:hover {
            background: #3269f5;
            color: white;
        }

        footer {
            background: white;
            border-top: 1px solid #ddd;
            text-align: center;
            padding: 22px;
            margin-top: 60px;
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .projects {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="/" class="brand">UNPAM - Prodi SI</a>

    <div class="menu">
        <a href="/">Home</a>
        <a href="/profile">Profile</a>
        <a href="/project">Project</a>
        <a href="/about">About</a>
        <a href="/admin">Admin</a>
    </div>
</nav>

<div class="container">
    <h2>Project Mahasiswa</h2>

    <input type="text" class="search" id="search"
           placeholder="Cari project...">

    <div class="projects" id="projects">

        @forelse ($projects as $project)
            <div class="card">

                @if ($project->foto)
                    <img src="{{ asset('storage/' . $project->foto) }}"
                         alt="{{ $project->nama_proyek }}">
                @endif

                <h3>{{ $project->nama_proyek }}</h3>

                <p>{{ $project->deskripsi }}</p>

                <p>
                    <strong>Teknologi:</strong>
                    {{ $project->teknologi ?? '-' }}
                </p>

                @if ($project->link)
                    <a href="{{ $project->link }}"
                       class="button"
                       target="_blank">
                        Lihat Project
                    </a>
                @endif

            </div>
        @empty
            <p>Belum ada proyek yang ditambahkan.</p>
        @endforelse

    </div>

    <div class="pagination">
        <p>
            Showing {{ $projects->firstItem() ?? 0 }}
            to {{ $projects->lastItem() ?? 0 }}
            of {{ $projects->total() }} results
        </p>

        {{ $projects->onEachSide(1)->links() }}
    </div>
</div>

<footer>
    © 2026 UNPAM. All rights reserved.
</footer>

<script>
    const search = document.getElementById('search');
    const cards = document.querySelectorAll('.card');

    search.addEventListener('input', function () {
        const keyword = this.value.toLowerCase();

        cards.forEach(function (card) {
            card.style.display = card.innerText.toLowerCase()
                .includes(keyword) ? 'block' : 'none';
        });
    });
</script>

</body>
</html>