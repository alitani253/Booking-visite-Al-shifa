<!DOCTYPE html>
<html lang="{{ $language ?? 'fr' }}" x-data="feedbackApp()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @if($language === 'fr')
            Questionnaire de Satisfaction - Hôpital Al Shifa
        @elseif($language === 'ar')
            استبيان الرضا - مستشفى الشفاء
        @elseif($language === 'zh')
            满意度问卷 - Al Shifa 医院
        @else
            Satisfaction Survey - Al Shifa Hospital
        @endif
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
        .btn-primary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
    </style>
</head>
<body class="{{ $language === 'ar' ? 'arabic' : '' }}">
    <div class="max-w-3xl mx-auto px-4 py-8">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-4 md:mb-6">
            <img src="{{ asset('assets/alshifa.png') }}" alt="Hôpital Al Shifa" class="header-logo">
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-xl shadow-lg p-4 md:p-8" x-show="!submitted">
            <div class="text-center mb-6 md:mb-8">
                <div class="inline-block bg-green-100 text-green-800 px-4 py-2 md:px-6 md:py-2 rounded-full font-bold text-xs md:text-sm uppercase mb-4">
                    @if($language === 'fr')
                        💬 Questionnaire de Satisfaction
                    @elseif($language === 'ar')
                        💬 استبيان الرضا
                    @elseif($language === 'zh')
                        💬 满意度问卷
                    @else
                        💬 Satisfaction Survey
                    @endif
                </div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">
                    @if($language === 'fr')
                        Votre avis compte!
                    @elseif($language === 'ar')
                        رأيك يهمنا!
                    @elseif($language === 'zh')
                        您的意见很重要！
                    @else
                        Your opinion matters!
                    @endif
                </h2>
                <p class="text-sm md:text-base text-gray-600 px-2">
                    @if($language === 'fr')
                        Aidez-nous à améliorer nos services en répondant à ce bref questionnaire.
                        <span class="font-semibold">Cela ne prendra que 2 minutes.</span>
                    @elseif($language === 'ar')
                        ساعدنا في تحسين خدماتنا من خلال الإجابة على هذا الاستبيان القصير.
                        <span class="font-semibold">سيستغرق الأمر دقيقتين فقط.</span>
                    @elseif($language === 'zh')
                        请通过回答这份简短的问卷帮助我们改进服务。
                        <span class="font-semibold">只需2分钟。</span>
                    @else
                        Help us improve our services by answering this brief survey.
                        <span class="font-semibold">It will only take 2 minutes.</span>
                    @endif
                </p>
            </div>

            <div class="h-1 bg-gradient-to-r from-transparent via-yellow-700 to-transparent mb-6 md:mb-8"></div>

            <form @submit.prevent="submitFeedback" class="space-y-6 md:space-y-8">
                <!-- Question 1: Satisfaction globale -->
                <div class="bg-gray-50 rounded-lg p-4 md:p-6 border-l-4 border-yellow-700">
                    <label class="block text-base md:text-lg font-semibold text-gray-800 mb-4">
                        @if($language === 'fr')
                            1. Comment évaluez-vous votre expérience globale de visite?
                        @elseif($language === 'ar')
                            1. كيف تقيم تجربتك الإجمالية للزيارة؟
                        @elseif($language === 'zh')
                            1. 您如何评价您的整体访问体验？
                        @else
                            1. How do you rate your overall visit experience?
                        @endif
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2 md:gap-3">
                        <template x-for="rating in [1, 2, 3, 4, 5]" :key="rating">
                            <button
                                type="button"
                                @click="form.q1 = rating"
                                :class="{
                                    'bg-green-600 text-white border-green-600': form.q1 === rating,
                                    'bg-white text-gray-700 hover:bg-gray-100': form.q1 !== rating
                                }"
                                class="px-2 py-3 border-2 border-gray-300 rounded-lg font-semibold transition-all flex flex-col items-center justify-center"
                            >
                                <div class="text-2xl md:text-3xl mb-1">
                                    <span x-show="rating === 1">😞</span>
                                    <span x-show="rating === 2">😐</span>
                                    <span x-show="rating === 3">🙂</span>
                                    <span x-show="rating === 4">😊</span>
                                    <span x-show="rating === 5">😍</span>
                                </div>
                                <div class="text-xs md:text-sm text-center leading-tight" x-text="getRatingLabel(rating)"></div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Question 2: Qualité de l'accueil -->
                <div class="bg-gray-50 rounded-lg p-4 md:p-6 border-l-4 border-yellow-700">
                    <label class="block text-base md:text-lg font-semibold text-gray-800 mb-4">
                        @if($language === 'fr')
                            2. Comment jugez-vous la qualité de l'accueil et du personnel?
                        @elseif($language === 'ar')
                            2. كيف تقيم جودة الاستقبال والموظفين؟
                        @elseif($language === 'zh')
                            2. 您如何评价接待和工作人员的质量？
                        @else
                            2. How do you rate the quality of the reception and staff?
                        @endif
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2 md:gap-3">
                        <template x-for="rating in [1, 2, 3, 4, 5]" :key="rating">
                            <button
                                type="button"
                                @click="form.q2 = rating"
                                :class="{
                                    'bg-green-600 text-white border-green-600': form.q2 === rating,
                                    'bg-white text-gray-700 hover:bg-gray-100': form.q2 !== rating
                                }"
                                class="px-2 py-3 md:py-4 border-2 border-gray-300 rounded-lg font-semibold transition-all flex flex-col items-center justify-center"
                            >
                                <div class="text-base md:text-xl mb-1 overflow-hidden whitespace-nowrap" style="max-width: 100%;">
                                    <span x-show="rating === 1">⭐</span>
                                    <span x-show="rating === 2">⭐⭐</span>
                                    <span x-show="rating === 3">⭐⭐⭐</span>
                                    <span x-show="rating === 4">⭐⭐⭐⭐</span>
                                    <span x-show="rating === 5">⭐⭐⭐⭐⭐</span>
                                </div>
                                <div class="text-xs md:text-sm font-bold" x-text="rating"></div>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Question 3: Propreté des installations -->
                <div class="bg-gray-50 rounded-lg p-4 md:p-6 border-l-4 border-yellow-700">
                    <label class="block text-base md:text-lg font-semibold text-gray-800 mb-4">
                        @if($language === 'fr')
                            3. Êtes-vous satisfait(e) de la propreté et de l'état des installations?
                        @elseif($language === 'ar')
                            3. هل أنت راضٍ عن نظافة وحالة المرافق؟
                        @elseif($language === 'zh')
                            3. 您对设施的清洁度和状态满意吗？
                        @else
                            3. Are you satisfied with the cleanliness and condition of the facilities?
                        @endif
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2 md:gap-3">
                        <template x-for="option in getQ3Options()" :key="option">
                            <button
                                type="button"
                                @click="form.q3 = option"
                                :class="{
                                    'bg-green-600 text-white border-green-600': form.q3 === option,
                                    'bg-white text-gray-700 hover:bg-gray-100': form.q3 !== option
                                }"
                                class="px-3 py-3 border-2 border-gray-300 rounded-lg font-medium transition-all text-sm md:text-base text-center"
                                x-text="option"
                            ></button>
                        </template>
                    </div>
                </div>

                <!-- Question 4: Recommandation -->
                <div class="bg-gray-50 rounded-lg p-4 md:p-6 border-l-4 border-yellow-700">
                    <label class="block text-base md:text-lg font-semibold text-gray-800 mb-4">
                        @if($language === 'fr')
                            4. Recommanderiez-vous l'Hôpital Al Shifa à votre entourage?
                        @elseif($language === 'ar')
                            4. هل توصي بمستشفى الشفاء لمن حولك؟
                        @elseif($language === 'zh')
                            4. 您会向周围的人推荐Al Shifa医院吗？
                        @else
                            4. Would you recommend Al Shifa Hospital to those around you?
                        @endif
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3 md:gap-4">
                        <button
                            type="button"
                            @click="form.q4 = getYesText()"
                            :class="{
                                'bg-green-600 text-white border-green-600': form.q4 === getYesText(),
                                'bg-white text-gray-700 hover:bg-gray-100': form.q4 !== getYesText()
                            }"
                            class="px-4 py-3 md:px-6 md:py-4 border-2 border-gray-300 rounded-lg font-semibold text-base md:text-lg transition-all"
                        >
                            <span x-text="'👍 ' + getYesText()"></span>
                        </button>
                        <button
                            type="button"
                            @click="form.q4 = getNoText()"
                            :class="{
                                'bg-red-600 text-white border-red-600': form.q4 === getNoText(),
                                'bg-white text-gray-700 hover:bg-gray-100': form.q4 !== getNoText()
                            }"
                            class="px-4 py-3 md:px-6 md:py-4 border-2 border-gray-300 rounded-lg font-semibold text-base md:text-lg transition-all"
                        >
                            <span x-text="'👎 ' + getNoText()"></span>
                        </button>
                    </div>
                </div>

                <!-- Commentaires additionnels (optionnel) -->
                <div class="bg-gray-50 rounded-lg p-4 md:p-6 border-l-4 border-yellow-700">
                    <label for="comments" class="block text-base md:text-lg font-semibold text-gray-800 mb-4">
                        @if($language === 'fr')
                            Commentaires ou suggestions (optionnel)
                        @elseif($language === 'ar')
                            تعليقات أو اقتراحات (اختياري)
                        @elseif($language === 'zh')
                            评论或建议（可选）
                        @else
                            Comments or suggestions (optional)
                        @endif
                    </label>
                    <textarea
                        id="comments"
                        x-model="form.comments"
                        rows="4"
                        class="w-full px-3 py-2 md:px-4 md:py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm md:text-base"
                        :placeholder="getCommentsPlaceholder()"
                    ></textarea>
                </div>

                <!-- Error Message -->
                <div x-show="error" x-text="error" class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 md:p-4 rounded text-sm md:text-base"></div>

                <!-- Submit Button -->
                <div class="text-center pt-4">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="btn-primary text-white px-6 py-3 md:px-8 md:py-4 rounded-lg font-bold text-base md:text-lg shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed w-full sm:w-auto"
                    >
                        <span x-show="!loading" x-text="'📋 ' + getSubmitText()"></span>
                        <span x-show="loading" x-text="getLoadingText()"></span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Success Message -->
        <div x-show="submitted" class="bg-white rounded-xl shadow-lg p-6 md:p-8 text-center" x-cloak>
            <div class="text-5xl md:text-6xl mb-4">🎉</div>
            <h2 class="text-2xl md:text-3xl font-bold text-green-600 mb-4">
                @if($language === 'fr')
                    Merci beaucoup!
                @elseif($language === 'ar')
                    شكراً جزيلاً!
                @elseif($language === 'zh')
                    非常感谢！
                @else
                    Thank you very much!
                @endif
            </h2>
            <p class="text-base md:text-lg text-gray-700 mb-6 px-2">
                @if($language === 'fr')
                    Votre avis a été enregistré avec succès.<br>
                    Nous apprécions grandement votre contribution pour améliorer nos services.
                @elseif($language === 'ar')
                    تم تسجيل رأيك بنجاح.<br>
                    نقدر مساهمتك في تحسين خدماتنا.
                @elseif($language === 'zh')
                    您的意见已成功记录。<br>
                    我们非常感谢您为改进我们的服务所做的贡献。
                @else
                    Your feedback has been successfully recorded.<br>
                    We greatly appreciate your contribution to improving our services.
                @endif
            </p>
            <div class="h-1 bg-gradient-to-r from-transparent via-green-500 to-transparent my-4 md:my-6"></div>
            <p class="text-sm md:text-base text-gray-600">
                @if($language === 'fr')
                    <strong>L'équipe de l'Hôpital Al Shifa</strong><br>
                    Djibouti
                @elseif($language === 'ar')
                    <strong>فريق مستشفى الشفاء</strong><br>
                    جيبوتي
                @elseif($language === 'zh')
                    <strong>Al Shifa 医院团队</strong><br>
                    吉布提
                @else
                    <strong>Al Shifa Hospital Team</strong><br>
                    Djibouti
                @endif
            </p>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-gray-600 text-sm">
            <p>&copy; 2025 Hôpital Al Shifa - Djibouti</p>
        </div>
    </div>

    <script>
        function feedbackApp() {
            const language = '{{ $language ?? "fr" }}';

            const translations = {
                fr: {
                    ratings: ['Très insatisfait', 'Insatisfait', 'Neutre', 'Satisfait', 'Très satisfait'],
                    q3Options: ['Oui, très satisfait', 'Oui, satisfait', 'Moyennement', 'Non, peu satisfait', 'Non, pas du tout'],
                    yes: 'Oui',
                    no: 'Non',
                    placeholder: 'Partagez vos commentaires ou suggestions pour nous aider à améliorer...',
                    submit: 'Envoyer le questionnaire',
                    loading: 'Envoi en cours...',
                    validationError: 'Veuillez répondre à toutes les questions obligatoires.'
                },
                ar: {
                    ratings: ['غير راضٍ جداً', 'غير راضٍ', 'محايد', 'راضٍ', 'راضٍ جداً'],
                    q3Options: ['نعم، راضٍ جداً', 'نعم، راضٍ', 'متوسط', 'لا، قليل الرضا', 'لا، غير راضٍ على الإطلاق'],
                    yes: 'نعم',
                    no: 'لا',
                    placeholder: 'شارك تعليقاتك أو اقتراحاتك لمساعدتنا في التحسين...',
                    submit: 'إرسال الاستبيان',
                    loading: 'جاري الإرسال...',
                    validationError: 'يرجى الإجابة على جميع الأسئلة المطلوبة.'
                },
                zh: {
                    ratings: ['非常不满意', '不满意', '一般', '满意', '非常满意'],
                    q3Options: ['是的，非常满意', '是的，满意', '一般', '不，不太满意', '不，完全不满意'],
                    yes: '是',
                    no: '否',
                    placeholder: '分享您的评论或建议以帮助我们改进...',
                    submit: '提交问卷',
                    loading: '正在发送...',
                    validationError: '请回答所有必填问题。'
                },
                en: {
                    ratings: ['Very dissatisfied', 'Dissatisfied', 'Neutral', 'Satisfied', 'Very satisfied'],
                    q3Options: ['Yes, very satisfied', 'Yes, satisfied', 'Moderately', 'No, not very satisfied', 'No, not at all'],
                    yes: 'Yes',
                    no: 'No',
                    placeholder: 'Share your comments or suggestions to help us improve...',
                    submit: 'Submit Survey',
                    loading: 'Sending...',
                    validationError: 'Please answer all required questions.'
                }
            };

            const t = translations[language] || translations.fr;

            return {
                form: {
                    q1: null,
                    q2: null,
                    q3: null,
                    q4: null,
                    comments: ''
                },
                loading: false,
                error: '',
                submitted: false,

                getRatingLabel(rating) {
                    return t.ratings[rating - 1];
                },

                getQ3Options() {
                    return t.q3Options;
                },

                getYesText() {
                    return t.yes;
                },

                getNoText() {
                    return t.no;
                },

                getCommentsPlaceholder() {
                    return t.placeholder;
                },

                getSubmitText() {
                    return t.submit;
                },

                getLoadingText() {
                    return t.loading;
                },

                // Convert responses to French for database storage
                convertToFrench() {
                    // Mapping tables for converting to French
                    const q1ToFrench = {
                        1: 1, 2: 2, 3: 3, 4: 4, 5: 5  // Q1 is numeric, no conversion needed
                    };

                    const q2ToFrench = {
                        1: 1, 2: 2, 3: 3, 4: 4, 5: 5  // Q2 is numeric, no conversion needed
                    };

                    // Q3 - Cleanliness satisfaction options to French
                    const q3ToFrench = {
                        // French
                        'Oui, très satisfait': 'Oui, très satisfait',
                        'Oui, satisfait': 'Oui, satisfait',
                        'Moyennement': 'Moyennement',
                        'Non, peu satisfait': 'Non, peu satisfait',
                        'Non, pas du tout': 'Non, pas du tout',
                        // Arabic
                        'نعم، راضٍ جداً': 'Oui, très satisfait',
                        'نعم، راضٍ': 'Oui, satisfait',
                        'متوسط': 'Moyennement',
                        'لا، قليل الرضا': 'Non, peu satisfait',
                        'لا، غير راضٍ على الإطلاق': 'Non, pas du tout',
                        // Chinese
                        '是的，非常满意': 'Oui, très satisfait',
                        '是的，满意': 'Oui, satisfait',
                        '一般': 'Moyennement',
                        '不，不太满意': 'Non, peu satisfait',
                        '不，完全不满意': 'Non, pas du tout',
                        // English
                        'Yes, very satisfied': 'Oui, très satisfait',
                        'Yes, satisfied': 'Oui, satisfait',
                        'Moderately': 'Moyennement',
                        'No, not very satisfied': 'Non, peu satisfait',
                        'No, not at all': 'Non, pas du tout'
                    };

                    // Q4 - Recommendation to French
                    const q4ToFrench = {
                        // French
                        'Oui': 'Oui',
                        'Non': 'Non',
                        // Arabic
                        'نعم': 'Oui',
                        'لا': 'Non',
                        // Chinese
                        '是': 'Oui',
                        '否': 'Non',
                        // English
                        'Yes': 'Oui',
                        'No': 'Non'
                    };

                    return {
                        q1: this.form.q1,  // Numeric value
                        q2: this.form.q2,  // Numeric value
                        q3: q3ToFrench[this.form.q3] || this.form.q3,
                        q4: q4ToFrench[this.form.q4] || this.form.q4,
                        comments: this.form.comments  // Keep as is (free text)
                    };
                },

                async submitFeedback() {
                    this.error = '';

                    // Validation
                    if (!this.form.q1 || !this.form.q2 || !this.form.q3 || !this.form.q4) {
                        this.error = t.validationError;
                        return;
                    }

                    this.loading = true;

                    try {
                        const urlParams = new URLSearchParams(window.location.search);
                        const code = urlParams.get('code');

                        // Convert all responses to French before sending
                        const frenchData = this.convertToFrench();

                        const response = await fetch('/api/feedback', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({
                                confirmation_code: code,
                                ...frenchData
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.submitted = true;
                        } else {
                            const errorMessages = {
                                fr: 'Une erreur est survenue lors de l\'envoi.',
                                ar: 'حدث خطأ أثناء الإرسال.',
                                zh: '发送时发生错误。',
                                en: 'An error occurred during submission.'
                            };
                            this.error = data.message || errorMessages[language] || errorMessages.fr;
                        }
                    } catch (error) {
                        const catchErrorMessages = {
                            fr: 'Une erreur est survenue. Veuillez réessayer.',
                            ar: 'حدث خطأ. يرجى المحاولة مرة أخرى.',
                            zh: '发生错误。请重试。',
                            en: 'An error occurred. Please try again.'
                        };
                        this.error = catchErrorMessages[language] || catchErrorMessages.fr;
                    } finally {
                        this.loading = false;
                    }
                }
            };
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</body>
</html>
