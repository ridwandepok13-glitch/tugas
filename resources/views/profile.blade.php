<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Mahasiswa - UNPAM</title>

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
            font-size: 16px;
        }

        .menu a:hover {
            color: white;
        }

        .profile-card {
            width: 100%;
            max-width: 700px;
            margin: 26px auto 110px;
            background: white;
            border: 1px solid #eeeeee;
            border-radius: 6px;
            box-shadow: 0 3px 5px rgba(0,0,0,0.08);
            text-align: center;
        }

        .profile-header {
            padding: 45px 20px 25px;
        }

        /* Foto Profil */
        .foto-profil {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #3269f5;
            margin-bottom: 15px;
        }

        .profile-header h2 {
            font-size: 22px;
            font-weight: 500;
            margin: 20px 0 28px;
        }

        .status {
            display: inline-block;
            background: #43865c;
            color: white;
            font-size: 13px;
            font-weight: bold;
            padding: 4px 9px;
            border-radius: 5px;
        }

        .profile-body {
            border-top: 1px solid #ddd;
            padding: 8px 20px;
        }

        .profile-body p {
            margin: 15px 0;
            font-size: 16px;
        }

        footer {
            background: white;
            border-top: 1px solid #ddd;
            text-align: center;
            padding: 22px;
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 16px;
        }

        @media (max-width: 700px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .menu a {
                margin: 0 5px;
                font-size: 14px;
            }

            .profile-card {
                width: 90%;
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

    <div class="profile-card">

        <div class="profile-header">

            <img src="{{ asset('images/profil.jpg') }}"
                 alt="Foto Profil Muhammad Ridwan"
                 class="foto-profil">

            <h2>Profile Mahasiswa</h2>

            <span class="status">Aktif</span>
        </div>

        <div class="profile-body">
            <p><b>Nama:</b> Muhammad Ridwan</p>
            <p><b>NIM:</b> 251011701072</p>
            <p><b>Prodi:</b> Sistem Informasi</p>
            <p><b>Email:</b> ridwan12@gmail.com</p>
            <p><b>Kampus:</b> Universitas Pamulang</p>
        </div>

    </div>

    <footer>
        © 2026 UNPAM. All rights reserved.
    </footer>

</body>
</html>