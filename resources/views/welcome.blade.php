<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Réservation de Visite</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 to-cyan-50 min-h-screen">
    <div x-data="bookingApp()" x-init="init()" :class="{ 'rtl': language === 'ar' }" class="py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex-1"></div>
                    <div class="flex-1 text-center">
                        <div class="inline-block bg-white rounded-full p-4 shadow-lg mb-4">
                            <svg class="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 flex justify-end">
                        <!-- Language Switcher -->
                        <div class="flex gap-2 bg-white rounded-full p-1 shadow-md">
                            <button @click="language = 'fr'" :class="language === 'fr' ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100'" class="px-3 py-1 rounded-full text-sm font-medium transition-all">
                                🇫🇷 FR
                            </button>
                            <button @click="language = 'ar'" :class="language === 'ar' ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100'" class="px-3 py-1 rounded-full text-sm font-medium transition-all">
                                🇸🇦 AR
                            </button>
                            <button @click="language = 'en'" :class="language === 'en' ? 'bg-blue-600 text-white shadow-md' : 'text-gray-600 hover:bg-gray-100'" class="px-3 py-1 rounded-full text-sm font-medium transition-all">
                                🇬🇧 EN
                            </button>
                        </div>
                    </div>
                </div>

                <h1 class="text-4xl md:text-5xl font-bold text-blue-900 mb-2" x-text="translations[language].title"></h1>
                <p class="text-lg md:text-xl text-gray-600" x-text="translations[language].subtitle"></p>
            </div>

            <!-- Main Content -->
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden p-6 md:p-8">
                <!-- Success Message -->
                <div x-show="bookingSuccess" x-transition class="text-center" style="display: none;">
                    <div class="inline-block mb-6">
                        <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>

                    <h2 class="text-3xl md:text-4xl font-bold text-green-600 mb-4" x-text="translations[language].success.title"></h2>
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
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span x-text="translations[language].form.name"></span>
                        </h2>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" x-text="translations[language].form.name + ' *'"></label>
                                <input type="text" x-model="form.visitor_name" required :placeholder="translations[language].form.namePlaceholder" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2" x-text="translations[language].form.email + ' *'"></label>
                                <input type="email" x-model="form.visitor_email" required :placeholder="translations[language].form.emailPlaceholder" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                        </div>
                    </div>

                    <!-- Date Selection -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span x-text="translations[language].form.selectDate"></span>
                        </h2>

                        <div x-show="loadingDates" class="flex justify-center py-8">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                        </div>

                        <div x-show="!loadingDates && availableDates.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
                            <template x-for="dateObj in availableDates" :key="dateObj.date">
                                <button type="button" @click="selectDate(dateObj.date)" :class="selectedDate === dateObj.date ? 'border-blue-600 bg-blue-50 shadow-md' : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50'" class="p-4 rounded-lg border-2 transition-all text-center">
                                    <div class="font-bold text-lg text-gray-800" x-text="formatDate(dateObj.date)"></div>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Time Slot Selection -->
                    <div x-show="selectedDate" class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span x-text="translations[language].form.selectTime"></span>
                        </h2>

                        <div x-show="loadingSlots" class="flex justify-center py-8">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                        </div>

                        <div x-show="!loadingSlots && timeSlots.length > 0" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="slot in timeSlots" :key="slot.id">
                                <button type="button" @click="selectSlot(slot)" :class="form.time_slot_id === slot.id ? 'border-blue-600 bg-blue-50 shadow-lg' : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50'" class="p-5 rounded-lg border-2 transition-all">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <span class="font-bold text-lg text-gray-800" x-text="slot.start_time.substring(0, 5) + ' - ' + slot.end_time.substring(0, 5)"></span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm">
                                        <svg :class="slot.available_spots > 10 ? 'text-green-500' : slot.available_spots > 0 ? 'text-orange-500' : 'text-red-500'" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                        <span :class="slot.available_spots > 10 ? 'text-green-600' : slot.available_spots > 0 ? 'text-orange-600' : 'text-red-600'" class="font-medium" x-text="slot.available_spots + ' ' + translations[language].form.availableSpots"></span>
                                    </div>
                                </button>
                            </template>
                        </div>

                        <div x-show="!loadingSlots && timeSlots.length === 0" class="text-center py-8 text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="text-lg" x-text="translations[language].calendar.noSlots"></p>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" :disabled="submitting || !form.time_slot_id" :class="submitting || !form.time_slot_id ? 'bg-gray-400 cursor-not-allowed' : 'bg-blue-600 hover:bg-blue-700 shadow-lg hover:shadow-xl transform hover:-translate-y-1'" class="w-full py-4 px-6 rounded-lg font-bold text-lg text-white transition-all">
                        <span x-show="!submitting" x-text="translations[language].form.submit"></span>
                        <span x-show="submitting" x-text="translations[language].form.submitting"></span>
                    </button>
                </form>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 text-gray-600">
                <p class="text-sm">© 2025  Djibouti - <span x-text="translations[language].title"></span></p>
            </div>
        </div>
    </div>

    <script>
        function bookingApp() {
            return {
                language: localStorage.getItem('language') || 'fr',
                translations: {
                    fr: {
                        title: "Réservation de Visite",
                        subtitle: "Nouvel Hôpital  Al Shifa - Djibouti",
                        form: {
                            name: "Nom complet",
                            namePlaceholder: "Entrez votre nom complet",
                            email: "Adresse email",
                            emailPlaceholder: "exemple@email.com",
                            selectDate: "Sélectionnez une date",
                            selectTime: "Sélectionnez un créneau horaire",
                            availableSpots: "places disponibles",
                            submit: "Réserver maintenant",
                            submitting: "Réservation en cours..."
                        },
                        success: {
                            title: "Réservation Confirmée !",
                            message: "Votre réservation a été confirmée avec succès.",
                            code: "Code de confirmation",
                            newBooking: "Nouvelle réservation"
                        },
                        calendar: {
                            noSlots: "Aucun créneau disponible pour cette date"
                        }
                    },
                    ar: {
                        title: "حجز الزيارة",
                        subtitle: "مستشفى  الشفاء الجديد - جيبوتي",
                        form: {
                            name: "الاسم الكامل",
                            namePlaceholder: "أدخل اسمك الكامل",
                            email: "عنوان البريد الإلكتروني",
                            emailPlaceholder: "example@email.com",
                            selectDate: "اختر تاريخاً",
                            selectTime: "اختر الوقت المناسب",
                            availableSpots: "مكان متاح",
                            submit: "احجز الآن",
                            submitting: "جاري الحجز..."
                        },
                        success: {
                            title: "تم تأكيد الحجز!",
                            message: "تم تأكيد حجزك بنجاح.",
                            code: "رمز التأكيد",
                            newBooking: "حجز جديد"
                        },
                        calendar: {
                            noSlots: "لا توجد فترات متاحة لهذا التاريخ"
                        }
                    },
                    en: {
                        title: "Visit Booking",
                        subtitle: "New  Al Shifa Hospital - Djibouti",
                        form: {
                            name: "Full Name",
                            namePlaceholder: "Enter your full name",
                            email: "Email Address",
                            emailPlaceholder: "example@email.com",
                            selectDate: "Select a date",
                            selectTime: "Select a time slot",
                            availableSpots: "spots available",
                            submit: "Book Now",
                            submitting: "Booking..."
                        },
                        success: {
                            title: "Booking Confirmed!",
                            message: "Your booking has been confirmed successfully.",
                            code: "Confirmation Code",
                            newBooking: "New Booking"
                        },
                        calendar: {
                            noSlots: "No available slots for this date"
                        }
                    }
                },
                availableDates: [],
                timeSlots: [],
                selectedDate: null,
                form: {
                    visitor_name: '',
                    visitor_email: '',
                    time_slot_id: null
                },
                loadingDates: true,
                loadingSlots: false,
                submitting: false,
                bookingSuccess: false,
                confirmationCode: '',

                init() {
                    this.fetchAvailableDates();
                    this.$watch('language', (value) => {
                        localStorage.setItem('language', value);
                    });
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
                                time_slot_id: this.form.time_slot_id,
                                language: this.language
                            })
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.bookingSuccess = true;
                            this.confirmationCode = data.data.confirmation_code;
                        } else {
                            alert(data.message || this.translations[this.language].error.generic);
                        }
                    } catch (error) {
                        console.error('Error submitting booking:', error);
                        alert(this.translations[this.language].error.generic);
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
                        time_slot_id: null
                    };
                    this.selectedDate = null;
                    this.timeSlots = [];
                    this.fetchAvailableDates();
                }
            }
        }
    </script>
</body>
</html>
