export default function({ app }) {
    if (typeof window === 'undefined') return;

    const langMap = {
        en: 'en-GB',
        ar: 'ar-SA'
    };

    // Sync localStorage with locale every time it changes
    const syncInterval = setInterval(() => {
        try {
            const currentLocale = app.i18n?.locale;
            if (currentLocale) {
                const mapped = langMap[currentLocale] || 'en-GB';
                const stored = localStorage.getItem('lang');

                // Only update if different
                if (stored !== mapped) {
                    localStorage.setItem('lang', mapped);
                }
            }
        } catch (e) {
            console.log('Language persist check error:', e);
        }
    }, 1000); // Check every second
}
