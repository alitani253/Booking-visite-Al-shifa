<!DOCTYPE html>
<html lang="{{ $language ?? 'fr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        @if($language === 'fr')
            Feedback déjà soumis - Hôpital Al Shifa
        @elseif($language === 'ar')
            تم إرسال الملاحظات بالفعل - مستشفى الشفاء
        @elseif($language === 'zh')
            反馈已提交 - Al Shifa 医院
        @else
            Feedback Already Submitted - Al Shifa Hospital
        @endif
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f4f4f4;
            @if($language === 'ar')
            direction: rtl;
            text-align: right;
            @endif
        }
        .header-logo {
            max-height: 200px;
            width: 100%;
            object-fit: contain;
            padding: 1.5rem;
        }
    </style>
</head>
<body class="{{ $language === 'ar' ? 'arabic' : '' }}">
    <div class="max-w-3xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-4 md:mb-6">
            <img src="{{ asset('assets/alshifa.png') }}" alt="Hôpital Al Shifa" class="header-logo">
        </div>

        <!-- Message -->
        <div class="bg-white rounded-xl shadow-lg p-6 md:p-8 text-center">
            <div class="text-5xl md:text-6xl mb-6">✅</div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-4">
                @if($language === 'fr')
                    Feedback déjà soumis
                @elseif($language === 'ar')
                    تم إرسال الملاحظات بالفعل
                @elseif($language === 'zh')
                    反馈已提交
                @else
                    Feedback Already Submitted
                @endif
            </h2>
            <p class="text-base md:text-lg text-gray-600 mb-6 px-2">
                @if($language === 'fr')
                    Vous avez déjà répondu au questionnaire de satisfaction pour cette visite.<br>
                    <span class="font-semibold">Merci pour votre participation!</span>
                @elseif($language === 'ar')
                    لقد أجبت بالفعل على استبيان الرضا لهذه الزيارة.<br>
                    <span class="font-semibold">شكراً لمشاركتك!</span>
                @elseif($language === 'zh')
                    您已经回答了此次访问的满意度问卷。<br>
                    <span class="font-semibold">感谢您的参与！</span>
                @else
                    You have already answered the satisfaction survey for this visit.<br>
                    <span class="font-semibold">Thank you for your participation!</span>
                @endif
            </p>

            <div class="h-1 bg-gradient-to-r from-transparent via-yellow-700 to-transparent my-6"></div>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 md:p-6 rounded-lg text-left">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="{{ $language === 'ar' ? 'mr-3' : 'ml-3' }}">
                        <h3 class="text-sm md:text-base font-semibold text-blue-800 mb-2">
                            @if($language === 'fr')
                                Information
                            @elseif($language === 'ar')
                                معلومات
                            @elseif($language === 'zh')
                                信息
                            @else
                                Information
                            @endif
                        </h3>
                        <p class="text-sm md:text-base text-blue-700">
                            @if($language === 'fr')
                                Chaque visiteur ne peut soumettre qu'un seul feedback par visite.
                                Vos réponses ont déjà été enregistrées et sont prises en compte pour améliorer nos services.
                            @elseif($language === 'ar')
                                يمكن لكل زائر تقديم ملاحظات واحدة فقط لكل زيارة.
                                تم تسجيل إجاباتك بالفعل ويتم أخذها في الاعتبار لتحسين خدماتنا.
                            @elseif($language === 'zh')
                                每位访客每次访问只能提交一份反馈。
                                您的回答已经记录，并将用于改进我们的服务。
                            @else
                                Each visitor can only submit one feedback per visit.
                                Your responses have already been recorded and are taken into account to improve our services.
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <p class="text-sm md:text-base text-gray-600 mb-4">
                    @if($language === 'fr')
                        Nous vous remercions pour votre temps et votre contribution.
                    @elseif($language === 'ar')
                        نشكركم على وقتكم ومساهمتكم.
                    @elseif($language === 'zh')
                        感谢您的时间和贡献。
                    @else
                        We thank you for your time and contribution.
                    @endif
                </p>
                <p class="text-gray-600">
                    @if($language === 'fr')
                        <strong style="color: #8B4513;">L'équipe de l'Hôpital Al Shifa</strong><br>
                        {{-- <span class="text-sm">Djibouti</span> --}}
                    @elseif($language === 'ar')
                        <strong style="color: #8B4513;">فريق مستشفى الشفاء</strong><br>
                        {{-- <span class="text-sm"> جيبوتي</span> --}}
                    @elseif($language === 'zh')
                        <strong style="color: #8B4513;">Al Shifa 医院团队</strong><br>
                        {{-- <span class="text-sm">吉布提</span> --}}
                    @else
                        <strong style="color: #8B4513;">Al Shifa Hospital Team</strong><br>
                        {{-- <span class="text-sm"> Djibouti</span> --}}
                    @endif
                </p>
            </div>

            <div class="mt-8">
                <a href="/" class="inline-block bg-gradient-to-r from-yellow-700 to-yellow-600 hover:from-yellow-800 hover:to-yellow-700 text-white px-6 py-3 rounded-lg font-semibold transition-all shadow-lg">
                    @if($language === 'fr')
                        🏠 Retour à l'accueil
                    @elseif($language === 'ar')
                        🏠 العودة إلى الصفحة الرئيسية
                    @elseif($language === 'zh')
                        🏠 返回首页
                    @else
                        🏠 Back to Home
                    @endif
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-gray-600 text-sm">
            <p>&copy; 2025 Hôpital Al Shifa - Djibouti</p>
        </div>
    </div>
</body>
</html>
