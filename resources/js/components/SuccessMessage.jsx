import React from 'react';
import { useTranslation } from 'react-i18next';

function SuccessMessage({ booking, onNewBooking }) {
    const { t } = useTranslation();

    const formatDate = (dateString) => {
        try {
            const date = new Date(dateString);
            const options = { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' };
            return date.toLocaleDateString('fr-FR', options);
        } catch (error) {
            return dateString;
        }
    };

    const formatTime = (timeString) => {
        return timeString.substring(0, 5);
    };

    return (
        <div className="p-8 md:p-12 text-center">
            {/* Success Icon */}
            <div className="inline-block mb-6">
                <div className="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                    <svg className="w-12 h-12 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            {/* Success Title */}
            <h2 className="text-3xl md:text-4xl font-bold text-green-600 mb-4">
                {t('success.title')}
            </h2>

            <p className="text-lg text-gray-600 mb-8">
                {t('success.message')}
            </p>

            {/* Confirmation Code */}
            <div className="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 mb-8">
                <p className="text-sm text-gray-600 mb-2">{t('success.code')}</p>
                <p className="text-3xl font-bold text-blue-600 tracking-wider">
                    {booking.booking.confirmation_code}
                </p>
            </div>

            {/* Email Confirmation */}
            <div className="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-8">
                <div className="flex items-center justify-center gap-2">
                    <svg className="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <p className="text-sm text-yellow-800">
                        {t('success.checkEmail')} <strong>{booking.booking.visitor_email}</strong>
                    </p>
                </div>
            </div>

            {/* Booking Details */}
            <div className="bg-gray-50 rounded-lg p-6 mb-8 text-left max-w-md mx-auto">
                <h3 className="text-xl font-bold text-gray-800 mb-4 text-center">
                    {t('success.details')}
                </h3>

                <div className="space-y-3">
                    <div className="flex justify-between items-center border-b border-gray-200 pb-2">
                        <span className="text-gray-600">{t('success.name')}:</span>
                        <span className="font-medium text-gray-800">{booking.booking.visitor_name}</span>
                    </div>

                    <div className="flex justify-between items-center border-b border-gray-200 pb-2">
                        <span className="text-gray-600">{t('success.date')}:</span>
                        <span className="font-medium text-gray-800">
                            {formatDate(booking.booking.time_slot?.date || booking.booking.created_at)}
                        </span>
                    </div>

                    <div className="flex justify-between items-center">
                        <span className="text-gray-600">{t('success.time')}:</span>
                        <span className="font-medium text-gray-800">
                            {booking.booking.time_slot ? (
                                <>
                                    {formatTime(booking.booking.time_slot.start_time)} - {formatTime(booking.booking.time_slot.end_time)}
                                </>
                            ) : 'N/A'}
                        </span>
                    </div>
                </div>
            </div>

            {/* New Booking Button */}
            <button
                onClick={onNewBooking}
                className="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
            >
                {t('success.newBooking')}
            </button>
        </div>
    );
}

export default SuccessMessage;
