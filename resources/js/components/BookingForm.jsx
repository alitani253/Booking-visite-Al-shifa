import React, { useState } from 'react';
import { useTranslation } from 'react-i18next';
import DateSelector from './DateSelector';
import TimeSlotSelector from './TimeSlotSelector';
import axios from 'axios';

function BookingForm({ onSuccess }) {
    const { t, i18n } = useTranslation();
    const [formData, setFormData] = useState({
        visitor_name: '',
        visitor_email: '',
        selectedDate: null,
        time_slot_id: null
    });
    const [errors, setErrors] = useState({});
    const [isSubmitting, setIsSubmitting] = useState(false);

    const handleInputChange = (e) => {
        const { name, value } = e.target;
        setFormData(prev => ({
            ...prev,
            [name]: value
        }));
        // Clear error for this field
        if (errors[name]) {
            setErrors(prev => ({
                ...prev,
                [name]: null
            }));
        }
    };

    const handleDateSelect = (date) => {
        setFormData(prev => ({
            ...prev,
            selectedDate: date,
            time_slot_id: null // Reset time slot when date changes
        }));
    };

    const handleTimeSlotSelect = (slotId) => {
        setFormData(prev => ({
            ...prev,
            time_slot_id: slotId
        }));
    };

    const validateForm = () => {
        const newErrors = {};

        if (!formData.visitor_name.trim()) {
            newErrors.visitor_name = t('error.required');
        }

        if (!formData.visitor_email.trim()) {
            newErrors.visitor_email = t('error.required');
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(formData.visitor_email)) {
            newErrors.visitor_email = t('error.invalidEmail');
        }

        if (!formData.selectedDate) {
            newErrors.selectedDate = t('error.required');
        }

        if (!formData.time_slot_id) {
            newErrors.time_slot_id = t('error.required');
        }

        setErrors(newErrors);
        return Object.keys(newErrors).length === 0;
    };

    const handleSubmit = async (e) => {
        e.preventDefault();

        if (!validateForm()) {
            return;
        }

        setIsSubmitting(true);

        try {
            const response = await axios.post('/api/bookings', {
                visitor_name: formData.visitor_name,
                visitor_email: formData.visitor_email,
                time_slot_id: formData.time_slot_id,
                language: i18n.language
            });

            if (response.data.success) {
                onSuccess(response.data.data);
            }
        } catch (error) {
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            } else {
                alert(t('error.generic'));
            }
        } finally {
            setIsSubmitting(false);
        }
    };

    return (
        <form onSubmit={handleSubmit} className="p-6 md:p-8">
            {/* Personal Information */}
            <div className="mb-8">
                <h2 className="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    {t('form.name')}
                </h2>

                <div className="space-y-4">
                    <div>
                        <label htmlFor="visitor_name" className="block text-sm font-medium text-gray-700 mb-2">
                            {t('form.name')} *
                        </label>
                        <input
                            type="text"
                            id="visitor_name"
                            name="visitor_name"
                            value={formData.visitor_name}
                            onChange={handleInputChange}
                            placeholder={t('form.namePlaceholder')}
                            className={`w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition ${
                                errors.visitor_name ? 'border-red-500' : 'border-gray-300'
                            }`}
                        />
                        {errors.visitor_name && (
                            <p className="mt-1 text-sm text-red-600">{errors.visitor_name}</p>
                        )}
                    </div>

                    <div>
                        <label htmlFor="visitor_email" className="block text-sm font-medium text-gray-700 mb-2">
                            {t('form.email')} *
                        </label>
                        <input
                            type="email"
                            id="visitor_email"
                            name="visitor_email"
                            value={formData.visitor_email}
                            onChange={handleInputChange}
                            placeholder={t('form.emailPlaceholder')}
                            className={`w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition ${
                                errors.visitor_email ? 'border-red-500' : 'border-gray-300'
                            }`}
                        />
                        {errors.visitor_email && (
                            <p className="mt-1 text-sm text-red-600">{errors.visitor_email}</p>
                        )}
                    </div>
                </div>
            </div>

            {/* Date Selection */}
            <div className="mb-8">
                <h2 className="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    {t('form.selectDate')}
                </h2>
                <DateSelector
                    selectedDate={formData.selectedDate}
                    onDateSelect={handleDateSelect}
                />
                {errors.selectedDate && (
                    <p className="mt-2 text-sm text-red-600">{errors.selectedDate}</p>
                )}
            </div>

            {/* Time Slot Selection */}
            {formData.selectedDate && (
                <div className="mb-8">
                    <h2 className="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <svg className="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {t('form.selectTime')}
                    </h2>
                    <TimeSlotSelector
                        date={formData.selectedDate}
                        selectedSlotId={formData.time_slot_id}
                        onSlotSelect={handleTimeSlotSelect}
                    />
                    {errors.time_slot_id && (
                        <p className="mt-2 text-sm text-red-600">{errors.time_slot_id}</p>
                    )}
                </div>
            )}

            {/* Submit Button */}
            <button
                type="submit"
                disabled={isSubmitting}
                className={`w-full py-4 px-6 rounded-lg font-bold text-lg transition-all duration-200 ${
                    isSubmitting
                        ? 'bg-gray-400 cursor-not-allowed'
                        : 'bg-blue-600 hover:bg-blue-700 text-white shadow-lg hover:shadow-xl transform hover:-translate-y-1'
                }`}
            >
                {isSubmitting ? t('form.submitting') : t('form.submit')}
            </button>
        </form>
    );
}

export default BookingForm;
