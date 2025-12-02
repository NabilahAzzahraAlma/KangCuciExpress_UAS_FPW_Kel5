<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login | Laundry App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* ====== GLOBAL LAYOUT (bg hijau daun + center) ====== */
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #388e3c, #81c784);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 90%;
            max-width: 1000px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        /* ====== LOGIN FORM STYLING ====== */
        .login-container {
            width: 50%;
            padding: 40px;
            text-align: center;
            padding-right: 40px;
        }

        .login-container h1 {
            margin-bottom: 25px;
            color: #388e3c;
            font-size: 1.8em;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        label {
            display: block;
            font-size: 0.9em;
            color: #333;
            margin-bottom: 6px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 1em;
            transition: border-color 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #4caf50;
        }

        /* ====== ACTIONS AND BUTTON ====== */
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .actions a {
            font-size: 0.9em;
            color: #388e3c;
            text-decoration: none;
        }

        .actions a:hover {
            text-decoration: underline;
        }

        button {
            background-color: #fbc02d;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 0;
            width: 100%;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.1s;
        }

        button:hover {
            background-color: #f9a825;
            transform: translateY(-1px);
        }

        .register-link {
            margin-top: 25px;
            font-size: 0.95em;
        }

        .register-link a {
            color: #388e3c;
            text-decoration: none;
            font-weight: 700;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .error {
            background: #ffcdd2;
            color: #b71c1c;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.9em;
            border: 1px solid #e57373;
        }

        /* ====== Gambar Styling ====== */
        .image-container {
            width: 50%;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            padding: 20px;
        }

        .image-container img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* ====== RESPONSIVITAS (Mobile) ====== */
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                width: 90%;
                background: white;
                box-shadow: none;
            }

            .login-container {
                width: 100%;
                padding: 30px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
                border-radius: 10px;
            }

            .image-container {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="login-wrapper">
        <!-- Login Form -->
        <div class="login-container">
            <h1>Login Laundry App</h1>

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" required autofocus>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>

                <div class="actions">
                    <label>
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <a href="{{ route('password.request') }}">Lupa password?</a>
                </div>

                <button type="submit">Masuk</button>

                <div class="register-link">
                    Belum punya akun?
                    <a href="{{ route('register') }}">Daftar sekarang</a>
                </div>
            </form>
        </div>

        <!-- Image Container -->
        <div class="image-container">
            <img src="{{ asset('img/login view.jpg') }}" alt="Laundry Image">
        </div>
    </div>
</body>

</html>
