<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Perpustakaan</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="../assets/style.css">

    <style>
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(180deg, #eef2ff 0%, #f8fafc 100%);
        }

        body.login-body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .login-container {
            width: min(980px, 100%);
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            background: #ffffff;
            border-radius: 28px;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.12);
            overflow: hidden;
            min-height: 520px;
        }

        .login-left {
            padding: 50px 40px;
            background: linear-gradient(135deg, #2563eb 0%, #4338ca 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-left h1 {
            font-size: 2.6rem;
            line-height: 1.05;
            margin: 0;
        }

        .login-right {
            padding: 50px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-form {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .login-form h2 {
            margin: 0;
            font-size: 2rem;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            margin: 0;
            font-size: 0.95rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
        }

        .input-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .input-box i {
            color: #64748b;
            font-size: 1rem;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            font-size: 1rem;
            color: #0f172a;
        }

        .btn-login {
            border: none;
            border-radius: 16px;
            background: #2563eb;
            color: #ffffff;
            font-weight: 700;
            padding: 15px 18px;
            cursor: pointer;
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .btn-login:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        @media (max-width: 860px) {
            .login-container {
                grid-template-columns: 1fr;
                min-height: auto;
            }

            .login-left,
            .login-right {
                padding: 35px 30px;
            }
        }

        @media (max-width: 520px) {
            .login-left h1 {
                font-size: 2rem;
            }

            .input-box {
                padding: 12px 14px;
            }
        }
    </style>
</head>

<body class="login-body">

<div class="login-container">

    <!-- LEFT -->
    <div class="login-left">

        <h1>📚 PERPUSTAKAAN</h1>

        <!-- <p>
            Sistem manajemen perpustakaan modern untuk
            mengelola buku, anggota, dan peminjaman
            dengan mudah dan cepat.
        </p> -->

    </div>

    <!-- RIGHT -->
    <div class="login-right">

        <form action="proses_login.php" method="POST" class="login-form">

            <h2>Login Admin</h2>

            <p class="subtitle">
                <!-- Silakan login untuk masuk dashboard -->
            </p>

            <div class="input-group">

                <label>Username</label>

                <div class="input-box">
                        <i class="fa-solid fa-user"></i>
                    <input
                    type="text"
                    name="username"
                    placeholder="Masukkan username"
                    required>

                </div>

            </div>

            <div class="input-group">

                <label>Password</label>

                <div class="input-box">
                        <i class="fa-solid fa-lock"></i>
                    <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required>

                </div>

            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>