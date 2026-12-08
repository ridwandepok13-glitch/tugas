<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNPAM - Prodi SI</title>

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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        nav {
            background: #3069f0;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav h2 {
            font-size: 22px;
            font-weight: normal;
        }

        nav ul {
            display: flex;
            gap: 20px;
            list-style: none;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }

        nav a:hover {
            color: #ddd;
        }

        main {
            padding: 30px 8%;
            flex: 1;
        }

        h1 {
            font-size: 32px;
            margin-bottom: 12px;
        }

        p {
            color: #666;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: #438b60;
            color: white;
            padding: 12px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        .btn:hover {
            background: #36734e;
        }

        footer {
            background: white;
            border-top: 1px solid #ddd;
            text-align: center;
            padding: 22px;
        }

        footer p {
            margin: 0;
            color: #333;
        }

        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 15px;
            }

            nav ul {
                flex-wrap: wrap;
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <nav>
        <h2>UNPAM - Prodi SI</h2>

        <ul>
            <li><a href="/">Home</a></li>
            <li><a href="/profile">Profile</a></li>
            <li><a href="/project">Project</a></li>
            <li><a href="/about">About</a></li>
            <li><a href="/admin">Admin</a></li>
        </ul>
    </nav>

    <main>
        <h1>Selamat Datang</h1>

        <p>
            ini halaman utama web profile mahasiswa prodi SI UNPAM
        </p>

        <a href="/profile" class="btn">Lihat Profile</a>
    </main>

    <footer>
        <p>© 2026 UNPAM. All rights reserved.</p>
    </footer>

</body>
</html>