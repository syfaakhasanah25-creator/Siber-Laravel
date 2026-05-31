<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBER - Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="login-page">

    <div class="login-wrapper">
        <div class="login-card">

            <div class="login-header">
                <div class="login-logo">
                    <img src="{{ asset('assets/logo.png') }}" alt="SIBER" class="login-logo-img">
                    <span class="logo-text">SIBER</span>
                </div>

                <h1>Sistem Informasi Bed Management</h1>
                <p>Masuk untuk melanjutkan</p>
            </div>

            <form class="login-form">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" placeholder="Masukkan username">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" placeholder="Masukkan password">
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Masuk
                </button>
            </form>

        </div>
    </div>

</body>
</html>