import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';
import BookingForm from './BookingForm';
import LanguageSwitcher from './LanguageSwitcher';
import SuccessMessage from './SuccessMessage';

function App() {
    const { t, i18n } = useTranslation();
    const [bookingSuccess, setBookingSuccess] = useState(null);

    const isRTL = i18n.language === 'ar';

    const handleBookingSuccess = (booking) => {
        setBookingSuccess(booking);
    };

    const handleNewBooking = () => {
        setBookingSuccess(null);
    };

    return (
        <div
            className={`min-h-screen bg-gradient-to-br from-blue-50 to-cyan-50 py-8 px-4 ${isRTL ? 'rtl' : 'ltr'}`}
            dir={isRTL ? 'rtl' : 'ltr'}
        >
            <div className="max-w-4xl mx-auto">
                {/* Header */}
                <div className="text-center mb-8">
                    <div className="flex justify-between items-start mb-4">
                        <div className="flex-1"></div>
                        <div className="flex-1 text-center">
                            <div className="inline-block bg-white rounded-full p-4 shadow-lg mb-4">
                                <svg className="w-16 h-16 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        </div>
                        <div className="flex-1 flex justify-end">
                            <LanguageSwitcher />
                        </div>
                    </div>

                    <h1 className="text-4xl md:text-5xl font-bold text-blue-900 mb-2">
                        {t('title')}
                    </h1>
                    <p className="text-lg md:text-xl text-gray-600">
                        {t('subtitle')}
                    </p>
                </div>

                {/* Main Content */}
                <div className="bg-white rounded-2xl shadow-2xl overflow-hidden">
                    {bookingSuccess ? (
                        <SuccessMessage
                            booking={bookingSuccess}
                            onNewBooking={handleNewBooking}
                        />
                    ) : (
                        <BookingForm onSuccess={handleBookingSuccess} />
                    )}
                </div>

                {/* Footer */}
                <div className="text-center mt-8 text-gray-600">
                    <p className="text-sm">
                        © 2025  Djibouti - {t('title')}
                    </p>
                </div>
            </div>
        </div>
    );
}

export default App;
