export default function({ app }) {
    if (typeof window === 'undefined') return;

    const langToLocaleMap = {
        'en-GB': 'en',
        'ar-SA': 'ar'
    };

    const savedLang = localStorage.getItem('lang');

    if (savedLang && app.i18n) {
        const localeCode = langToLocaleMap[savedLang];
        if (localeCode) {
            app.i18n.locale = localeCode;
            app.i18n.defaultLocale = localeCode;
        }
    } else {
        localStorage.setItem('lang', 'en-GB');
        if (app.i18n) {
            app.i18n.locale = 'en';
            app.i18n.defaultLocale = 'en';
        }
    }
}
