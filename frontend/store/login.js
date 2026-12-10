import Repository, { baseLogin } from '~/repositories/repository.js';

const state = function() {
    return {
        token: null || localStorage.getItem('token'),
        didLogOut: false,
        error: null
    };
};
const getters = {
    isAuthenticated(state) {
        return state.token !== null;
    },
    getErrorMessage(state) {
        return state.error;
    },
    getToken(state) {
        return state.token;
    }
};
const mutations = {
    setAdmin(state, payload) {
        state.token = payload.idToken;
        state.didLogOut = false;
    },
    setError(state, payload) {
        state.error = payload;
    }
};
const actions = {
    login({ commit }, { email, password }) {
        let data = new FormData();
        data.append('email', email);
        data.append('password', password);

        return Repository.post(`${baseLogin}/api/auth/login`, data)
            .then(response => {
                if (response.data.user.locale == 'en-GB') {
                    localStorage.setItem('lang', 'en');
                } else {
                    localStorage.setItem('lang', 'ar');
                }

                localStorage.setItem(
                    'companyID',
                    response.data.user.companies.id
                );
                localStorage.setItem('userID', response.data.user.id);
                localStorage.setItem('name', response.data.user.name);
                localStorage.setItem(
                    'imgUrlProfile',
                    response.data.user.image_url
                );
                localStorage.setItem(
                    'imgUrlCompany',
                    response.data.user.companies.image_url
                );
                localStorage.setItem('email', response.data.user.email);
                localStorage.setItem('phone', response.data.user.phone);
                localStorage.setItem(
                    'CompanyName',
                    response.data.user.companies.name
                );
                localStorage.setItem(
                    'companyType',
                    response.data.user.companies.type
                );
                localStorage.setItem(
                    'token',
                    response.data.access_token.accessToken
                );
                commit('setAdmin', {
                    idToken: response.data.access_token.accessToken
                });

                this._vm.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    successDuration: 2000
                });
                this._vm.$vToastify.success('Login successfully');

                // Wait a moment to ensure token/companyID are fully set, then sync cart
                setTimeout(() => {
                    this.dispatch('cart/syncGuestCartToServer')
                        .then(() => {
                            console.log('Cart sync completed successfully');
                            // Check for redirect path
                            const redirectPath = localStorage.getItem(
                                'redirect_after_login'
                            );
                            if (redirectPath) {
                                localStorage.removeItem('redirect_after_login');
                                window.location.href = redirectPath;
                            } else {
                                location.reload();
                            }
                        })
                        .catch(error => {
                            console.error('Cart sync error:', error);
                            // Continue with login even if cart sync fails
                            const redirectPath = localStorage.getItem(
                                'redirect_after_login'
                            );
                            if (redirectPath) {
                                localStorage.removeItem('redirect_after_login');
                                window.location.href = redirectPath;
                            } else {
                                location.reload();
                            }
                        });
                }, 500); // Wait 500ms to ensure token/companyID are fully propagated

                commit('setError', null);
                // localStorage.setItem("token", response.data.idToken);
            })

            .catch(error => {
                let errorMessage = 'Login failed. Please try again.';

                if (error.response) {
                    // Handle different HTTP error codes
                    if (error.response.status === 403) {
                        errorMessage =
                            'Your company account has been disabled. Please contact support.';
                    } else if (error.response.status === 401) {
                        errorMessage =
                            'Invalid email or password. Please try again.';
                    } else if (error.response.status === 422) {
                        errorMessage =
                            'Invalid credentials. Please check your email and password.';
                    } else if (
                        error.response.data &&
                        error.response.data.message
                    ) {
                        errorMessage = error.response.data.message;
                    }
                } else if (error.message) {
                    errorMessage = error.message;
                }

                commit('setError', errorMessage);

                this._vm.$vToastify.setSettings({
                    withBackdrop: false,
                    position: 'top-right',
                    errorDuration: 5000
                });
                this._vm.$vToastify.error(errorMessage);

                throw error; // Re-throw to allow component to handle loading state
            });
    },
    async autoLogin({ commit }) {
        let token = localStorage.getItem('token');
        if (!token) {
            return;
        } else {
            commit('setAdmin', {
                idToken: token,
                didLogOut: false
            });
        }
    },
    logout({ commit }) {
        // Clear localStorage
        localStorage.removeItem('token');
        localStorage.removeItem('userID');
        localStorage.removeItem('companyID');
        localStorage.removeItem('name');
        localStorage.removeItem('email');
        localStorage.removeItem('phone');
        localStorage.removeItem('imgUrlProfile');
        localStorage.removeItem('imgUrlCompany');
        localStorage.removeItem('CompanyName');
        localStorage.removeItem('companyType');
        localStorage.removeItem('lang');
        localStorage.removeItem('guest_cart'); // Clear guest cart on logout

        // Clear token from state
        commit('setAdmin', { idToken: null });

        return Promise.resolve();
    }
};

export default {
    namespaced: true,
    name: 'login',
    state,
    getters,
    actions,
    mutations
};
