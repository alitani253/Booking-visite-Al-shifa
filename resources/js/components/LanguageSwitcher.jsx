import React from 'react';
import { useTranslation } from 'react-i18next';

function LanguageSwitcher() {
    const { i18n } = useTranslation();

    const languages = [
        { code: 'fr', label: 'FR', flag: '🇫🇷' },
        { code: 'ar', label: 'AR', flag: '🇸🇦' },
        { code: 'en', label: 'EN', flag: '🇬🇧' }
    ];

    return (
        <div className="flex gap-2 bg-white rounded-full p-1 shadow-md">
            {languages.map((lang) => (
                <button
                    key={lang.code}
                    onClick={() => i18n.changeLanguage(lang.code)}
                    className={`
                        px-3 py-1 rounded-full text-sm font-medium transition-all duration-200
                        ${i18n.language === lang.code
                            ? 'bg-blue-600 text-white shadow-md'
                            : 'text-gray-600 hover:bg-gray-100'
                        }
                    `}
                >
                    <span className="mr-1">{lang.flag}</span>
                    {lang.label}
                </button>
            ))}
        </div>
    );
}

export default LanguageSwitcher;
