<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion Administrateur - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
    <style>
        .brown-primary { color: #8B4513; }
        .bg-brown-primary { background-color: #8B4513; }
        .border-brown-primary { border-color: #8B4513; }
        .brown-gradient { background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%); }

        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
            background: linear-gradient(135deg, #f8f9fa 0%, #fff5e6 25%, #fffbf5 50%, #fff5e6 75%, #f8f9fa 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .grid-pattern {
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(139, 69, 19, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(139, 69, 19, 0.02) 1px, transparent 1px);
            background-size: 50px 50px;
            opacity: 0.4;
        }

        .floating-shape {
            position: absolute;
            opacity: 0.05;
            animation: float 8s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        .shape-1 {
            top: 10%;
            left: 10%;
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, #8B4513 0%, transparent 70%);
            border-radius: 50%;
        }

        .shape-2 {
            top: 60%;
            right: 15%;
            width: 120px;
            height: 120px;
            background: radial-gradient(circle, #A0522D 0%, transparent 70%);
            border-radius: 50%;
            animation-delay: 2s;
        }

        .login-card {
            position: relative;
            z-index: 10;
            background: white;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #8B4513;
        }

        .input-with-icon {
            padding-left: 48px;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-in-up {
            animation: slideInUp 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(139, 69, 19, 0.2);
        }

        /* Custom checkbox */
        .custom-checkbox {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .custom-checkbox:checked {
            background-color: #8B4513;
            border-color: #8B4513;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='white'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M5 13l4 4L19 7'%3E%3C/path%3E%3C/svg%3E");
            background-size: 16px;
            background-position: center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 py-8 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="grid-pattern"></div>
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
    </div>

    <div class="max-w-md w-full relative z-10 px-4 md:px-0">
        <!-- Logo and Title -->
        <div class="text-center mb-6 md:mb-8 fade-in">
            <div class="inline-block bg-gradient-to-br from-white to-amber-50/30 rounded-2xl md:rounded-3xl p-6 md:p-8 shadow-2xl hover:shadow-3xl hover:scale-105 transition-all duration-300 ring-2 ring-brown-primary/10 mb-4 md:mb-6">
                <img src="{{ asset('assets/alshifa.png') }}" alt="Hôpital Al Shifa" class="h-24 md:h-32 lg:h-40 mx-auto object-contain filter brightness-110 contrast-110">
            </div>
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold brown-primary mb-2">Administration</h1>
            <p class="text-gray-600 text-base md:text-lg">Nouvel Hôpital Al Shifa</p>
            <div class="flex items-center justify-center gap-2 mt-3">
                <div class="w-12 h-1 bg-brown-primary rounded-full"></div>
                <svg class="w-5 h-5 text-brown-primary" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                </svg>
                <div class="w-12 h-1 bg-brown-primary rounded-full"></div>
            </div>
        </div>

        <!-- Login Card -->
        <div class="login-card rounded-2xl md:rounded-3xl shadow-2xl overflow-hidden slide-in-up hover-lift">
            <!-- Card Header -->
            <div class="brown-gradient px-4 md:px-8 py-4 md:py-6 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 md:w-40 h-32 md:h-40 bg-white/10 rounded-full -mr-16 md:-mr-20 -mt-16 md:-mt-20"></div>
                <div class="absolute bottom-0 left-0 w-24 md:w-32 h-24 md:h-32 bg-white/10 rounded-full -ml-12 md:-ml-16 -mb-12 md:-mb-16"></div>
                <div class="relative flex items-center gap-3 md:gap-4">
                    <div class="bg-white/20 p-2 md:p-3 rounded-lg md:rounded-xl backdrop-blur-sm">
                        <svg class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl md:text-2xl lg:text-3xl font-bold text-white">Connexion</h2>
                        <p class="text-white/80 text-xs md:text-sm">Espace sécurisé</p>
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-4 md:p-8">

                <!-- Success Message -->
                @if (session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-start gap-3">
                        <svg class="w-6 h-6 text-green-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                        <div class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-red-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p class="text-red-700 font-medium">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-6">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Adresse email
                        </label>
                        <div class="relative">
                            <div class="input-icon">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                class="w-full input-with-icon py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-brown-primary/20 focus:border-brown-primary transition-all duration-300 text-gray-800 font-medium placeholder:text-gray-400 shadow-sm hover:border-brown-primary/50"
                                placeholder="admin@alshifa.dj"
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Mot de passe
                        </label>
                        <div class="relative">
                            <div class="input-icon">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                class="w-full input-with-icon py-4 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-brown-primary/20 focus:border-brown-primary transition-all duration-300 text-gray-800 font-medium placeholder:text-gray-400 shadow-sm hover:border-brown-primary/50"
                                placeholder="••••••••"
                            >
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input type="checkbox" name="remember" class="custom-checkbox">
                            <span class="text-sm text-gray-600 group-hover:text-gray-900 transition-colors">Se souvenir de moi</span>
                        </label>
                        <a href="#" class="text-sm font-medium text-brown-primary hover:text-brown-primary/80 transition-colors">
                            Mot de passe oublié ?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full brown-gradient text-white font-bold py-4 px-6 rounded-xl transition-all shadow-lg hover:shadow-2xl transform hover:-translate-y-1 flex items-center justify-center gap-3 group"
                    >
                        <span>Se connecter</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-6 md:mt-8 fade-in">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-4 md:px-6 py-2 md:py-3 bg-white/90 hover:bg-white text-brown-primary rounded-lg md:rounded-xl font-semibold shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5 group text-sm md:text-base">
                <svg class="w-4 h-4 md:w-5 md:h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Retour à l'accueil
            </a>
        </div>

        <!-- Default Credentials Info -->
        <div class="mt-6 md:mt-8 bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-brown-primary/20 rounded-xl md:rounded-2xl p-4 md:p-6 shadow-xl slide-in-up" style="animation-delay: 0.2s;">
            <div class="flex flex-col md:flex-row items-start gap-3 md:gap-4">
                <div class="bg-brown-primary/10 p-2 md:p-3 rounded-lg md:rounded-xl flex-shrink-0">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-brown-primary font-bold text-base md:text-lg mb-2 md:mb-3 flex items-center gap-2">
                        <span>💡</span>
                        Comptes de test
                    </p>

                    <!-- Super Admin -->
                    <div class="mb-3 md:mb-4 p-2 md:p-3 bg-gradient-to-r from-amber-100 to-orange-100 rounded-lg border-l-4 border-brown-primary">
                        <p class="font-bold text-brown-primary mb-1.5 md:mb-2 flex items-center gap-2 text-sm md:text-base">
                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Super Administrateur
                        </p>
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-600 min-w-[80px]">Email :</span>
                                <code class="flex-1 bg-white px-2 py-1 rounded font-mono text-xs text-brown-primary">superadmin@alshifa.dj</code>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-600 min-w-[80px]">Password :</span>
                                <code class="flex-1 bg-white px-2 py-1 rounded font-mono text-xs text-brown-primary">SuperAdmin@2025</code>
                            </div>
                        </div>
                    </div>

                    <!-- Admin -->
                    <div class="p-2 md:p-3 bg-blue-50 rounded-lg border-l-4 border-blue-400">
                        <p class="font-bold text-blue-700 mb-1.5 md:mb-2 flex items-center gap-2 text-sm md:text-base">
                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                            Administrateur
                        </p>
                        <div class="space-y-1.5">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-600 min-w-[80px]">Email :</span>
                                <code class="flex-1 bg-white px-2 py-1 rounded font-mono text-xs text-blue-700">admin@alshifa.dj</code>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-600 min-w-[80px]">Password :</span>
                                <code class="flex-1 bg-white px-2 py-1 rounded font-mono text-xs text-blue-700">Admin@2025</code>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 flex items-start gap-2 bg-yellow-50 border-l-4 border-yellow-400 p-3 rounded">
                        <svg class="w-5 h-5 text-yellow-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <p class="text-yellow-800 text-xs leading-relaxed">
                            <strong>Important :</strong> Pensez à changer le mot de passe après la première connexion pour sécuriser votre compte.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="fixed bottom-4 left-0 right-0 text-center z-20">
        <p class="text-gray-500 text-sm">
            &copy; 2025 <span class="font-semibold"> Djibouti - Hôpital Al Shifa</span>
        </p>
    </div>
</body>
</html>