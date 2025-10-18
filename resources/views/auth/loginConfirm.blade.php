
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe</title>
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

        .reset-container {
            width: 100%;
            max-width: 450px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(175, 141, 120, 0.3);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .reset-container:hover {
            transform: translateY(-5px);
        }

        .reset-header {
            background: linear-gradient(135deg, #af8d78, #c5a08c);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
        }

        .reset-header h2 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .reset-header p {
            font-size: 0.95rem;
            opacity: 0.95;
            margin: 0;
        }

        .reset-body {
            padding: 2.5rem 2rem;
        }

        .invalid-feedback {
            position: absolute;
            bottom: -20px;
            left: 0;
            font-size: 0.8rem;
            color: #dc3545;
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-group.has-error {
            margin-bottom: 2.5rem; /* Plus d'espace quand il y a une erreur */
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
            top: 27.5px; /* Position fixe au milieu de l'input de 55px */
            transform: translateY(-50%);
            color: #af8d78;
            font-size: 1.1rem;
            z-index: 10;
        }

        .password-toggle {
            position: absolute;
            right: 18px;
            top: 27.5px; /* Position fixe au milieu de l'input de 55px */
            transform: translateY(-50%);
            color: #999;
            cursor: pointer;
            font-size: 1.1rem;
            transition: color 0.3s ease;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #af8d78;
        }

        .btn-reset {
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

        .btn-reset:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(175, 141, 120, 0.3);
            background: linear-gradient(135deg, #9b7968, #af8d78);
        }

        .btn-reset:active {
            transform: translateY(0);
        }

        .btn-back {
            width: 100%;
            height: 45px;
            background: transparent;
            border: 2px solid #af8d78;
            border-radius: 12px;
            color: #af8d78;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 0.8rem;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #af8d78;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(175, 141, 120, 0.2);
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

        .password-strength {
            margin-top: 0.5rem;
            height: 5px;
            background: #e0e0e0;
            border-radius: 3px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 3px;
        }

        .strength-weak { background: #dc3545; width: 33%; }
        .strength-medium { background: #ffc107; width: 66%; }
        .strength-strong { background: #28a745; width: 100%; }

        .password-requirements {
            margin-top: 1rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            font-size: 0.85rem;
        }

        .requirement {
            color: #666;
            margin-bottom: 0.3rem;
            transition: color 0.3s ease;
        }

        .requirement.valid {
            color: #28a745;
        }

        .requirement i {
            width: 20px;
            margin-right: 5px;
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

        .btn-reset.loading .spinner {
            display: inline-block;
        }

        /* Responsive Design */
        
        /* Écrans 4K et Ultra-Larges (3840px et plus) */
        @media (min-width: 3840px) {
            .reset-container {
                max-width: 600px;
            }
            .reset-header h2 {
                font-size: 2.8rem;
            }
            .form-control, .btn-reset {
                height: 70px;
                font-size: 1.3rem;
            }
            .form-icon {
                font-size: 1.4rem;
            }
        }

        /* Desktop Large (1920px - 3839px) */
        @media (min-width: 1920px) and (max-width: 3839px) {
            .reset-container {
                max-width: 500px;
            }
            .reset-header h2 {
                font-size: 2.3rem;
            }
            .form-control, .btn-reset {
                height: 60px;
                font-size: 1.1rem;
            }
        }

        /* Desktop Standard (1200px - 1919px) */
        @media (min-width: 1200px) and (max-width: 1919px) {
            .reset-container {
                max-width: 450px;
            }
        }

        /* Tablettes paysage (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199px) {
            .reset-container {
                max-width: 420px;
            }
        }

        /* Tablettes portrait (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            .reset-container {
                max-width: 400px;
            }
            .reset-header {
                padding: 2rem 1.5rem;
            }
            .reset-body {
                padding: 2rem 1.5rem;
            }
        }

        /* Mobiles larges (576px - 767px) */
        @media (min-width: 576px) and (max-width: 767px) {
            .reset-container {
                max-width: 380px;
            }
            .reset-header h2 {
                font-size: 1.8rem;
            }
            .form-control, .btn-reset {
                height: 50px;
            }
        }

        /* Mobiles standards (480px - 575px) */
        @media (min-width: 480px) and (max-width: 575px) {
            .reset-container {
                max-width: 350px;
            }
            .reset-header h2 {
                font-size: 1.7rem;
            }
            .reset-header {
                padding: 1.8rem 1.5rem;
            }
            .reset-body {
                padding: 1.8rem 1.5rem;
            }
        }

        /* Petits mobiles (320px - 479px) */
        @media (min-width: 320px) and (max-width: 479px) {
            body {
                padding: 15px;
            }
            .reset-container {
                max-width: 100%;
                border-radius: 15px;
            }
            .reset-header {
                padding: 1.5rem 1.2rem;
            }
            .reset-header h2 {
                font-size: 1.5rem;
            }
            .reset-header p {
                font-size: 0.85rem;
            }
            .reset-body {
                padding: 1.5rem 1.2rem;
            }
            .form-control {
                height: 48px;
                font-size: 0.95rem;
                padding-left: 45px;
            }
            .btn-reset, .btn-back {
                height: 48px;
                font-size: 1rem;
            }
            .form-icon {
                left: 15px;
                top: 24px; /* Position fixe pour mobile */
                font-size: 1rem;
            }
            .password-toggle {
                right: 15px;
                top: 24px; /* Position fixe pour mobile */
                font-size: 1rem;
            }
            .password-requirements {
                font-size: 0.8rem;
                padding: 0.8rem;
            }
        }

        /* Très petits écrans (moins de 320px) */
        @media (max-width: 319px) {
            body {
                padding: 10px;
            }
            .reset-container {
                max-width: 100%;
                border-radius: 12px;
            }
            .reset-header {
                padding: 1.2rem 1rem;
            }
            .reset-header h2 {
                font-size: 1.3rem;
            }
            .reset-header p {
                font-size: 0.8rem;
            }
            .reset-body {
                padding: 1.2rem 1rem;
            }
            .form-control {
                height: 45px;
                font-size: 0.9rem;
                padding-left: 40px;
            }
            .btn-reset, .btn-back {
                height: 45px;
                font-size: 0.95rem;
            }
            .form-icon {
                left: 12px;
                top: 22.5px; /* Position fixe pour très petit mobile */
                font-size: 0.95rem;
            }
            .password-toggle {
                right: 12px;
                top: 22.5px; /* Position fixe pour très petit mobile */
                font-size: 0.95rem;
            }
            .reset-footer p {
                font-size: 0.75rem;
            }
            .password-requirements {
                font-size: 0.75rem;
                padding: 0.7rem;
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

        .reset-container {
            animation: fadeInUp 0.6s ease;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="reset-header">
            <h2>Réinitialisation</h2>
            <p>Créez votre nouveau mot de passe sécurisé</p>
        </div>
        
        <div class="reset-body">
            <!-- Messages d'erreur Laravel -->
            @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Message de succès -->
            @if(session('success'))
                <div class="alert alert-success" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Message d'erreur caché pour JavaScript -->
            <div class="alert alert-danger d-none" id="errorAlert" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <span id="errorMessage">Erreur lors de la réinitialisation</span>
            </div>

            <form id="resetForm" action="{{ route('loginConfirm.submit') }}" method="POST">
                @csrf
                
                <!-- Mot de passe temporaire -->
                <div class="form-group">
                    <i class="fas fa-key form-icon"></i>
                    <input type="password"
                           class="form-control @error('password_temp') is-invalid @enderror"
                           id="password_temp"
                           name="password_temp"
                           placeholder="Mot de passe temporaire"
                           required
                           autocomplete="current-password">
                    <i class="fas fa-eye password-toggle" data-target="password_temp"></i>
                    @error('password_temp')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Nouveau mot de passe -->
                <div class="form-group">
                    <i class="fas fa-lock form-icon"></i>
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Nouveau mot de passe" 
                           required 
                           autocomplete="new-password">
                    <i class="fas fa-eye password-toggle" data-target="password"></i>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                    <div class="password-strength d-none" id="passwordStrength">
                        <div class="password-strength-bar" id="strengthBar"></div>
                    </div>
                </div>

                <!-- Confirmer le nouveau mot de passe -->
                <div class="form-group">
                    <i class="fas fa-lock-open form-icon"></i>
                    <input type="password" 
                           class="form-control @error('password_confirmation') is-invalid @enderror" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Confirmer le mot de passe" 
                           required 
                           autocomplete="new-password">
                    <i class="fas fa-eye password-toggle" data-target="password_confirmation"></i>
                    @error('password_confirmation')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <!-- Exigences du mot de passe -->
                <div class="password-requirements">
                    <div class="requirement" id="length">
                        <i class="fas fa-times-circle"></i>
                        Au moins 12 caractères
                    </div>
                    <div class="requirement" id="uppercase">
                        <i class="fas fa-times-circle"></i>
                        Une lettre majuscule
                    </div>
                    <div class="requirement" id="lowercase">
                        <i class="fas fa-times-circle"></i>
                        Une lettre minuscule
                    </div>
                    <div class="requirement" id="number">
                        <i class="fas fa-times-circle"></i>
                        Un chiffre
                    </div>
                    <div class="requirement" id="special">
                        <i class="fas fa-times-circle"></i>
                        Un caractère spécial (!@#$%^&*)
                    </div>
                </div>

                <button type="submit" class="btn btn-reset" id="submitBtn">
                    <span>Réinitialiser le mot de passe</span>
                    <span class="spinner"></span>
                </button>
            </form>

            <div class="reset-footer">
                <p style="color: #999; font-size: 0.85rem; margin: 0;">
                    Tous droits sont réservés au concepteur DSI:DEV/DBA
                </p>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password visibility pour tous les champs
        const toggleButtons = document.querySelectorAll('.password-toggle');
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const passwordField = document.getElementById(targetId);
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                
                // Toggle icon
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        });

        // Validation du mot de passe en temps réel
        const passwordInput = document.getElementById('password');
        const passwordStrength = document.getElementById('passwordStrength');
        const strengthBar = document.getElementById('strengthBar');
        const requirements = {
            length: document.getElementById('length'),
            uppercase: document.getElementById('uppercase'),
            lowercase: document.getElementById('lowercase'),
            number: document.getElementById('number'),
            special: document.getElementById('special')
        };

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            // Vérifier la longueur (12 caractères minimum)
            if (password.length >= 12) {
                requirements.length.classList.add('valid');
                requirements.length.querySelector('i').className = 'fas fa-check-circle';
                strength++;
            } else {
                requirements.length.classList.remove('valid');
                requirements.length.querySelector('i').className = 'fas fa-times-circle';
            }
            
            // Vérifier majuscule
            if (/[A-Z]/.test(password)) {
                requirements.uppercase.classList.add('valid');
                requirements.uppercase.querySelector('i').className = 'fas fa-check-circle';
                strength++;
            } else {
                requirements.uppercase.classList.remove('valid');
                requirements.uppercase.querySelector('i').className = 'fas fa-times-circle';
            }
            
            // Vérifier minuscule
            if (/[a-z]/.test(password)) {
                requirements.lowercase.classList.add('valid');
                requirements.lowercase.querySelector('i').className = 'fas fa-check-circle';
                strength++;
            } else {
                requirements.lowercase.classList.remove('valid');
                requirements.lowercase.querySelector('i').className = 'fas fa-times-circle';
            }
            
            // Vérifier chiffre
            if (/[0-9]/.test(password)) {
                requirements.number.classList.add('valid');
                requirements.number.querySelector('i').className = 'fas fa-check-circle';
                strength++;
            } else {
                requirements.number.classList.remove('valid');
                requirements.number.querySelector('i').className = 'fas fa-times-circle';
            }
            
            // Vérifier caractère spécial
            if (/[!@#$%^&*]/.test(password)) {
                requirements.special.classList.add('valid');
                requirements.special.querySelector('i').className = 'fas fa-check-circle';
                strength++;
            } else {
                requirements.special.classList.remove('valid');
                requirements.special.querySelector('i').className = 'fas fa-times-circle';
            }
            
            // Afficher la barre de force
            if (password.length > 0) {
                passwordStrength.classList.remove('d-none');
                
                // Mettre à jour la barre selon la force
                strengthBar.className = 'password-strength-bar';
                if (strength <= 2) {
                    strengthBar.classList.add('strength-weak');
                } else if (strength <= 4) {
                    strengthBar.classList.add('strength-medium');
                } else {
                    strengthBar.classList.add('strength-strong');
                }
            } else {
                passwordStrength.classList.add('d-none');
            }
        });

        // Validation de la confirmation du mot de passe
        const confirmInput = document.getElementById('password_confirmation');
        confirmInput.addEventListener('input', function() {
            const formGroup = this.parentElement;
            
            if (this.value !== passwordInput.value && this.value.length > 0) {
                this.classList.add('is-invalid');
                formGroup.classList.add('has-error');
                
                // Supprimer l'ancien message d'erreur s'il existe
                const existingFeedback = formGroup.querySelector('.invalid-feedback.dynamic');
                if (existingFeedback) {
                    existingFeedback.remove();
                }
                
                // Créer un nouveau message d'erreur
                const feedback = document.createElement('span');
                feedback.className = 'invalid-feedback dynamic';
                feedback.style.display = 'block';
                feedback.innerHTML = '<strong>Les mots de passe ne correspondent pas</strong>';
                formGroup.appendChild(feedback);
            } else {
                this.classList.remove('is-invalid');
                formGroup.classList.remove('has-error');
                const feedback = formGroup.querySelector('.invalid-feedback.dynamic');
                if (feedback) feedback.remove();
            }
        });

        // Form submission avec animation de chargement
        const resetForm = document.getElementById('resetForm');
        const submitBtn = document.getElementById('submitBtn');
        const errorAlert = document.getElementById('errorAlert');

        resetForm.addEventListener('submit', function(e) {
            // Vérifier que les mots de passe correspondent
            if (passwordInput.value !== confirmInput.value) {
                e.preventDefault();
                showError('Les mots de passe ne correspondent pas');
                return;
            }
            
            // Vérifier la force du mot de passe
            const validRequirements = document.querySelectorAll('.requirement.valid').length;
            if (validRequirements < 5) {
                e.preventDefault();
                showError('Le mot de passe ne respecte pas tous les critères de sécurité');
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

        // Auto-hide des messages d'alerte après 5 secondes
        window.addEventListener('load', function() {
            const alerts = document.querySelectorAll('.alert:not(#errorAlert)');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 500);
                }, 5000);
            });
        });
    </script>
</body>
</html>
