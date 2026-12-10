export default function({ redirect, store, route }) {
    // Check if user is authenticated
    const isAuthenticated = store.state.login.token;

    if (!isAuthenticated) {
        // Store the intended destination
        if (process.client) {
            localStorage.setItem('redirect_after_login', route.fullPath);
        }
        // Redirect to login page
        return redirect('/pages/login-register');
    }
}
