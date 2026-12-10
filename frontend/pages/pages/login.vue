<template>
    <div class="loginBg">
        <div class="loginCard">
            <div class="loginHead">
                <img
                    src="/images/logo-indeal.png"
                    alt="Indeal Logo"
                    style="width: 120px; height: auto; margin-bottom: 8px;"
                />
                <h1>{{ $t('login.header') || 'Indeal Marketplace' }}</h1>
                <p>{{ $t('login.subtitle') || 'Sign in to your account' }}</p>
            </div>

            <!-- <div style="display:flex;justify-content:center;margin-bottom:10px">
                <div class="pill">
                    <span style="font-size:12px">{{ $t('language') }}</span>
                    <select :value="$i18n.locale" @change="setLocale" style="padding:8px 10px;border-radius:999px;border:1px solid var(--border);background:rgba(255,255,255,.92);">
                        <option value="en">English</option>
                        <option value="ar">العربية</option>
                    </select>
                </div>
            </div> -->

            <form class="form" @submit.prevent="submitLogin">
                <!-- Error Message Alert -->
                <div v-if="errorMessage" class="errorAlert">
                    <svg
                        width="18"
                        height="18"
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"
                            fill="currentColor"
                        />
                    </svg>
                    <span>{{ errorMessage }}</span>
                </div>

                <input
                    type="email"
                    :placeholder="$t('login.email')"
                    v-model="email"
                    required
                />
                <div style="position:relative">
                    <input
                        :type="showPwd ? 'text' : 'password'"
                        :placeholder="$t('login.password')"
                        v-model="password"
                        required
                        style="width:100%;padding-inline-end:44px"
                    />
                    <button
                        type="button"
                        class="iconBtn"
                        style="position:absolute;top:50%;transform:translateY(-50%);inset-inline-end:8px;padding:8px 10px"
                        @click="showPwd = !showPwd"
                        aria-label="Toggle password visibility"
                    >
                        <span style="font-size:12px">{{
                            showPwd ? $t('login.hide') : $t('login.show')
                        }}</span>
                    </button>
                </div>

                <div class="formRow">
                    <label class="checkbox">
                        <input type="checkbox" v-model="rememberMe" />
                        <span>{{
                            $t('login.rememberMe') || 'Remember me'
                        }}</span>
                    </label>
                </div>

                <button
                    class="btn"
                    type="submit"
                    style="width:100%;justify-content:center"
                    :disabled="loading"
                >
                    <span v-if="!loading">{{
                        $t('login.button') || 'LOG IN'
                    }}</span>
                    <span
                        v-if="loading"
                        class="spinner-border spinner-border-sm"
                        role="status"
                        aria-hidden="true"
                    ></span>
                    <span v-if="loading"></span>
                </button>

                <div class="smallHint" style="margin-top: 16px;">
                    {{ $t('login.noaccount') || "Don't have an account?" }}
                    <nuxt-link
                        to="/pages/signup"
                        style="color: var(--accent-600); font-weight: 600; text-decoration: underline;"
                    >
                        {{ $t('signUp') || 'Sign up' }}
                    </nuxt-link>
                </div>
                <div class="smallHint" style="margin-top: 16px;">
                    <nuxt-link
                        to="/"
                        style="color: #29265f; font-weight: 600; "
                    >
                        {{ $t('login.backHome') || 'Back to the Home Page' }}
                    </nuxt-link>
                </div>
            </form>
        </div>
    </div>
</template>
<script>
import { mapGetters, mapActions, mapMutations } from 'vuex';

export default {
    middleware: ['auth'],
    layout: 'auth',
    data: function() {
        return {
            email: '',
            password: '',
            rememberMe: false,
            showPwd: false,
            loading: false,
            errorMessage: ''
        };
    },
    mounted() {
        // Auto-fill credentials if coming from registration
        const loginEmail = sessionStorage.getItem('loginEmail');
        const loginPassword = sessionStorage.getItem('loginPassword');

        if (loginEmail && loginPassword) {
            this.email = loginEmail;
            this.password = loginPassword;

            // Clear the session storage after retrieving
            sessionStorage.removeItem('loginEmail');
            sessionStorage.removeItem('loginPassword');
        }

        // Check for redirect parameter in URL query
        const redirectPath = this.$route.query.redirect;
        if (redirectPath) {
            localStorage.setItem('redirect_after_login', redirectPath);
        }
    },
    computed: {
        ...mapGetters('login', ['getErrorMessage'])
    },
    methods: {
        ...mapActions('login', ['login']),
        async submitLogin() {
            this.loading = true;
            this.errorMessage = ''; // Clear previous errors
            try {
                await this.login({
                    email: this.email,
                    password: this.password
                });
            } catch (error) {
                console.error('Login error:', error);
                // Set error message from store
                this.errorMessage =
                    this.getErrorMessage || 'Login failed. Please try again.';
            } finally {
                this.loading = false;
            }
        }
        // setLocale(e) {
        //     this.$i18n.locale = e.target.value;
        // }
    }
};
</script>

