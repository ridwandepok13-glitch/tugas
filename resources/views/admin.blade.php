<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - UNPAM</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: white;
            width: 350px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        h2 {
            text-align: center;
            color: #3069f0;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3069f0;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #2453c5;
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #3069f0;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <h2>Login Admin</h2>

        @if (session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif

        <form action="/login" method="POST">
            @csrf

            <label>Email</label>
            <input type="text" name="email"
                   placeholder="Masukkan email"
                   required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Masukkan password"
                   required>

            <button type="submit">Login</button>
        </form>

        <a href="/" class="back">Kembali ke Home</a>
    </div>

</body>
</html>