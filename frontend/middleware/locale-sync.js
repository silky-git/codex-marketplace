export default function({ app }) {
    const langToLocaleMap = {
        'en-GB': 'en',
        'ar-SA': 'ar'
    };

    const savedLang = localStorage.getItem('lang');

    if (savedLang && app.i18n) {
        const localeCode = langToLocaleMap[savedLang];
        if (localeCode && app.i18n.locale !== localeCode) {
            app.i18n.locale = localeCode;
        }
    }
}
