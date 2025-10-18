import React, { useState, useEffect } from 'react';
import { useTranslation } from 'react-i18next';
import axios from 'axios';

function TimeSlotSelector({ date, selectedSlotId, onSlotSelect }) {
    const { t } = useTranslation();
    const [timeSlots, setTimeSlots] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        if (date) {
            fetchTimeSlots();
        }
    }, [date]);

    const fetchTimeSlots = async () => {
        setLoading(true);
        try {
            const response = await axios.get('/api/time-slots/available-slots', {
                params: { date }
            });
            if (response.data.success) {
                setTimeSlots(response.data.data);
            }
        } catch (error) {
            console.error('Error fetching time slots:', error);
        } finally {
            setLoading(false);
        }
    };

    const formatTime = (timeString) => {
        return timeString.substring(0, 5); // Extract HH:MM
    };

    if (loading) {
        return (
            <div className="flex justify-center py-8">
                <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
        );
    }

    if (timeSlots.length === 0) {
        return (
            <div className="text-center py-8 text-gray-500">
                <svg className="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p className="text-lg">{t('calendar.noSlots')}</p>
            </div>
        );
    }

    return (
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            {timeSlots.map((slot) => (
                <button
                    key={slot.id}
                    type="button"
                    onClick={() => onSlotSelect(slot.id)}
                    disabled={!slot.is_available}
                    className={`
                        p-5 rounded-lg border-2 transition-all duration-200
                        ${selectedSlotId === slot.id
                            ? 'border-blue-600 bg-blue-50 shadow-lg'
                            : slot.is_available
                                ? 'border-gray-200 hover:border-blue-300 hover:bg-blue-50 hover:shadow-md'
                                : 'border-gray-200 bg-gray-50 opacity-50 cursor-not-allowed'
                        }
                    `}
                >
                    <div className="flex items-center justify-between mb-2">
                        <div className="flex items-center gap-2">
                            <svg className="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span className="font-bold text-lg text-gray-800">
                                {formatTime(slot.start_time)} - {formatTime(slot.end_time)}
                            </span>
                        </div>
                    </div>

                    <div className="flex items-center gap-2 text-sm">
                        <svg className={`w-4 h-4 ${slot.available_spots > 10 ? 'text-green-500' : slot.available_spots > 0 ? 'text-orange-500' : 'text-red-500'}`} fill="currentColor" viewBox="0 0 20 20">
                            <path fillRule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clipRule="evenodd" />
                        </svg>
                        <span className={`${slot.available_spots > 10 ? 'text-green-600' : slot.available_spots > 0 ? 'text-orange-600' : 'text-red-600'} font-medium`}>
                            {slot.available_spots} {t('form.availableSpots')}
                        </span>
                    </div>
                </button>
            ))}
        </div>
    );
}

export default TimeSlotSelector;