<style scoped>
:root {
    --bg: #f6f8fc;
    --surface: #ffffff;
    --text: #0f172a;
    --muted: #64748b;
    --border: #e6eaf2;

    --primary-900: #172554;
    --primary-800: #1e2f7a;
    --primary-700: #243b9d;

    --accent-500: #2dd4bf;
    --accent-600: #14b8a6;

    --success-500: #22c55e;
    --danger-500: #ef4444;
    --warning-500: #f59e0b;

    --radius: 16px;
    --radius-sm: 12px;
    --shadow: 0 10px 30px rgba(2, 6, 23, 0.08);
    --shadow-sm: 0 6px 18px rgba(2, 6, 23, 0.06);

    --font: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial,
        'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji';
    --font-ar: 'Noto Kufi Arabic', 'Noto Naskh Arabic', Tahoma, Arial,
        var(--font);
}

:deep(html),
:deep(body) {
    margin: 0;
    font-family: var(--font);
    background: radial-gradient(
            1100px 700px at 10% 0%,
            rgba(45, 212, 191, 0.14),
            transparent 55%
        ),
        radial-gradient(
            900px 600px at 90% 10%,
            rgba(36, 59, 157, 0.12),
            transparent 55%
        ),
        var(--bg);
    color: var(--text);
    height: 100%;
}

:deep(a) {
    color: inherit;
    text-decoration: none;
}
:deep(button),
:deep(input),
:deep(select) {
    font-family: inherit;
}

.loginBg {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 20px;
    background: radial-gradient(
            1100px 700px at 10% 0%,
            rgba(45, 212, 191, 0.14),
            transparent 55%
        ),
        radial-gradient(
            900px 600px at 90% 10%,
            rgba(36, 59, 157, 0.12),
            transparent 55%
        ),
        var(--bg);
}

.loginCard {
    width: min(460px, 92vw);
    background: rgba(255, 255, 255, 0.86);
    border: 1px solid var(--border);
    border-radius: 24px;
    box-shadow: var(--shadow);
    padding: 22px;
}

.loginHead {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 8px;
    margin-bottom: 16px;
}

.loginHead .mark {
    width: 64px;
    height: 64px;
    border-radius: 22px;
    background: radial-gradient(
        circle at 30% 30%,
        rgba(45, 212, 191, 0.4),
        rgba(36, 59, 157, 0.28)
    );
    border: 1px solid rgba(36, 59, 157, 0.2);
    display: grid;
    place-items: center;
}

.loginHead h1 {
    margin: 6px 0 0;
    font-size: 18px;
    color: var(--text);
}

.loginHead p {
    margin: 0;
    color: var(--text);
    font-size: 13px;
}

.form {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 14px;
}

.form input {
    border: 1px solid var(--border);
    background: rgba(255, 255, 255, 0.9);
    border-radius: 12px;
    padding: 10px 12px;
    outline: none;
    color: var(--text);
    font-family: inherit;
    width: 100%;
}

.form input:focus {
    border-color: rgba(36, 59, 157, 0.35);
    box-shadow: 0 0 0 4px rgba(36, 59, 157, 0.1);
}

.formRow {
    display: flex;
    gap: 10px;
    align-items: center;
    justify-content: space-between;
}

.checkbox {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text);
    font-size: 13px;
    cursor: pointer;
}

.checkbox input {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.btn {
    border: 1px solid rgba(36, 59, 157, 0.22);
    background: linear-gradient(
        180deg,
        rgba(36, 59, 157, 1) 0%,
        rgba(30, 47, 122, 1) 100%
    );
    color: #fff;
    border-radius: 14px;
    padding: 10px 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 10px 18px rgba(23, 37, 84, 0.12);
    font-family: inherit;
    font-size: inherit;
}

.btn:hover {
    filter: brightness(1.05);
}

.smallHint {
    margin-top: 10px;
    color: #0f172a;
    font-size: 15px;
    text-align: center;
}

.pill {
    border: 1px solid var(--border);
    background: rgba(255, 255, 255, 0.9);
    border-radius: 999px;
    padding: 8px 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    color: var(--text);
}

.pill select {
    border: none;
    background: transparent;
    outline: none;
    color: var(--text);
    font-family: inherit;
    cursor: pointer;
}

.iconBtn {
    border: 1px solid var(--border);
    background: rgba(255, 255, 255, 0.92);
    border-radius: 14px;
    padding: 10px 12px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary-800);
    font-family: inherit;
}

.iconBtn:hover {
    border-color: rgba(36, 59, 157, 0.28);
    box-shadow: 0 0 0 4px rgba(36, 59, 157, 0.08);
}

.errorAlert {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 12px;
    padding: 12px 14px;
    color: #dc2626;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideDown 0.3s ease-out;
}

.errorAlert svg {
    flex-shrink: 0;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
