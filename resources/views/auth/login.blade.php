
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Arrière-plan avec l'image */
        body {
            background-image: url('{{ asset('images/Arrière-plan-login.png') }}'); /* Assurez-vous que le chemin de l'image est correct */
            background-size: cover; /* Ajuste l'image pour couvrir tout l'écran */
            background-position: center;
            background-attachment: fixed; /* Fixe l'image en arrière-plan */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Arial', sans-serif;
        }

        /* Conteneur de connexion */
        .login-container {
            background: rgba(0, 0, 0, 0.6); /* Fond semi-transparent sombre */
            border-radius: 12px;
            padding: 30px;
            color: #f0f0f0;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3); /* Effet d'ombre */
        }

        /* Style des champs de saisie */
        .login-container input {
            background: transparent;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            color: #fff;
            text-align: right;
            padding: 5px 10px;
        }

        .login-container input:focus {
            outline: none;
            border-color: #FF7043; /* Couleur d'accentuation */
            box-shadow: none;
        }

        /* Bouton de connexion */
        .btn-login {
            background-color: #FF7043;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .btn-login:hover {
            background-color: #E55B5B;
        }

        /* Lien "Mot de passe oublié" */
        .forgot-link {
            color: #FF7043;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Image de l'icône */
        .icon-img {
            filter: drop-shadow(0px 4px 4px rgba(0, 0, 0, 0.3)); /* Effet d'ombre */
        }
    </style>
</head>
<body>
    <!-- Conteneur principal de connexion -->
    <div class="login-container text-center">
        <!-- Icône utilisateur -->
        <div class="mb-4">
            <img src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="User Icon" width="80" class="icon-img">
        </div>
        <!-- Formulaire -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <!-- Champ Email -->
            <div class="mb-3 text-end">
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="example@gmail.com">
            @error('email')
                {{$message}}
            @enderror
            </div>
            <!-- Champ Mot de passe -->
            <div class="mb-3 text-end">
                <label for="password" class="form-label">كلمة المرور</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="●●●●●●●●">
                @error('password')
                {{$message}}
            @enderror
            </div>
            <!-- Case à cocher pour se souvenir -->
            <div class="form-check text-end mb-3">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">تذكرني</label>
            </div>
            <!-- Bouton de connexion -->
            <button type="submit" class="btn btn-login w-100 mb-3">تسجيل الدخول</button>
            <!-- Lien pour mot de passe oublié -->
            <a href="#" class="forgot-link">هل نسيت كلمة المرور؟</a>
        </form>
    </div>
</body>
</html>
