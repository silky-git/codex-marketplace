export default function({ redirect, app, store, route }) {
    const userToken = store.state.login.token;
    const savedLang = localStorage.getItem('lang');
    const i18n = app.i18n; // Assuming 'i18n' is available through 'app'

    // Convert from storage format to locale code
    const langToLocaleMap = {
        'en-GB': 'en',
        'ar-SA': 'ar'
    };
    const selectedLanguage = langToLocaleMap[savedLang] || 'en';

    // Routes that require authentication
    const protectedRoutes = [
        '/pages/profile',
        // '/pages/addresses',
        '/pages/orders',
        '/pages/rfq',
        '/pages/network-orders',
        '/messages',
        '/shop/checkout',
        '/shop/wishlist',
        // '/shop/dashboard',
        '/chat-vendor',
        '/vendor-messages'
    ];

    const routePath = route.path;
    const isProtectedRoute = protectedRoutes.some(
        protRoute =>
            routePath.startsWith(protRoute) ||
            routePath.startsWith('/ar' + protRoute)
    );

    if (isProtectedRoute && !userToken) {
        redirect('/pages/login');
    }

    if (selectedLanguage === 'ar') {
        i18n.locale = selectedLanguage;
    }
}
