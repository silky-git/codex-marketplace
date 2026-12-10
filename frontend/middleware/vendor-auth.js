/**
 * Vendor Hub Authorization Middleware
 *
 * Security middleware that ensures only authenticated vendor users can access
 * the Vendor Hub dashboard. Implements a two-tier authorization check:
 *
 * 1. Authentication Check: Verifies user has a valid token in Vuex store
 * 2. Role Check: Validates companyType is 'vendor' from localStorage
 *
 * Unauthorized Access Handling:
 * - Not logged in → Redirect to login with return URL saved
 * - Logged in but not vendor → Show error toast and redirect to homepage
 *
 * Applied to: All pages under /vendor-hub/* via layout middleware
 *
 * @param {Object} context - Nuxt context object
 * @param {Function} context.redirect - Nuxt redirect function
 * @param {Object} context.store - Vuex store instance
 * @param {Object} context.route - Current route object
 * @param {Object} context.app - Nuxt app instance (for i18n and plugins)
 */
export default function({ redirect, store, route, app }) {
    // Check if user is authenticated
    const isAuthenticated = store.state.login.token;

    if (!isAuthenticated) {
        // Store the intended destination for after login
        if (process.client) {
            localStorage.setItem('redirect_after_login', route.fullPath);
        }
        // Redirect to login page
        return redirect(app.localePath('/pages/login'));
    }

    // Check if user is a vendor
    if (process.client) {
        const companyType = localStorage.getItem('companyType');

        if (companyType !== 'vendor') {
            // User is logged in but not a vendor - show unauthorized
            app.$vToastify?.error(
                app.i18n.t('hub.unauthorizedAccess') ||
                    'Unauthorized: Vendor access only'
            );
            return redirect(app.localePath('/'));
        }
    }
}
