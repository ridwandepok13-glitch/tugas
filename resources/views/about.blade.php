<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - UNPAM Prodi SI</title>

    <style>
        * {
            box-sizing: border-box;
        }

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

        .menu a:hover {
            color: white;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .about-card {
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        h2 {
            text-align: center;
            color: #3269f5;
            margin-bottom: 25px;
        }

        p {
            line-height: 1.8;
            text-align: justify;
        }

        footer {
            background: white;
            border-top: 1px solid #ddd;
            text-align: center;
            padding: 22px;
            margin-top: 80px;
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .menu a {
                margin: 0 5px;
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
        <div class="about-card">
            <h2>Tentang Kami</h2>

            <p>
                Program Studi Sistem Informasi Universitas Pamulang
                merupakan program studi yang berfokus pada pengembangan
                teknologi informasi dan sistem informasi.
            </p>

            <p>
                Website ini dibuat sebagai web profile mahasiswa
                untuk menampilkan informasi mahasiswa, project,
                serta profil Program Studi Sistem Informasi
                Universitas Pamulang.
            </p>
        </div>
    </div>

    <footer>
        © 2026 UNPAM. All rights reserved.
    </footer>

</body>
</html>