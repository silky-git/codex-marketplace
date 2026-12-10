export default function({ $axios, redirect, store, route, app }) {
    // Request interceptor to set X-DEFAULT-LANG header based on current locale
    $axios.onRequest(config => {
        try {
            const locale = app.i18n?.locale || app.$i18n?.locale || 'en';

            const langMap = {
                en: 'en-GB',
                ar: 'ar-SA'
            };

            const langHeader = langMap[locale] || 'en-GB';
            config.headers['X-DEFAULT-LANG'] = langHeader;

            return config;
        } catch (error) {
            return config;
        }
    });

    $axios.onError(error => {
        const code = parseInt(error.response && error.response.status);
        if (code === 400) {
            redirect('/pages/404');
        }

        if (code === 401) {
            const userToken = store.state.login.token;

            const protectedActions = [
                'checkout',
                'order',
                'quotation',
                'cart',
                'profile',
                'address',
                'wishlist'
            ];

            const isProtectedAction = protectedActions.some(action =>
                error.config.url.includes(action)
            );

            if (isProtectedAction && !userToken) {
                redirect('/pages/login');
            }
        }
    });
}
