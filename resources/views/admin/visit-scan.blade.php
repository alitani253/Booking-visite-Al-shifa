<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Visite - Hôpital Al Shifa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }
        .animate-slide-in {
            animation: slideIn 0.5s ease-out;
        }
        .animate-pulse-slow {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 50%, #D2691E 100%);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-4xl">
        <!-- Header -->
        <div class="text-center mb-8 animate-slide-in">
            <div class="inline-block gradient-bg rounded-2xl p-6 shadow-2xl mb-4">
                <h1 class="text-3xl font-bold text-white">🏥 Hôpital Al Shifa</h1>
                <p class="text-white/90 mt-2">Système de Scan QR Code</p>
            </div>
        </div>

        @if(isset($alreadyScanned) && $alreadyScanned)
            <!-- Already Scanned State -->
            <div class="animate-slide-in">
                <div class="bg-white rounded-3xl shadow-2xl p-8 border-4 border-orange-500">
                    <div class="text-center">
                        <div class="w-24 h-24 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-pulse-slow">
                            <svg class="w-16 h-16 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-orange-600 mb-4">⚠️ QR Code Déjà Scanné !</h2>
                        <p class="text-gray-700 text-lg mb-6">{{ $message }}</p>

                        <div class="bg-orange-50 border-l-4 border-orange-500 p-4 mb-6">
                            <p class="text-orange-700">
                                <strong>⚠️ Attention:</strong> Cette visite a déjà été marquée comme complétée. Aucune action supplémentaire n'a été effectuée et aucun email n'a été envoyé.
                            </p>
                        </div>

                        <div class="bg-gray-50 rounded-xl p-6 mb-6">
                            <h3 class="font-bold text-gray-800 mb-4">📋 Informations de la réservation</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                                <div>
                                    <p class="text-sm text-gray-600">Nom</p>
                                    <p class="font-bold text-gray-900">{{ $booking->visitor_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Statut</p>
                                    <p class="font-bold text-green-600">✓ COMPLETED</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Code de confirmation</p>
                                    <p class="font-mono font-bold text-gray-900">{{ $booking->confirmation_code }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Date de visite</p>
                                    <p class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($booking->visit_date)->format('d/m/Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Email</p>
                                    <p class="font-bold text-gray-900">{{ $booking->visitor_email }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Téléphone</p>
                                    <p class="font-bold text-gray-900">+253 {{ $booking->visitor_phone }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="inline-block bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-xl font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg text-center">
                                📋 Voir Détails Complets
                            </a>
                            <a href="{{ route('admin.dashboard') }}" class="inline-block bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 rounded-xl font-bold text-lg hover:from-gray-700 hover:to-gray-800 transition-all duration-300 shadow-lg text-center">
                                🏠 Retour au Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        @elseif(isset($error) && $error)
            <!-- Error State -->
            <div class="animate-slide-in">
                <div class="bg-white rounded-3xl shadow-2xl p-8 border-4 border-red-500">
                    <div class="text-center">
                        <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-16 h-16 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </div>
                        <h2 class="text-3xl font-bold text-red-600 mb-4">❌ Erreur</h2>
                        <p class="text-gray-700 text-lg mb-6">{{ $message }}</p>

                        @if(isset($notFound) && $notFound)
                            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                                <p class="text-red-700">
                                    <strong>Code non trouvé:</strong> Vérifiez que le QR code est valide.
                                </p>
                            </div>
                        @endif

                        @if(isset($booking))
                            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                                <h3 class="font-bold text-gray-800 mb-4">📋 Informations de la réservation</h3>
                                <div class="grid grid-cols-2 gap-4 text-left">
                                    <div>
                                        <p class="text-sm text-gray-600">Nom</p>
                                        <p class="font-bold text-gray-900">{{ $booking->visitor_name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Statut</p>
                                        <p class="font-bold text-red-600">{{ strtoupper($booking->status) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Code</p>
                                        <p class="font-mono font-bold text-gray-900">{{ $booking->confirmation_code }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">Date de visite</p>
                                        <p class="font-bold text-gray-900">{{ \Carbon\Carbon::parse($booking->visit_date)->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <a href="{{ route('admin.dashboard') }}" class="inline-block bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 rounded-xl font-bold text-lg hover:from-gray-700 hover:to-gray-800 transition-all duration-300 shadow-lg">
                            ← Retour au Dashboard
                        </a>
                    </div>
                </div>
            </div>

        @elseif(isset($success) && $success)
            <!-- Success State -->
            <div class="animate-slide-in">
                <div class="bg-white rounded-3xl shadow-2xl p-8 border-4 border-green-500">
                    <div class="text-center mb-8">
                        <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 animate-pulse-slow">
                            <svg class="w-16 h-16 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h2 class="text-4xl font-bold text-green-600 mb-2">✅ Visite Validée !</h2>
                        <p class="text-gray-600 text-lg">{{ $message }}</p>
                    </div>

                    <!-- Visitor Details -->
                    <div class="gradient-bg rounded-2xl p-6 mb-6 text-white">
                        <h3 class="text-2xl font-bold mb-4 text-center">👤 Détails du Visiteur</h3>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-white/20 rounded-lg p-4">
                                    <p class="text-white/80 text-sm mb-1">Nom Complet</p>
                                    <p class="text-white font-bold text-xl">{{ $booking->visitor_name }}</p>
                                </div>
                                <div class="bg-white/20 rounded-lg p-4">
                                    <p class="text-white/80 text-sm mb-1">Fonction</p>
                                    <p class="text-white font-bold text-xl">{{ $booking->job_function }}</p>
                                </div>
                                <div class="bg-white/20 rounded-lg p-4">
                                    <p class="text-white/80 text-sm mb-1">Email</p>
                                    <p class="text-white font-semibold">{{ $booking->visitor_email }}</p>
                                </div>
                                <div class="bg-white/20 rounded-lg p-4">
                                    <p class="text-white/80 text-sm mb-1">Téléphone</p>
                                    <p class="text-white font-semibold">+253 {{ $booking->visitor_phone }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Appointment Details -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 mb-6 border-2 border-blue-200">
                        <h3 class="text-2xl font-bold mb-4 text-blue-900 text-center">📅 Détails du Rendez-vous</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-white rounded-lg p-4 text-center shadow-sm">
                                <p class="text-gray-600 text-sm mb-1">Date de Visite</p>
                                <p class="text-blue-900 font-bold text-lg">{{ \Carbon\Carbon::parse($booking->visit_date)->translatedFormat('d F Y') }}</p>
                            </div>
                            <div class="bg-white rounded-lg p-4 text-center shadow-sm">
                                <p class="text-gray-600 text-sm mb-1">Créneau Horaire</p>
                                <p class="text-blue-900 font-bold text-lg">{{ $booking->timeSlot->name }}</p>
                            </div>
                            <div class="bg-white rounded-lg p-4 text-center shadow-sm">
                                <p class="text-gray-600 text-sm mb-1">Horaires</p>
                                <p class="text-blue-900 font-bold text-lg">{{ substr($booking->timeSlot->start_time, 0, 5) }} - {{ substr($booking->timeSlot->end_time, 0, 5) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Change Info -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    <strong>Statut mis à jour:</strong>
                                    <span class="line-through">{{ strtoupper($previousStatus) }}</span>
                                    →
                                    <span class="font-bold text-green-600">COMPLETED</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Email Sent Info -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-6 w-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>📧 Email envoyé:</strong> Un email de remerciement avec le lien vers le questionnaire de feedback a été envoyé à <strong>{{ $booking->visitor_email }}</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Confirmation Code -->
                    <div class="bg-gray-50 rounded-xl p-6 mb-6 text-center">
                        <p class="text-gray-600 mb-2">Code de Confirmation</p>
                        <p class="text-3xl font-mono font-bold text-gray-900 tracking-wider">{{ $booking->confirmation_code }}</p>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('admin.bookings.show', $booking->id) }}" class="inline-block bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-xl font-bold text-lg hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg text-center">
                            📋 Voir Détails Complets
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="inline-block bg-gradient-to-r from-gray-600 to-gray-700 text-white px-8 py-4 rounded-xl font-bold text-lg hover:from-gray-700 hover:to-gray-800 transition-all duration-300 shadow-lg text-center">
                            🏠 Retour au Dashboard
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <!-- Footer -->
        <div class="text-center mt-8 text-gray-600">
            <p class="text-sm">
                🔒 Page sécurisée - Accès réservé aux administrateurs
            </p>
            <p class="text-xs mt-2">
                Hôpital Al Shifa - Système de Gestion des Visites
            </p>
        </div>
    </div>
</body>
</html>
