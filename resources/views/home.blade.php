<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Hôpital Al Shifa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .brown-primary { color: #8B4513; }
        .bg-brown-primary { background-color: #8B4513; }
        .border-brown-primary { border-color: #8B4513; }
        .hover\:bg-brown-dark:hover { background-color: #704010; }
        .brown-gradient { background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%); }
        .brown-light { background-color: #D2691E; }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #8B4513 0%, #A0522D 100%);
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover { background: #704010; }

        /* Smooth animations */
        * { scroll-behavior: smooth; }

        /* Glass effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        /* Animated Background */
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        @keyframes slide {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }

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

        .animated-lines {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .line {
            position: absolute;
            background: linear-gradient(90deg, transparent, rgba(139, 69, 19, 0.1), transparent);
            animation: slide 8s linear infinite;
        }

        .line:nth-child(1) {
            top: 10%;
            height: 2px;
            width: 80%;
            animation-delay: 0s;
            animation-duration: 10s;
        }

        .line:nth-child(2) {
            top: 30%;
            height: 3px;
            width: 60%;
            animation-delay: 2s;
            animation-duration: 12s;
        }

        .line:nth-child(3) {
            top: 50%;
            height: 2px;
            width: 70%;
            animation-delay: 4s;
            animation-duration: 11s;
        }

        .line:nth-child(4) {
            top: 70%;
            height: 3px;
            width: 85%;
            animation-delay: 6s;
            animation-duration: 13s;
        }

        .line:nth-child(5) {
            top: 85%;
            height: 2px;
            width: 65%;
            animation-delay: 8s;
            animation-duration: 9s;
        }

        /* Floating shapes */
        .floating-shape {
            position: absolute;
            opacity: 0.05;
            animation: float 8s ease-in-out infinite;
        }

        .shape-1 {
            top: 10%;
            left: 10%;
            width: 80px;
            height: 80px;
            background: radial-gradient(circle, #8B4513 0%, transparent 70%);
            border-radius: 50%;
            animation-delay: 0s;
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

        .shape-3 {
            bottom: 20%;
            left: 20%;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, #8B4513 0%, transparent 70%);
            border-radius: 50%;
            animation-delay: 4s;
        }

        /* Card hover effects */
        .hover-card {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hover-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(139, 69, 19, 0.25);
        }

        /* Shimmer effect */
        .shimmer {
            background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.8) 50%, transparent 100%);
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }

        /* Content reveal animation */
        .reveal {
            animation: fadeIn 1s ease-out forwards;
        }

        /* Medical cross decoration */
        .medical-cross {
            position: absolute;
            font-size: 200px;
            color: rgba(139, 69, 19, 0.03);
            font-weight: bold;
            user-select: none;
            pointer-events: none;
        }

        .cross-1 {
            top: 5%;
            right: 10%;
            animation: pulse 6s ease-in-out infinite;
        }

        .cross-2 {
            bottom: 10%;
            left: 5%;
            animation: pulse 8s ease-in-out infinite;
            animation-delay: 3s;
        }

        /* Grid pattern overlay */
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

        /* Language Dropdown Styles */
        .lang-dropdown {
            position: relative;
        }

        .lang-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            margin-top: 0.75rem;
            min-width: 200px;
            background: linear-gradient(135deg, #ffffff 0%, #fffbf5 100%);
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(139, 69, 19, 0.2);
            border: 2px solid rgba(139, 69, 19, 0.1);
            backdrop-filter: blur(10px);
            overflow: hidden;
            transform: translateY(-10px);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .lang-dropdown.open .lang-dropdown-menu {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }

        .lang-item {
            padding: 0.875rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            border-bottom: 1px solid rgba(139, 69, 19, 0.05);
        }

        .lang-item:last-child {
            border-bottom: none;
        }

        .lang-item:hover {
            background: linear-gradient(90deg, rgba(139, 69, 19, 0.08) 0%, rgba(139, 69, 19, 0.03) 100%);
            padding-left: 1.5rem;
        }

        .lang-item.active {
            background: linear-gradient(90deg, rgba(139, 69, 19, 0.12) 0%, rgba(139, 69, 19, 0.05) 100%);
            font-weight: 600;
        }

        .lang-item.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: #8B4513;
        }

        .flag-svg {
            width: 32px;
            height: 24px;
            border-radius: 4px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
        }

        .lang-current {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            background: linear-gradient(135deg, #ffffff 0%, #fffbf5 100%);
            border: 2px solid rgba(139, 69, 19, 0.15);
            border-radius: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.1);
        }

        .lang-current:hover {
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.2);
            transform: translateY(-2px);
            border-color: rgba(139, 69, 19, 0.3);
        }

        .chevron-icon {
            transition: transform 0.3s ease;
        }

        .lang-dropdown.open .chevron-icon {
            transform: rotate(180deg);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .lang-dropdown-menu.show {
            animation: slideIn 0.3s ease forwards;
        }

        /* Time Slot Card Styles */
        .time-slot-card {
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: linear-gradient(135deg, #ffffff 0%, #fffbf5 100%);
        }

        .time-slot-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(139, 69, 19, 0.05), transparent);
            transition: left 0.6s ease;
        }

        .time-slot-card:hover::before {
            left: 100%;
        }

        .time-slot-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(139, 69, 19, 0.2);
        }

        .time-slot-card.selected {
            background: linear-gradient(135deg, #ffffff 0%, #fef9f5 100%);
            box-shadow: 0 15px 35px rgba(139, 69, 19, 0.3);
            transform: translateY(-4px) scale(1.03);
        }

        .time-slot-card.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            filter: grayscale(50%);
        }

        .time-slot-card.disabled:hover {
            transform: none;
            box-shadow: none;
        }

        .time-icon-wrapper {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .time-icon-wrapper::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(139, 69, 19, 0.1);
            border-radius: 50%;
            animation: pulse-ring 2s infinite;
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.8);
                opacity: 1;
            }
            100% {
                transform: scale(1.4);
                opacity: 0;
            }
        }

        .availability-badge {
            position: relative;
            overflow: hidden;
        }

        .availability-badge::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shimmer-badge 3s infinite;
        }

        @keyframes shimmer-badge {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .slot-time-text {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Custom Alert Modal */
        .alert-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            animation: fadeInOverlay 0.3s ease;
        }

        @keyframes fadeInOverlay {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .alert-modal {
            background: white;
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
            animation: slideInAlert 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform-origin: center;
        }

        @keyframes slideInAlert {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .alert-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            padding: 1.5rem;
            color: white;
        }

        .alert-header.error {
            background: linear-gradient(135deg, #DC2626 0%, #EF4444 100%);
        }

        .alert-header.success {
            background: linear-gradient(135deg, #059669 0%, #10B981 100%);
        }

        .alert-header.warning {
            background: linear-gradient(135deg, #D97706 0%, #F59E0B 100%);
        }

        .alert-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            animation: bounceIn 0.6s ease;
        }

        @keyframes bounceIn {
            0% { transform: scale(0); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .alert-body {
            padding: 2rem;
            text-align: center;
        }

        .alert-actions {
            padding: 1.5rem;
            background: #f9fafb;
            display: flex;
            gap: 0.75rem;
            justify-content: center;
        }

        .alert-btn {
            padding: 0.75rem 2rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            font-size: 1rem;
        }

        .alert-btn-primary {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.3);
        }

        .alert-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.4);
        }

        .alert-btn-secondary {
            background: white;
            color: #6b7280;
            border: 2px solid #e5e7eb;
        }

        .alert-btn-secondary:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }

        /* Chatbot Styles */
        .chatbot-button {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            box-shadow: 0 8px 30px rgba(139, 69, 19, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 3px solid rgba(255, 255, 255, 0.9);
        }

        .chatbot-button:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 40px rgba(139, 69, 19, 0.6);
        }

        .chatbot-button.active {
            transform: scale(0.9);
        }

        .chatbot-pulse {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: rgba(139, 69, 19, 0.4);
            animation: pulse-wave 2s infinite;
        }

        @keyframes pulse-wave {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            100% {
                transform: scale(1.6);
                opacity: 0;
            }
        }

        .chatbot-window {
            position: fixed;
            bottom: 120px;
            right: 30px;
            width: 400px;
            max-width: calc(100vw - 60px);
            height: 550px;
            max-height: calc(100vh - 180px);
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            z-index: 999;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform-origin: bottom right;
            animation: chatbotSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes chatbotSlideIn {
            from {
                opacity: 0;
                transform: scale(0.8) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .chatbot-header {
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            padding: 20px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid rgba(255, 255, 255, 0.2);
        }

        .chatbot-header-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .chatbot-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .chatbot-close-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .chatbot-close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .chatbot-body {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
            background: linear-gradient(to bottom, #f9fafb 0%, #ffffff 100%);
        }

        .chatbot-form-group {
            margin-bottom: 20px;
        }

        .chatbot-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #374151;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chatbot-input, .chatbot-textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .chatbot-input:focus, .chatbot-textarea:focus {
            outline: none;
            border-color: #8B4513;
            box-shadow: 0 0 0 4px rgba(139, 69, 19, 0.1);
        }

        .chatbot-textarea {
            min-height: 140px;
            resize: vertical;
            font-family: inherit;
        }

        .chatbot-submit-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .chatbot-submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 69, 19, 0.4);
        }

        .chatbot-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .chatbot-success-message {
            text-align: center;
            padding: 30px;
        }

        .chatbot-success-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: successPop 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes successPop {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            50% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .chatbot-char-count {
            text-align: right;
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
        }

        .chatbot-char-count.warning {
            color: #f59e0b;
        }

        .chatbot-char-count.danger {
            color: #ef4444;
        }

        /* Mobile Responsive */
        @media (max-width: 640px) {
            .chatbot-button {
                bottom: 20px;
                right: 20px;
                width: 60px;
                height: 60px;
            }

            .chatbot-window {
                bottom: 100px;
                right: 20px;
                width: calc(100vw - 40px);
                height: calc(100vh - 140px);
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Animated Background -->
    <div class="animated-bg">
        <!-- Grid Pattern -->
        <div class="grid-pattern"></div>

        <!-- Animated Lines -->
        <div class="animated-lines">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>

        <!-- Floating Shapes -->
        <div class="floating-shape shape-1"></div>
        <div class="floating-shape shape-2"></div>
        <div class="floating-shape shape-3"></div>

        <!-- Medical Cross Decorations -->
        <div class="medical-cross cross-1">+</div>
        <div class="medical-cross cross-2">+</div>
    </div>

    <!-- Hero Section with Background Image -->
    <div x-data="homeApp()" :class="{ 'rtl': language === 'ar' }" class="flex-1 relative z-10">

        <!-- Custom Alert Modal -->
        <div x-show="showAlert" x-cloak class="alert-overlay" @click.self="closeAlert()">
            <div class="alert-modal">
                <div class="alert-header" :class="alertType">
                    <svg x-show="alertType === 'error'" class="alert-icon text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <svg x-show="alertType === 'success'" class="alert-icon text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <svg x-show="alertType === 'warning'" class="alert-icon text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="alert-body">
                    <h3 class="text-2xl font-bold text-gray-800 mb-3" x-text="alertTitle"></h3>
                    <p class="text-gray-600 text-lg" x-html="alertMessage"></p>
                </div>
                <div class="alert-actions">
                    <button @click="closeAlert()" class="alert-btn alert-btn-primary" x-text="alertButtonText"></button>
                </div>
            </div>
        </div>

        <!-- Language Switcher Dropdown -->
        <div class="absolute top-6 right-6 z-20" x-data="{ dropdownOpen: false }" @click.away="dropdownOpen = false">
            <div class="lang-dropdown" :class="{ 'open': dropdownOpen }">
                <!-- Current Language Button -->
                <button @click="dropdownOpen = !dropdownOpen" class="lang-current">
                    <svg x-show="language === 'fr'" class="flag-svg" viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">
                        <rect fill="#ED2939" width="900" height="600"/>
                        <rect fill="#fff" width="600" height="600"/>
                        <rect fill="#002395" width="300" height="600"/>
                    </svg>
                    <svg x-show="language === 'ar'" class="flag-svg" viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">
                        <rect fill="#006C35" width="900" height="600"/>
                        <g fill="#fff">
                            <text x="150" y="300" font-size="120" font-weight="bold" font-family="Arial">لا إله إلا الله</text>
                            <text x="150" y="380" font-size="100" font-weight="bold" font-family="Arial">محمد رسول الله</text>
                            <path d="M150,420 L250,420 L250,480 L200,500 L150,480 Z" fill="#fff"/>
                        </g>
                    </svg>
                    <svg x-show="language === 'en'" class="flag-svg" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg">
                        <clipPath id="s"><path d="M0,0 v30 h60 v-30 z"/></clipPath>
                        <clipPath id="t"><path d="M30,15 h30 v15 z v-15 h-30 z h-30 v15 z v-15 h30 z"/></clipPath>
                        <g clip-path="url(#s)"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/>
                        <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/>
                        <path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t)" stroke="#C8102E" stroke-width="4"/>
                        <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/>
                        <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></g>
                    </svg>
                    <svg x-show="language === 'zh'" class="flag-svg" viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">
                        <rect fill="#DE2910" width="900" height="600"/>
                        <polygon fill="#FFDE00" points="150,150 175,220 250,220 190,265 215,335 150,290 85,335 110,265 50,220 125,220"/>
                    </svg>
                    <span class="font-semibold text-gray-700" x-text="language === 'fr' ? 'Français' : language === 'ar' ? 'العربية' : language === 'zh' ? '中文' : 'English'"></span>
                    <svg class="chevron-icon w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div class="lang-dropdown-menu">
                    <!-- French -->
                    <div @click="language = 'fr'; dropdownOpen = false" class="lang-item" :class="{ 'active': language === 'fr' }">
                        <svg class="flag-svg" viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">
                            <rect fill="#ED2939" width="900" height="600"/>
                            <rect fill="#fff" width="600" height="600"/>
                            <rect fill="#002395" width="300" height="600"/>
                        </svg>
                        <div class="flex flex-col">
                            <span class="font-semibold text-gray-800">Français</span>
                            <span class="text-xs text-gray-500">French</span>
                        </div>
                        <svg x-show="language === 'fr'" class="w-5 h-5 text-brown-primary ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>

                    <!-- Arabic -->
                    <div @click="language = 'ar'; dropdownOpen = false" class="lang-item" :class="{ 'active': language === 'ar' }">
                        <svg class="flag-svg" viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">
                            <rect fill="#006C35" width="900" height="600"/>
                            <g fill="#fff">
                                <text x="150" y="300" font-size="120" font-weight="bold" font-family="Arial">لا إله إلا الله</text>
                                <text x="150" y="380" font-size="100" font-weight="bold" font-family="Arial">محمد رسول الله</text>
                                <path d="M150,420 L250,420 L250,480 L200,500 L150,480 Z" fill="#fff"/>
                            </g>
                        </svg>
                        <div class="flex flex-col">
                            <span class="font-semibold text-gray-800">العربية</span>
                            <span class="text-xs text-gray-500">Arabic</span>
                        </div>
                        <svg x-show="language === 'ar'" class="w-5 h-5 text-brown-primary ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>

                    <!-- English -->
                    <div @click="language = 'en'; dropdownOpen = false" class="lang-item" :class="{ 'active': language === 'en' }">
                        <svg class="flag-svg" viewBox="0 0 60 30" xmlns="http://www.w3.org/2000/svg">
                            <clipPath id="s2"><path d="M0,0 v30 h60 v-30 z"/></clipPath>
                            <clipPath id="t2"><path d="M30,15 h30 v15 z v-15 h-30 z h-30 v15 z v-15 h30 z"/></clipPath>
                            <g clip-path="url(#s2)"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/>
                            <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/>
                            <path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t2)" stroke="#C8102E" stroke-width="4"/>
                            <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/>
                            <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></g>
                        </svg>
                        <div class="flex flex-col">
                            <span class="font-semibold text-gray-800">English</span>
                            <span class="text-xs text-gray-500">English</span>
                        </div>
                        <svg x-show="language === 'en'" class="w-5 h-5 text-brown-primary ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>

                    <!-- Chinese -->
                    <div @click="language = 'zh'; dropdownOpen = false" class="lang-item" :class="{ 'active': language === 'zh' }">
                        <svg class="flag-svg" viewBox="0 0 900 600" xmlns="http://www.w3.org/2000/svg">
                            <rect fill="#DE2910" width="900" height="600"/>
                            <polygon fill="#FFDE00" points="150,150 175,220 250,220 190,265 215,335 150,290 85,335 110,265 50,220 125,220"/>
                        </svg>
                        <div class="flex flex-col">
                            <span class="font-semibold text-gray-800">中文</span>
                            <span class="text-xs text-gray-500">Chinese</span>
                        </div>
                        <svg x-show="language === 'zh'" class="w-5 h-5 text-brown-primary ml-auto" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content - Two Column Layout -->
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center min-h-[85vh]">

                <!-- Left Column - Hero Content -->
                <div class="text-center lg:text-left space-y-8" x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)">
                    <!-- Logo -->
                    <div class="mb-8" x-show="show" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0 -translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="inline-block bg-gradient-to-br from-white to-amber-50/30 rounded-3xl p-8 shadow-2xl hover:shadow-3xl hover:scale-105 transition-all duration-300 ring-2 ring-brown-primary/10">
                            <img src="{{ asset('assets/alshifa.png') }}" alt="Hôpital Al Shifa" class="h-40 md:h-52 lg:h-56 mx-auto object-contain filter brightness-110 contrast-110">
                        </div>
                    </div>

                    <!-- Title and Subtitle -->
                    <div class="space-y-4" x-show="show" x-transition:enter="transition ease-out duration-700 delay-100" x-transition:enter-start="opacity-0 -translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">
                        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold brown-primary leading-tight" x-text="translations[language].title"></h1>
                        <p class="text-xl md:text-2xl lg:text-3xl text-gray-700 font-light" x-text="translations[language].subtitle"></p>
                        <p class="text-lg md:text-xl text-gray-600" x-text="translations[language].description"></p>
                    </div>

                    <!-- Features List -->
                    <div class="space-y-4 pt-4" x-show="show" x-transition:enter="transition ease-out duration-700 delay-200" x-transition:enter-start="opacity-0 -translate-y-10" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="flex items-center gap-3 text-gray-700">
                            <div class="bg-brown-primary/10 p-2 rounded-lg">
                                <svg class="w-5 h-5 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="font-medium" x-text="language === 'fr' ? 'Réservation en ligne simple et rapide' : language === 'ar' ? 'حجز سهل وسريع عبر الإنترنت' : language === 'zh' ? '简单快捷的在线预约' : 'Simple and fast online booking'"></span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-700">
                            <div class="bg-brown-primary/10 p-2 rounded-lg">
                                <svg class="w-5 h-5 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="font-medium" x-text="language === 'fr' ? 'Confirmation immédiate par email' : language === 'ar' ? 'تأكيد فوري بالبريد الإلكتروني' : language === 'zh' ? '电子邮件即时确认' : 'Instant email confirmation'"></span>
                        </div>
                        <div class="flex items-center gap-3 text-gray-700">
                            <div class="bg-brown-primary/10 p-2 rounded-lg">
                                <svg class="w-5 h-5 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="font-medium" x-text="language === 'fr' ? 'Support multilingue (FR/AR/EN/中文)' : language === 'ar' ? 'دعم متعدد اللغات' : language === 'zh' ? '多语言支持' : 'Multilingual support'"></span>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Booking Form -->
                <div class="lg:sticky lg:top-8" x-data="{ show: false }" x-init="setTimeout(() => show = true, 300)">
                    <div x-show="show" x-transition:enter="transition ease-out duration-700 delay-200" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0" class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-gray-100 hover-card">

                    <!-- Form Header -->
                    <div class="brown-gradient px-6 md:px-8 py-6 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -mr-20 -mt-20"></div>
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-white/10 rounded-full -ml-16 -mb-16"></div>
                        <div class="relative flex items-center gap-4">
                            <div class="bg-white/20 p-3 rounded-xl backdrop-blur-sm shadow-lg">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl md:text-3xl font-bold text-white mb-1" x-text="translations[language].modalTitle"></h2>
                                <p class="text-white/80 text-sm" x-text="language === 'fr' ? 'Remplissez le formulaire ci-dessous' : language === 'ar' ? 'املأ النموذج أدناه' : language === 'zh' ? '请填写以下表格' : 'Fill out the form below'"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Body -->
                    <div class="p-6 md:p-8 max-h-[70vh] overflow-y-auto">
                        <!-- Success Message -->
                        <div x-show="bookingSuccess" x-transition class="text-center" style="display: none;">
                            <div class="inline-block mb-6">
                                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                                    <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>

                            <h3 class="text-3xl md:text-4xl font-bold text-green-600 mb-4" x-text="translations[language].success.title"></h3>
                            <p class="text-lg text-gray-600 mb-8" x-text="translations[language].success.message"></p>

                            <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 mb-8">
                                <p class="text-sm text-gray-600 mb-2" x-text="translations[language].success.code"></p>
                                <p class="text-3xl font-bold text-blue-600 tracking-wider" x-text="confirmationCode"></p>
                            </div>

                            <button @click="resetForm()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition-all" x-text="translations[language].success.newBooking"></button>
                        </div>

                        <!-- Booking Form -->
                        <form x-show="!bookingSuccess" @submit.prevent="submitBooking()" style="display: block;">
                            <!-- Personal Information -->
                            <div class="mb-8">
                                <div class="bg-gradient-to-br from-amber-50 to-orange-50 p-8 rounded-2xl border border-amber-200 shadow-sm">
                                    <div class="flex items-center gap-3 mb-6">
                                        <div class="bg-brown-primary/10 p-3 rounded-xl">
                                            <svg class="w-6 h-6 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-2xl font-bold brown-primary" x-text="translations[language].form.personalInfo"></h3>
                                    </div>

                                    <div class="space-y-5">
                                        <!-- Name Input -->
                                        <div class="group">
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                                <svg class="w-4 h-4 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                <span x-text="translations[language].form.name + ' *'"></span>
                                            </label>
                                            <input type="text" x-model="form.visitor_name" required :placeholder="translations[language].form.namePlaceholder" class="w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-brown-primary/20 focus:border-brown-primary transition-all duration-300 text-gray-800 font-medium placeholder:text-gray-400 shadow-sm hover:border-brown-primary/50">
                                        </div>

                                        <!-- Email Input -->
                                        <div class="group">
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                                <svg class="w-4 h-4 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <span x-text="translations[language].form.email + ' *'"></span>
                                            </label>
                                            <input type="email" x-model="form.visitor_email" required :placeholder="translations[language].form.emailPlaceholder" class="w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-brown-primary/20 focus:border-brown-primary transition-all duration-300 text-gray-800 font-medium placeholder:text-gray-400 shadow-sm hover:border-brown-primary/50">
                                        </div>

                                        <!-- Phone Input -->
                                        <div class="group">
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                                <svg class="w-4 h-4 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                                <span x-text="translations[language].form.phone + ' *'"></span>
                                            </label>
                                            <div class="flex gap-3">
                                                <div class="flex items-center px-4 py-4 bg-gray-100 border-2 border-gray-200 rounded-xl font-bold text-gray-700">
                                                    +253
                                                </div>
                                                <input
                                                    type="number"
                                                    x-model="form.visitor_phone"
                                                    required
                                                    :placeholder="translations[language].form.phonePlaceholder"
                                                    min="77000000"
                                                    max="77999999"
                                                    oninput="if(this.value.length > 8) this.value = this.value.slice(0, 8);"
                                                    class="flex-1 px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-brown-primary/20 focus:border-brown-primary transition-all duration-300 text-gray-800 font-medium placeholder:text-gray-400 shadow-sm hover:border-brown-primary/50">
                                            </div>
                                        </div>

                                        <!-- Job Function Input -->
                                        <div class="group">
                                            <label class="block text-sm font-bold text-gray-700 mb-2 flex items-center gap-2">
                                                <svg class="w-4 h-4 brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <span x-text="translations[language].form.jobFunction + ' *'"></span>
                                            </label>
                                            <input type="text" x-model="form.job_function" required :placeholder="translations[language].form.jobFunctionPlaceholder" class="w-full px-5 py-4 bg-white border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-brown-primary/20 focus:border-brown-primary transition-all duration-300 text-gray-800 font-medium placeholder:text-gray-400 shadow-sm hover:border-brown-primary/50">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Date Selection -->
                            <div class="mb-8 bg-amber-50/50 p-6 rounded-xl border-2 border-amber-100">
                                <h3 class="text-xl font-bold brown-primary mb-4 flex items-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span x-text="translations[language].form.selectDate"></span>
                                </h3>

                                <input
                                    type="date"
                                    x-model="selectedDate"
                                    @change="selectDate(selectedDate)"
                                    :min="new Date().toISOString().split('T')[0]"
                                    :max="new Date(Date.now() + 90*24*60*60*1000).toISOString().split('T')[0]"
                                    required
                                    class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-brown-primary focus:border-brown-primary text-lg font-semibold brown-primary transition-all"
                                >
                                <p class="text-sm text-gray-600 mt-3 font-medium">
                                    <span x-show="language === 'fr'">📅 Choisissez la date de votre visite (vendredis exclus)</span>
                                    <span x-show="language === 'ar'">📅 اختر تاريخ زيارتك (باستثناء أيام الجمعة)</span>
                                    <span x-show="language === 'en'">📅 Choose your visit date (Fridays excluded)</span>
                                    <span x-show="language === 'zh'">📅 选择您的参观日期（周五除外）</span>
                                </p>
                            </div>

                            <!-- Time Slot Selection -->
                            <div x-show="selectedDate" class="mb-8 bg-amber-50/50 p-6 rounded-xl border-2 border-amber-100">
                                <h3 class="text-xl font-bold brown-primary mb-4 flex items-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span x-text="translations[language].form.selectTime"></span>
                                </h3>

                                <div x-show="loadingSlots" class="flex justify-center py-8">
                                    <div class="animate-spin rounded-full h-12 w-12 border-b-4 border-brown-primary"></div>
                                </div>

                                <div x-show="!loadingSlots && timeSlots.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <template x-for="slot in timeSlots" :key="slot.id">
                                        <button
                                            type="button"
                                            @click="selectSlot(slot)"
                                            :disabled="!slot.is_available"
                                            :class="[
                                                'time-slot-card',
                                                form.time_slot_id === slot.id ? 'selected' : '',
                                                !slot.is_available ? 'disabled' : ''
                                            ]"
                                            class="p-6 rounded-2xl shadow-lg"
                                            :style="form.time_slot_id === slot.id ? 'border: 3px solid #8B4513;' : 'border: 2px solid rgba(139, 69, 19, 0.15);'"
                                        >
                                            <!-- En-tête avec icône horloge -->
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center gap-3">
                                                    <div class="time-icon-wrapper bg-gradient-to-br from-brown-primary/15 to-amber-100/50 p-3 rounded-xl">
                                                        <svg class="w-6 h-6" :class="form.time_slot_id === slot.id ? 'text-brown-primary' : 'text-brown-primary'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </div>
                                                    <div class="text-left">
                                                        <div class="slot-time-text text-xl" :class="form.time_slot_id === slot.id ? 'text-brown-primary' : 'text-gray-800'" x-text="slot.start_time.substring(0, 5) + ' - ' + slot.end_time.substring(0, 5)"></div>
                                                        <div class="text-xs" :class="form.time_slot_id === slot.id ? 'text-gray-600' : 'text-gray-500'">
                                                            <span x-show="language === 'fr'">Horaire disponible</span>
                                                            <span x-show="language === 'ar'">الوقت المتاح</span>
                                                            <span x-show="language === 'en'">Available slot</span>
                                                            <span x-show="language === 'zh'">可用时段</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Indicateur de sélection -->
                                            <div x-show="form.time_slot_id === slot.id" class="mt-2 flex items-center gap-2 bg-green-50 px-3 py-2 rounded-lg border border-green-200">
                                                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                <span class="text-green-700 text-sm font-semibold">
                                                    <span x-show="language === 'fr'">Sélectionné</span>
                                                    <span x-show="language === 'ar'">محدد</span>
                                                    <span x-show="language === 'en'">Selected</span>
                                                    <span x-show="language === 'zh'">已选择</span>
                                                </span>
                                            </div>
                                        </button>
                                    </template>
                                </div>

                                <div x-show="!loadingSlots && timeSlots.length === 0" class="text-center py-8 text-gray-500">
                                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="text-lg font-semibold" x-text="translations[language].calendar.noSlots"></p>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" :disabled="submitting || !form.time_slot_id" :class="submitting || !form.time_slot_id ? 'bg-gray-400 cursor-not-allowed' : 'brown-gradient hover:bg-brown-dark shadow-xl hover:shadow-2xl transform hover:-translate-y-1'" class="w-full py-4 px-6 rounded-xl font-bold text-xl text-white transition-all duration-200">
                                <span x-show="!submitting" x-text="translations[language].form.submit"></span>
                                <span x-show="submitting" x-text="translations[language].form.submitting"></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chatbot Component -->
    <div x-data="chatbotApp()">
        <!-- Chatbot Button -->
        <div @click="toggleChatbot()" class="chatbot-button" :class="{ 'active': showChatbot }">
            <div class="chatbot-pulse"></div>
            <svg class="w-8 h-8 text-white relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
        </div>

        <!-- Chatbot Window -->
        <div x-show="showChatbot" x-cloak class="chatbot-window">
            <!-- Header -->
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="chatbot-avatar">
                        <img src="{{ asset('assets/chatbot.png') }}" alt="Chatbot" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <h3 class="font-bold text-lg" x-text="chatbotTranslations[language].title"></h3>
                        <p class="text-xs text-white/80" x-text="chatbotTranslations[language].subtitle"></p>
                    </div>
                </div>
                <button @click="toggleChatbot()" class="chatbot-close-btn">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Body -->
            <div class="chatbot-body">
                <!-- Success Message -->
                <div x-show="messageSent" class="chatbot-success-message">
                    <div class="chatbot-success-icon">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-3" x-text="chatbotTranslations[language].success.title"></h3>
                    <p class="text-gray-600 mb-6" x-text="chatbotTranslations[language].success.message"></p>
                    <button @click="resetChatbot()" class="chatbot-submit-btn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        <span x-text="chatbotTranslations[language].success.newMessage"></span>
                    </button>
                </div>

                <!-- Form -->
                <form x-show="!messageSent" @submit.prevent="sendMessage()">
                    <div class="mb-6">
                        <p class="text-gray-600 mb-4 leading-relaxed" x-text="chatbotTranslations[language].intro"></p>
                    </div>

                    <!-- Email Field -->
                    <div class="chatbot-form-group">
                        <label class="chatbot-label">
                            <svg class="w-4 h-4 text-brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span x-text="chatbotTranslations[language].emailLabel"></span>
                        </label>
                        <input
                            type="email"
                            x-model="chatbotForm.email"
                            required
                            class="chatbot-input"
                            :placeholder="chatbotTranslations[language].emailPlaceholder"
                        >
                    </div>

                    <!-- Message Field -->
                    <div class="chatbot-form-group">
                        <label class="chatbot-label">
                            <svg class="w-4 h-4 text-brown-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                            </svg>
                            <span x-text="chatbotTranslations[language].messageLabel"></span>
                        </label>
                        <textarea
                            x-model="chatbotForm.message"
                            @input="updateCharCount()"
                            required
                            maxlength="2000"
                            class="chatbot-textarea"
                            :placeholder="chatbotTranslations[language].messagePlaceholder"
                        ></textarea>
                        <div class="chatbot-char-count" :class="{ 'warning': charCount > 1800, 'danger': charCount > 1950 }">
                            <span x-text="charCount"></span> / 2000
                        </div>
                    </div>

                    <!-- Error Message -->
                    <div x-show="chatbotError" x-text="chatbotError" class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 rounded text-sm"></div>

                    <!-- Submit Button -->
                    <button type="submit" :disabled="sending" class="chatbot-submit-btn">
                        <svg x-show="!sending" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        <svg x-show="sending" class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span x-text="sending ? chatbotTranslations[language].sending : chatbotTranslations[language].sendButton"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="brown-gradient mt-auto">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-left mb-8">
                <!-- Google Maps Location -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center justify-center md:justify-start gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span x-text="translations[language].footer.location"></span>
                    </h3>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-3 shadow-2xl hover:bg-white/15 transition-all duration-300 group">
                        <div class="relative overflow-hidden rounded-xl shadow-lg">
                            <div class="absolute top-2 right-2 z-10">
                                <a href="https://www.google.com/maps/place/HÔPITAL+AL+SHIFA+(+مستشفى+الشفاء+)/@11.5707840,43.1328722,17z"
                                   target="_blank"
                                   class="bg-white text-brown-primary px-3 py-2 rounded-lg text-xs font-bold shadow-md hover:bg-brown-primary hover:text-white transition-all duration-300 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                    <span x-text="translations[language].footer.openMaps"></span>
                                </a>
                            </div>
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3710.2453625711864!2d43.132872210315774!3d11.570784043992912!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x162307005ba95195%3A0xdb7b293e84a28fa0!2zSMOUUElUQUwgQUwgU0hJRkEgKCDZhdiz2KrYtNmB2Ykg2KfZhNi02YHYp9ihICk!5e1!3m2!1sfr!2sdj!4v1760874811852!5m2!1sfr!2sdj"
                                width="100%"
                                height="280"
                                style="border:0; display: block;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                class="rounded-xl">
                            </iframe>
                        </div>
                        <div class="mt-3 text-center">
                            <p class="text-white/90 text-sm font-medium">📍 Hôpital Al Shifa, Djibouti</p>
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center justify-center md:justify-start gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span x-text="translations[language].footer.address"></span>
                    </h3>
                    <div class="text-white/90 leading-relaxed">
                        <p class="font-semibold text-white">Hôpital Al Shifa</p>
                        <p class="text-sm">Djibouti, République de Djibouti</p>
                    </div>
                </div>

                <!-- Hours -->
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-white mb-6 flex items-center justify-center md:justify-start gap-2">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span x-text="translations[language].footer.hours"></span>
                    </h3>
                    <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 inline-block">
                        <p class="text-white/90 text-sm mb-2" x-text="translations[language].footer.weekdays"></p>
                        <p class="text-2xl font-bold text-white">9:00 - 16:00</p>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-white/20 pt-6">
                <p class="text-center text-white/80 text-sm">
                    &copy; 2025 <span class="font-semibold text-white">Hôpital Al Shifa - Djibouti</span> • <span x-text="translations[language].footer.rights"></span>
                </p>
            </div>
        </div>
    </footer>


    <script>
        function homeApp() {
            return {
                language: localStorage.getItem('language') || 'fr',
                showModal: false,
                showAlert: false,
                alertType: 'error',
                alertTitle: '',
                alertMessage: '',
                alertButtonText: 'OK',
                translations: {
                    fr: {
                        title: "Hôpital Al Shifa",
                        subtitle: "Votre santé, notre priorité",
                        description: "Réservez votre visite en ligne facilement et rapidement",
                        cta: "Réserver une visite",
                        modalTitle: "Réservation de Visite",
                        form: {
                            personalInfo: "Informations personnelles",
                            name: "Nom complet",
                            namePlaceholder: "Entrez votre nom complet",
                            email: "Adresse email",
                            emailPlaceholder: "exemple@email.com",
                            phone: "Téléphone",
                            phonePlaceholder: "77XXXXXX (8 chiffres)",
                            jobFunction: "Fonction",
                            jobFunctionPlaceholder: "Ex: Médecin, Infirmier, Administrateur...",
                            selectDate: "Sélectionnez une date",
                            selectTime: "Sélectionnez un créneau horaire",
                            availableSpots: "places disponibles",
                            submit: "Réserver maintenant",
                            submitting: "Réservation en cours..."
                        },
                        success: {
                            title: "Réservation Confirmée !",
                            message: "Votre réservation a été confirmée avec succès. Vous recevrez un email de confirmation.",
                            code: "Code de confirmation",
                            newBooking: "Nouvelle réservation"
                        },
                        calendar: {
                            noSlots: "Aucun créneau disponible pour cette date"
                        },
                        footer: {
                            location: "Notre Localisation",
                            openMaps: "Ouvrir",
                            address: "Adresse",
                            hours: "Horaires de visite",
                            weekdays: "Dimanche - Jeudi",
                            rights: "Tous droits réservés"
                        },
                        alerts: {
                            duplicateBooking: {
                                title: "Réservation existante",
                                message: "Une réservation existe déjà avec cet email ou ce numéro de téléphone.<br><br>Veuillez utiliser des informations différentes."
                            },
                            error: {
                                title: "Erreur",
                                message: "Une erreur est survenue. Veuillez réessayer."
                            },
                            button: "Compris"
                        }
                    },
                    ar: {
                        title: "مستشفى الشفاء",
                        subtitle: "صحتك أولويتنا",
                        description: "احجز زيارتك عبر الإنترنت بسهولة وسرعة",
                        cta: "احجز زيارة",
                        modalTitle: "حجز الزيارة",
                        form: {
                            personalInfo: "المعلومات الشخصية",
                            name: "الاسم الكامل",
                            namePlaceholder: "أدخل اسمك الكامل",
                            email: "عنوان البريد الإلكتروني",
                            emailPlaceholder: "example@email.com",
                            phone: "الهاتف",
                            phonePlaceholder: "77XXXXXX (8 أرقام)",
                            jobFunction: "الوظيفة",
                            jobFunctionPlaceholder: "مثال: طبيب، ممرض، إداري...",
                            selectDate: "اختر تاريخاً",
                            selectTime: "اختر الوقت المناسب",
                            availableSpots: "مكان متاح",
                            submit: "احجز الآن",
                            submitting: "جاري الحجز..."
                        },
                        success: {
                            title: "تم تأكيد الحجز!",
                            message: "تم تأكيد حجزك بنجاح. سوف تتلقى رسالة تأكيد بالبريد الإلكتروني.",
                            code: "رمز التأكيد",
                            newBooking: "حجز جديد"
                        },
                        calendar: {
                            noSlots: "لا توجد فترات متاحة لهذا التاريخ"
                        },
                        footer: {
                            location: "موقعنا",
                            openMaps: "فتح",
                            address: "العنوان",
                            hours: "ساعات الزيارة",
                            weekdays: "الأحد - الخميس",
                            rights: "جميع الحقوق محفوظة"
                        },
                        alerts: {
                            duplicateBooking: {
                                title: "الحجز موجود",
                                message: "يوجد حجز بالفعل بهذا البريد الإلكتروني أو رقم الهاتف.<br><br>يرجى استخدام معلومات مختلفة."
                            },
                            error: {
                                title: "خطأ",
                                message: "حدث خطأ. يرجى المحاولة مرة أخرى."
                            },
                            button: "فهمت"
                        }
                    },
                    en: {
                        title: "Al Shifa Hospital",
                        subtitle: "Your health, our priority",
                        description: "Book your visit online easily and quickly",
                        cta: "Book a visit",
                        modalTitle: "Visit Booking",
                        form: {
                            personalInfo: "Personal Information",
                            name: "Full Name",
                            namePlaceholder: "Enter your full name",
                            email: "Email Address",
                            emailPlaceholder: "example@email.com",
                            phone: "Phone",
                            phonePlaceholder: "77XXXXXX (8 digits)",
                            jobFunction: "Job Function",
                            jobFunctionPlaceholder: "Ex: Doctor, Nurse, Administrator...",
                            selectDate: "Select a date",
                            selectTime: "Select a time slot",
                            availableSpots: "spots available",
                            submit: "Book Now",
                            submitting: "Booking..."
                        },
                        success: {
                            title: "Booking Confirmed!",
                            message: "Your booking has been confirmed successfully. You will receive a confirmation email.",
                            code: "Confirmation Code",
                            newBooking: "New Booking"
                        },
                        calendar: {
                            noSlots: "No available slots for this date"
                        },
                        footer: {
                            location: "Our Location",
                            openMaps: "Open",
                            address: "Address",
                            hours: "Visiting Hours",
                            weekdays: "Sunday - Thursday",
                            rights: "All rights reserved"
                        },
                        alerts: {
                            duplicateBooking: {
                                title: "Existing Booking",
                                message: "A booking already exists with this email or phone number.<br><br>Please use different information."
                            },
                            error: {
                                title: "Error",
                                message: "An error occurred. Please try again."
                            },
                            button: "Got it"
                        }
                    },
                    zh: {
                        title: "Al Shifa 医院",
                        subtitle: "您的健康，我们的优先",
                        description: "在线轻松快捷预约参观",
                        cta: "预约参观",
                        modalTitle: "参观预约",
                        form: {
                            personalInfo: "个人信息",
                            name: "全名",
                            namePlaceholder: "请输入您的全名",
                            email: "电子邮箱",
                            emailPlaceholder: "example@email.com",
                            phone: "电话",
                            phonePlaceholder: "77XXXXXX (8位数字)",
                            jobFunction: "职位",
                            jobFunctionPlaceholder: "例如：医生、护士、行政人员...",
                            selectDate: "选择日期",
                            selectTime: "选择时间段",
                            availableSpots: "个名额",
                            submit: "立即预约",
                            submitting: "预约中..."
                        },
                        success: {
                            title: "预约成功！",
                            message: "您的预约已成功确认。您将收到确认电子邮件。",
                            code: "确认码",
                            newBooking: "新预约"
                        },
                        calendar: {
                            noSlots: "该日期没有可用时间段"
                        },
                        footer: {
                            location: "我们的位置",
                            openMaps: "打开",
                            address: "地址",
                            hours: "参观时间",
                            weekdays: "周日至周四",
                            rights: "版权所有"
                        },
                        alerts: {
                            duplicateBooking: {
                                title: "预约已存在",
                                message: "此电子邮件或电话号码已有预约。<br><br>请使用不同的信息。"
                            },
                            error: {
                                title: "错误",
                                message: "发生错误。请重试。"
                            },
                            button: "知道了"
                        }
                    }
                },
                availableDates: [],
                timeSlots: [],
                selectedDate: null,
                form: {
                    visitor_name: '',
                    visitor_email: '',
                    visitor_phone: '',
                    job_function: '',
                    time_slot_id: null
                },
                loadingDates: true,
                loadingSlots: false,
                submitting: false,
                bookingSuccess: false,
                confirmationCode: '',

                init() {
                    this.$watch('language', (value) => {
                        localStorage.setItem('language', value);
                        // Émettre un événement pour notifier le chatbot du changement de langue
                        window.dispatchEvent(new CustomEvent('languageChanged', { detail: value }));
                    });
                },

                openBookingModal() {
                    this.showModal = true;
                    document.body.style.overflow = 'hidden';
                    if (this.availableDates.length === 0) {
                        this.fetchAvailableDates();
                    }
                },

                closeBookingModal() {
                    this.showModal = false;
                    document.body.style.overflow = 'auto';
                },

                async fetchAvailableDates() {
                    this.loadingDates = true;
                    try {
                        const response = await fetch('/api/time-slots/available-dates?days=30');
                        const data = await response.json();
                        if (data.success) {
                            this.availableDates = data.data;
                        }
                    } catch (error) {
                        console.error('Error fetching dates:', error);
                    } finally {
                        this.loadingDates = false;
                    }
                },

                async selectDate(date) {
                    this.selectedDate = date;
                    this.form.time_slot_id = null;
                    this.loadingSlots = true;

                    try {
                        const response = await fetch(`/api/time-slots/available-slots?date=${date}`);
                        const data = await response.json();
                        if (data.success) {
                            this.timeSlots = data.data;
                        }
                    } catch (error) {
                        console.error('Error fetching slots:', error);
                    } finally {
                        this.loadingSlots = false;
                    }
                },

                selectSlot(slot) {
                    if (slot.is_available) {
                        this.form.time_slot_id = slot.id;
                    }
                },

                showCustomAlert(type, title, message) {
                    this.alertType = type;
                    this.alertTitle = title;
                    this.alertMessage = message;
                    this.alertButtonText = this.translations[this.language].alerts.button;
                    this.showAlert = true;
                    document.body.style.overflow = 'hidden';
                },

                closeAlert() {
                    this.showAlert = false;
                    document.body.style.overflow = 'auto';
                },

                formatDate(dateString) {
                    const date = new Date(dateString);
                    const options = { weekday: 'short', day: '2-digit', month: 'short' };
                    return date.toLocaleDateString(this.language === 'ar' ? 'ar-SA' : this.language === 'en' ? 'en-US' : 'fr-FR', options);
                },

                async submitBooking() {
                    if (!this.form.time_slot_id) return;

                    this.submitting = true;

                    try {
                        const response = await fetch('/api/bookings', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                visitor_name: this.form.visitor_name,
                                visitor_email: this.form.visitor_email,
                                visitor_phone: this.form.visitor_phone,
                                job_function: this.form.job_function,
                                time_slot_id: this.form.time_slot_id,
                                visit_date: this.selectedDate,
                                language: this.language
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.bookingSuccess = true;
                            this.confirmationCode = data.data.confirmation_code;
                        } else {
                            // Gestion des erreurs de validation
                            if (data.errors) {
                                let errorMessages = '';
                                for (const [field, messages] of Object.entries(data.errors)) {
                                    errorMessages += messages.join('<br>') + '<br>';
                                }
                                this.showCustomAlert(
                                    'error',
                                    this.translations[this.language].alerts.error.title,
                                    errorMessages
                                );
                            }
                            // Détection du message de doublon
                            else if (data.message && data.message.includes('existe déjà')) {
                                this.showCustomAlert(
                                    'error',
                                    this.translations[this.language].alerts.duplicateBooking.title,
                                    this.translations[this.language].alerts.duplicateBooking.message
                                );
                            } else {
                                this.showCustomAlert(
                                    'error',
                                    this.translations[this.language].alerts.error.title,
                                    data.message || this.translations[this.language].alerts.error.message
                                );
                            }
                        }
                    } catch (error) {
                        console.error('Error submitting booking:', error);
                        this.showCustomAlert(
                            'error',
                            this.translations[this.language].alerts.error.title,
                            this.translations[this.language].alerts.error.message
                        );
                    } finally {
                        this.submitting = false;
                    }
                },

                resetForm() {
                    this.bookingSuccess = false;
                    this.confirmationCode = '';
                    this.form = {
                        visitor_name: '',
                        visitor_email: '',
                        visitor_phone: '',
                        job_function: '',
                        time_slot_id: null
                    };
                    this.selectedDate = null;
                    this.timeSlots = [];
                    this.fetchAvailableDates();
                }
            }
        }

        // Chatbot App
        function chatbotApp() {
            return {
                showChatbot: false,
                messageSent: false,
                sending: false,
                chatbotError: '',
                charCount: 0,
                get language() {
                    // Synchroniser avec la langue du homeApp
                    return localStorage.getItem('language') || 'fr';
                },
                chatbotForm: {
                    email: '',
                    message: ''
                },

                chatbotTranslations: {
                    fr: {
                        title: 'Assistant Al Shifa',
                        subtitle: 'En ligne maintenant',
                        intro: 'Bonjour ! Comment puis-je vous aider aujourd\'hui ?',
                        emailLabel: 'Votre email',
                        emailPlaceholder: 'exemple@email.com',
                        messageLabel: 'Votre message',
                        messagePlaceholder: 'Écrivez votre message ici...',
                        sendButton: 'Envoyer le message',
                        sending: 'Envoi en cours...',
                        success: {
                            title: 'Message envoyé !',
                            message: 'Merci pour votre message. Notre équipe vous répondra dans les plus brefs délais.',
                            newMessage: 'Nouveau message'
                        },
                        error: 'Une erreur est survenue. Veuillez réessayer.'
                    },
                    ar: {
                        title: 'مساعد الشفاء',
                        subtitle: 'متصل الآن',
                        intro: 'مرحباً! كيف يمكنني مساعدتك اليوم؟',
                        emailLabel: 'بريدك الإلكتروني',
                        emailPlaceholder: 'example@email.com',
                        messageLabel: 'رسالتك',
                        messagePlaceholder: 'اكتب رسالتك هنا...',
                        sendButton: 'إرسال الرسالة',
                        sending: 'جاري الإرسال...',
                        success: {
                            title: 'تم إرسال الرسالة!',
                            message: 'شكراً لرسالتك. سيرد عليك فريقنا في أقرب وقت ممكن.',
                            newMessage: 'رسالة جديدة'
                        },
                        error: 'حدث خطأ. يرجى المحاولة مرة أخرى.'
                    },
                    en: {
                        title: 'Al Shifa Assistant',
                        subtitle: 'Online now',
                        intro: 'Hello! How can I help you today?',
                        emailLabel: 'Your email',
                        emailPlaceholder: 'example@email.com',
                        messageLabel: 'Your message',
                        messagePlaceholder: 'Write your message here...',
                        sendButton: 'Send message',
                        sending: 'Sending...',
                        success: {
                            title: 'Message sent!',
                            message: 'Thank you for your message. Our team will respond to you as soon as possible.',
                            newMessage: 'New message'
                        },
                        error: 'An error occurred. Please try again.'
                    },
                    zh: {
                        title: 'Al Shifa 助手',
                        subtitle: '在线',
                        intro: '您好！我今天能帮您什么？',
                        emailLabel: '您的邮箱',
                        emailPlaceholder: 'example@email.com',
                        messageLabel: '您的消息',
                        messagePlaceholder: '在此输入您的消息...',
                        sendButton: '发送消息',
                        sending: '发送中...',
                        success: {
                            title: '消息已发送！',
                            message: '感谢您的消息。我们的团队会尽快回复您。',
                            newMessage: '新消息'
                        },
                        error: '发生错误。请重试。'
                    }
                },

                init() {
                    // Écouter les changements de langue depuis le homeApp
                    window.addEventListener('languageChanged', (e) => {
                        // Forcer Alpine à recalculer la propriété computed 'language'
                        this.$forceUpdate?.();
                    });
                },

                toggleChatbot() {
                    this.showChatbot = !this.showChatbot;
                    if (!this.showChatbot) {
                        document.body.style.overflow = 'auto';
                    }
                },

                updateCharCount() {
                    this.charCount = this.chatbotForm.message.length;
                },

                async sendMessage() {
                    this.sending = true;
                    this.chatbotError = '';

                    try {
                        const response = await fetch('/api/chatbot/message', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                visitor_email: this.chatbotForm.email,
                                message: this.chatbotForm.message,
                                language: this.language  // Envoi de la langue
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.messageSent = true;
                        } else {
                            this.chatbotError = data.message || this.chatbotTranslations[this.language].error;
                        }
                    } catch (error) {
                        console.error('Error sending message:', error);
                        this.chatbotError = this.chatbotTranslations[this.language].error;
                    } finally {
                        this.sending = false;
                    }
                },

                resetChatbot() {
                    this.messageSent = false;
                    this.chatbotForm = {
                        email: '',
                        message: ''
                    };
                    this.charCount = 0;
                    this.chatbotError = '';
                }
            }
        }
    </script>
</body>
</html>