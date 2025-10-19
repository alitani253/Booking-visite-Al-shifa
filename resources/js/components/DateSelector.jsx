import React, { useState, useEffect } from 'react';
import { useTranslation } from 'react-i18next';
import axios from 'axios';

function DateSelector({ selectedDate, onDateSelect }) {
    const { t } = useTranslation();
    const [availableDates, setAvailableDates] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchAvailableDates();
    }, []);

    const fetchAvailableDates = async () => {
        setLoading(true);
        try {
            const response = await axios.get('/api/time-slots/available-dates', {
                params: { days: 30 }
            });
            if (response.data.success) {
                setAvailableDates(response.data.data);
            }
        } catch (error) {
            console.error('Error fetching dates:', error);
        } finally {
            setLoading(false);
        }
    };

    const formatDate = (dateString) => {
        try {
            const date = new Date(dateString);
            const options = { weekday: 'short', day: '2-digit', month: 'short' };
            return date.toLocaleDateString('fr-FR', options);
        } catch (error) {
            return dateString;
        }
    };

    if (loading) {
        return (
            <div className="flex justify-center py-8">
                <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
        );
    }

    return (
        <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3">
            {availableDates.map((dateObj) => (
                <button
                    key={dateObj.date}
                    type="button"
                    onClick={() => onDateSelect(dateObj.date)}
                    className={`
                        p-4 rounded-lg border-2 transition-all duration-200 text-center
                        ${selectedDate === dateObj.date
                            ? 'border-blue-600 bg-blue-50 shadow-md'
                            : 'border-gray-200 hover:border-blue-300 hover:bg-blue-50'
                        }
                    `}
                >
                    <div className="font-bold text-lg text-gray-800">
                        {formatDate(dateObj.date)}
                    </div>
                </button>
            ))}
        </div>
    );
}

export default DateSelector;
