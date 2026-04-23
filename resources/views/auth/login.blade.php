<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Dynamic - Connexion</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .login-container {
            max-width: 450px;
            margin: 80px auto;
            padding: 0 20px;
        }
        .login-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .login-title {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        .login-subtitle {
            text-align: center;
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
        }
        .error-message {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 4px;
        }
        .login-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #888;
        }
        .login-footer a {
            color: #3498db;
            text-decoration: none;
        }
        .btn-block {
            width: 100%;
            padding: 12px;
            font-size: 16px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h1>QR Dynamic</h1>
    </nav>

    <div class="login-container">
        <div class="login-card">

            <p class="login-title">Connexion</p>
            <p class="login-subtitle">Accédez à votre espace de gestion</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        placeholder="votre@email.com" required autofocus>
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password"
                        placeholder="••••••••" required>
                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-block">
                    Se connecter
                </button>

            </form>

            <div class="login-footer">
                Pas encore de compte ?
                <a href="{{ route('register') }}">S'inscrire</a>
            </div>

        </div>
    </div>

</body>
</html>