<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - UNPAM</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            color: #212529;
        }

        .sidebar {
            width: 270px;
            height: 100vh;
            background: #343a40;
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 22px;
            font-size: 26px;
            font-weight: bold;
            border-bottom: 1px solid #555;
        }

        .menu {
            padding-top: 20px;
            flex: 1;
        }

        .menu a {
            display: block;
            padding: 15px 17px;
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        .menu a:hover {
            background: #495057;
        }

        .logout {
            padding: 17px;
            border-top: 1px solid #555;
        }

        .logout button {
            width: 100%;
            padding: 10px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }

        .logout button:hover {
            background: #c82333;
        }

        .content {
            margin-left: 270px;
            padding: 30px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 5px #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 30px;
        }

        .header span {
            font-weight: bold;
            font-size: 16px;
        }

        .project-card {
            background: #3069f0;
            color: white;
            padding: 18px;
            border-radius: 6px;
            max-width: 650px;
            box-shadow: 0 2px 5px #ddd;
        }

        .project-card h2 {
            font-size: 22px;
            font-weight: normal;
            margin-bottom: 10px;
        }

        .project-card p {
            font-size: 17px;
            margin-bottom: 20px;
        }

        .project-card a {
            display: inline-block;
            background: #f8f9fa;
            color: #3069f0;
            padding: 10px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .project-card a:hover {
            background: #e2e6ea;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .content {
                margin-left: 200px;
                padding: 15px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">

        <div class="sidebar-header">
            Admin Panel
        </div>

        <div class="menu">
            <a href="/dashboard">Dashboard</a>
            <a href="{{ route('admin.projects.index') }}">Projects</a>
            <a href="#">Users</a>
        </div>

        <div class="logout">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

    </div>

    <div class="content">

        <div class="header">
            <h1>Dashboard</h1>
            <span>Halo, admin</span>
        </div>

        <div class="project-card">
            <h2>Kelola Proyek</h2>

            <p>
                Tambah, ubah, dan hapus data portofolio proyek
                sistem atau web.
            </p>

            <a href="{{ route('admin.projects.index') }}">
                Masuk Menu Project
            </a>
        </div>

    </div>

</body>
</html>