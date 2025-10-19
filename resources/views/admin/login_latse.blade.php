<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #af8d78 0%, #d4b5a3 50%, #ffffff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(175, 141, 120, 0.3);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .login-container:hover {
            transform: translateY(-5px);
        }

        .login-header {
            background: linear-gradient(135deg, #af8d78, #c5a08c);
            padding: 0;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 150px;
            overflow: hidden;
        }

        .login-header img {
            width: 100%;
            height: 100%;
            min-height: 150px;
            object-fit: cover;
            object-position: center;
        }

        .login-body {
            padding: 2.5rem 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-control {
            height: 55px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1rem;
            padding-left: 50px;
            transition: all 0.3s ease;
            background-color: #fafafa;
        }

        .form-control:focus {
            border-color: #af8d78;
            box-shadow: 0 0 0 0.2rem rgba(175, 141, 120, 0.15);
            background-color: white;
        }

        .form-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #af8d78;
            font-size: 1.1rem;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
            cursor: pointer;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #af8d78;
        }

         .reset-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e0e0;
        }

        .reset-footer a {
            color: #af8d78;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .reset-footer a:hover {
            color: #9b7968;
            text-decoration: underline;
        }


        .btn-login {
            width: 100%;
            height: 55px;
            background: linear-gradient(135deg, #af8d78, #c5a08c);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-top: 1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(175, 141, 120, 0.3);
            background: linear-gradient(135deg, #9b7968, #af8d78);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .form-check {
            margin-top: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-check-input:checked {
            background-color: #af8d78;
            border-color: #af8d78;
        }

        .form-check-label {
            color: #666;
            user-select: none;
        }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e0e0;
        }

        .login-footer a {
            color: #af8d78;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #9b7968;
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border: none;
            font-size: 0.95rem;
            padding: 1rem;
        }

        .alert-danger {
            background-color: #fee;
            color: #c33;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        .form-control.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        /* Animation de chargement */
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-login.loading .spinner {
            display: inline-block;
        }

        /* Responsive Design */
        
        /* Écrans 4K et Ultra-Larges (3840px et plus) */
        @media (min-width: 3840px) {
            .login-container {
                max-width: 600px;
            }
            .login-header {
                min-height: 200px;
            }
            .login-header img {
                min-height: 200px;
            }
            .form-control, .btn-login {
                height: 70px;
                font-size: 1.3rem;
            }
            .form-icon {
                font-size: 1.4rem;
            }
        }

        /* Desktop Large (1920px - 3839px) */
        @media (min-width: 1920px) and (max-width: 3839px) {
            .login-container {
                max-width: 500px;
            }
            .login-header {
                min-height: 180px;
            }
            .login-header img {
                min-height: 180px;
            }
            .form-control, .btn-login {
                height: 60px;
                font-size: 1.1rem;
            }
        }

        /* Desktop Standard (1200px - 1919px) */
        @media (min-width: 1200px) and (max-width: 1919px) {
            .login-container {
                max-width: 450px;
            }
        }

        /* Tablettes paysage (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199px) {
            .login-container {
                max-width: 420px;
            }
        }

        /* Tablettes portrait (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            .login-container {
                max-width: 400px;
            }
            .login-header {
                min-height: 130px;
            }
            .login-header img {
                min-height: 130px;
            }
            .login-body {
                padding: 2rem 1.5rem;
            }
        }

        /* Mobiles larges (576px - 767px) */
        @media (min-width: 576px) and (max-width: 767px) {
            .login-container {
                max-width: 380px;
            }
            .login-header {
                min-height: 120px;
            }
            .login-header img {
                min-height: 120px;
            }
            .form-control, .btn-login {
                height: 50px;
            }
        }

        /* Mobiles standards (480px - 575px) */
        @media (min-width: 480px) and (max-width: 575px) {
            .login-container {
                max-width: 350px;
            }
            .login-header {
                min-height: 110px;
            }
            .login-header img {
                min-height: 110px;
            }
            .login-body {
                padding: 1.8rem 1.5rem;
            }
        }

        /* Petits mobiles (320px - 479px) */
        @media (min-width: 320px) and (max-width: 479px) {
            body {
                padding: 15px;
            }
            .login-container {
                max-width: 100%;
                border-radius: 15px;
            }
            .login-header {
                min-height: 100px;
            }
            .login-header img {
                min-height: 100px;
            }
            .login-body {
                padding: 1.5rem 1.2rem;
            }
            .form-control {
                height: 48px;
                font-size: 0.95rem;
                padding-left: 45px;
            }
            .btn-login {
                height: 48px;
                font-size: 1rem;
            }
            .form-icon {
                left: 15px;
                font-size: 1rem;
            }
            .password-toggle {
                right: 15px;
                font-size: 1rem;
            }
        }

        /* Très petits écrans (moins de 320px) */
        @media (max-width: 319px) {
            body {
                padding: 10px;
            }
            .login-container {
                max-width: 100%;
                border-radius: 12px;
            }
            .login-header {
                min-height: 90px;
            }
            .login-header img {
                min-height: 90px;
            }
            .login-body {
                padding: 1.2rem 1rem;
            }
            .form-control {
                height: 45px;
                font-size: 0.9rem;
                padding-left: 40px;
            }
            .btn-login {
                height: 45px;
                font-size: 0.95rem;
            }
            .form-icon {
                left: 12px;
                font-size: 0.95rem;
            }
            .password-toggle {
                right: 12px;
                font-size: 0.95rem;
            }
            .login-footer a {
                font-size: 0.85rem;
            }
        }

        /* Animation d'entrée */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-container {
            animation: fadeInUp 0.6s ease;
        }

        /* Styles pour le formulaire bloqué */
        .form-blocked {
            pointer-events: none;
            opacity: 0.5;
            position: relative;
        }

        .form-blocked::after {
            content: '🔒';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            z-index: 1000;
        }

        .countdown-display {
            font-size: 1.2rem;
            font-weight: bold;
            color: #dc3545;
            text-align: center;
            margin: 1rem 0;
            padding: 1rem;
            background: #fee;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="{{ asset('img/alshifa.png') }}" alt="Al Shifa Hospital">
        </div>
        
        <div class="login-body">
            <!-- Messages d'erreur Laravel -->
            @if ($errors->any())
                <div class="alert alert-danger" role="alert" id="errorAlert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    @foreach ($errors->all() as $error)
                        <div id="errorMessage">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Messages de succès -->
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Messages d'information -->
            @if (session('info'))
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    {{ session('info') }}
                </div>
            @endif

            <form id="loginForm" action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="form-group">
                    <i class="fas fa-envelope form-icon"></i>
                    <input type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           id="email"
                           name="email"
                           placeholder="Email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email">
                </div>

                <div class="form-group">
                    <i class="fas fa-lock form-icon"></i>
                    <input type="password"
                           class="form-control @error('password') is-invalid @enderror"
                           id="password"
                           name="password"
                           placeholder="Mot de passe"
                           required
                           autocomplete="current-password">
                    <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                </div>

                <div class="form-check">
                    <input class="form-check-input" 
                           type="checkbox" 
                           id="remember" 
                           name="remember">
                    <label class="form-check-label" for="remember">
                        Se souvenir de moi
                    </label>
                </div>

                <button type="submit" class="btn btn-login" id="submitBtn">
                    <span>Se connecter</span>
                    <span class="spinner"></span>
                </button>
            </form>

             <div class="reset-footer">
                <p style="color: #999; font-size: 0.85rem; margin: 0;">
                    Tous droits sont réservés au concepteur DSI : DEV/DBA
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Détection du blocage RateLimiter et démarrage du compte à rebours
        document.addEventListener('DOMContentLoaded', function() {
            const errorMessage = document.getElementById('errorMessage');

            if (errorMessage) {
                const message = errorMessage.textContent;
                const match = message.match(/(\d+)\s+secondes?/);

                if (match) {
                    const seconds = parseInt(match[1]);
                    console.log('Blocage détecté:', seconds, 'secondes');
                    startLockdown(seconds);
                }
            }
        });

        function startLockdown(seconds) {
            const loginForm = document.getElementById('loginForm');
            const emailField = document.getElementById('email');
            const passwordField = document.getElementById('password');
            const submitBtn = document.getElementById('submitBtn');
            const errorAlert = document.getElementById('errorAlert');

            // Bloquer le formulaire visuellement
            loginForm.classList.add('form-blocked');
            emailField.disabled = true;
            passwordField.disabled = true;
            submitBtn.disabled = true;

            // Créer un élément de compte à rebours
            const countdownDiv = document.createElement('div');
            countdownDiv.className = 'countdown-display';
            countdownDiv.id = 'countdownDisplay';
            errorAlert.after(countdownDiv);

            let remainingSeconds = seconds;

            // Fonction de mise à jour du compte à rebours
            const countdown = setInterval(() => {
                countdownDiv.innerHTML = `
                    <i class="fas fa-lock me-2"></i>
                    Formulaire bloqué pendant <strong>${remainingSeconds}</strong> seconde${remainingSeconds > 1 ? 's' : ''}
                `;

                remainingSeconds--;

                if (remainingSeconds < 0) {
                    clearInterval(countdown);

                    // Débloquer le formulaire
                    loginForm.classList.remove('form-blocked');
                    emailField.disabled = false;
                    passwordField.disabled = false;
                    submitBtn.disabled = false;

                    // Supprimer le compte à rebours
                    countdownDiv.remove();

                    // Mettre à jour le message d'erreur
                    errorAlert.innerHTML = `
                        <i class="fas fa-check-circle me-2"></i>
                        <div>Vous pouvez maintenant réessayer de vous connecter.</div>
                    `;
                    errorAlert.classList.remove('alert-danger');
                    errorAlert.classList.add('alert-success');

                    // Masquer le message après 3 secondes
                    setTimeout(() => {
                        errorAlert.style.display = 'none';
                    }, 3000);
                }
            }, 1000);
        }

        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);

            // Toggle icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form submission avec animation de chargement
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const errorAlert = document.getElementById('errorAlert');

        loginForm.addEventListener('submit', function(e) {
            // Validation côté client
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                showError('Veuillez remplir tous les champs');
                return;
            }

            // Email validation
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                e.preventDefault();
                showError('Veuillez entrer une adresse email valide');
                return;
            }

            // Afficher le spinner de chargement
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            // Le formulaire sera soumis normalement vers Laravel
        });

        function showError(message) {
            const errorMessage = document.getElementById('errorMessage');
            errorMessage.textContent = message;
            errorAlert.classList.remove('d-none');
            
            // Masquer l'erreur après 5 secondes
            setTimeout(() => {
                errorAlert.classList.add('d-none');
            }, 5000);
        }

        // Animation au focus des champs
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'scale(1.02)';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'scale(1)';
            });
        });

        // Détection de la touche Entrée
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && !submitBtn.disabled) {
                loginForm.dispatchEvent(new Event('submit'));
            }
        });

        
    </script>
</body>
</html>