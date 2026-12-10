<template>
    <main class="page">
        <div v-if="!hasProfileData" class="loader-container">
            <div class="loader-spinner"></div>
            <p class="loader-text">
                {{ $t('profile.loading') || 'Loading profile...' }}
            </p>
        </div>
        <div v-else class="container-index">
            <div class="page__header">
                <h1 class="page__title">
                    {{ $t('profile.title') || 'My Profile' }}
                </h1>
                <p class="page__sub">
                    {{
                        $t('profile.subtitle') ||
                            'Update your personal information'
                    }}
                </p>
            </div>

            <div class="row">
                <!-- Profile Card -->
                <aside class="sidebar">
                    <div class="card card__pad">
                        <div class="profile-section">
                            <div class="avatar-wrapper">
                                <img
                                    v-if="formData.image_url"
                                    :src="formData.image_url"
                                    alt="Profile"
                                    class="avatar"
                                />
                                <div v-else class="avatar avatar--placeholder">
                                    <svg
                                        width="48"
                                        height="48"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                    >
                                        <path
                                            d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z"
                                        ></path>
                                    </svg>
                                </div>
                            </div>
                            <h2 class="profile-name">{{ formData.name }}</h2>
                            <p class="profile-email">{{ formData.email }}</p>
                            <p class="profile-phone">{{ formData.phone }}</p>
                            <nuxt-link
                                to="/pages/addresses"
                                class="btn btn--outline btn--block"
                                style="margin-top: 16px;"
                            >
                                <i
                                    class="icon-home"
                                    style="
    margin: 0;
    font-size: medium;
"
                                ></i>
                                {{ $t('menu.myAddresses') || 'My Addresses' }}
                            </nuxt-link>
                            <nuxt-link
                                v-if="isLoggedInVendor && hasCertificate"
                                :to="
                                    localePath(
                                        `/certificate/print/${formData.id}`
                                    )
                                "
                                target="_blank"
                                class="btn btn--outline btn--block"
                                style="margin-top: 12px;"
                            >
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    style="margin: 0;"
                                >
                                    <path
                                        d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                                    ></path>
                                    <polyline
                                        points="14 2 14 8 20 8"
                                    ></polyline>
                                    <line
                                        x1="12"
                                        y1="18"
                                        x2="12"
                                        y2="12"
                                    ></line>
                                    <line x1="9" y1="15" x2="15" y2="15"></line>
                                </svg>
                                {{
                                    $t('profile.downloadCertificate') ||
                                        'Download Certificate'
                                }}
                            </nuxt-link>
                            <button
                                @click="handleLogout"
                                class="btn btn--danger btn--block"
                                style="margin-top: 12px;"
                            >
                                {{ $t('menu.logout') || 'Logout' }}
                            </button>
                        </div>
                    </div>

                    <!-- Account Status Card -->
                    <div class="card card__pad">
                        <div class="account-status-section">
                            <h3 class="section-title">
                                {{
                                    $t('profile.accountStatus') ||
                                        'Account Status'
                                }}
                            </h3>
                            <p class="status-description">
                                {{
                                    isAccountActive
                                        ? $t('profile.accountActiveDesc') ||
                                          'Your account is currently active'
                                        : $t('profile.accountInactiveDesc') ||
                                          'Your account is currently inactive'
                                }}
                            </p>
                            <button
                                @click="toggleAccountStatus"
                                :disabled="status_loading"
                                class="btn btn--block"
                                :class="
                                    isAccountActive
                                        ? 'btn--danger'
                                        : 'btn--success'
                                "
                                style="margin-top: 16px;"
                            >
                                <span
                                    v-if="status_loading"
                                    class="loading-spinner"
                                ></span>
                                {{
                                    status_loading
                                        ? '...'
                                        : isAccountActive
                                        ? $t('profile.deactivate') ||
                                          'Deactivate Account'
                                        : $t('profile.activate') ||
                                          'Activate Account'
                                }}
                            </button>
                        </div>
                    </div>
                </aside>

                <!-- Form Section -->
                <div class="col">
                    <form @submit.prevent="updateProfileInfo" class="form">
                        <!-- Basic Info -->
                        <div class="card card__pad">
                            <h3 class="section-title">
                                {{
                                    $t('profile.personalInfo') ||
                                        'Personal Information'
                                }}
                            </h3>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="name">{{ $t('name') }}</label>
                                    <input
                                        type="text"
                                        id="name"
                                        v-model="formData.name"
                                        class="form-input"
                                        :placeholder="
                                            $t('profile.namePlaceholder') ||
                                                'Enter your full name'
                                        "
                                    />
                                </div>

                                <div class="form-group">
                                    <label for="email">{{ $t('email') }}</label>
                                    <input
                                        type="email"
                                        id="email"
                                        v-model="formData.email"
                                        class="form-input"
                                        :placeholder="
                                            $t('profile.emailPlaceholder') ||
                                                'Enter your email'
                                        "
                                    />
                                </div>

                                <div class="form-group">
                                    <label for="phone">{{ $t('phone') }}</label>
                                    <input
                                        type="tel"
                                        id="phone"
                                        v-model="formData.phone"
                                        class="form-input"
                                        :placeholder="
                                            $t('profile.phonePlaceholder') ||
                                                'Enter your phone number'
                                        "
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Profile Picture -->
                        <div class="card card__pad">
                            <h3 class="section-title">
                                {{
                                    $t('profile.profilePicture') ||
                                        'Profile Picture'
                                }}
                            </h3>

                            <div class="picture-upload">
                                <div class="image-preview-wrapper">
                                    <img
                                        v-if="imagePreview"
                                        :src="imagePreview"
                                        alt="Preview"
                                        class="image-preview"
                                    />
                                    <div v-else class="image-placeholder">
                                        <svg
                                            width="48"
                                            height="48"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                        >
                                            <rect
                                                x="3"
                                                y="3"
                                                width="18"
                                                height="18"
                                                rx="2"
                                            ></rect>
                                            <circle
                                                cx="8.5"
                                                cy="8.5"
                                                r="1.5"
                                            ></circle>
                                            <path d="m21 15-5-5L5 21"></path>
                                        </svg>
                                        <p>
                                            {{
                                                $t('profile.selectImage') ||
                                                    'Select image'
                                            }}
                                        </p>
                                    </div>
                                </div>

                                <div class="file-input-wrapper">
                                    <input
                                        type="file"
                                        id="file-input"
                                        accept="image/*"
                                        @change="handleFileChange"
                                        class="file-input"
                                    />
                                    <label for="file-input" class="file-label">
                                        {{
                                            Image
                                                ? $t('profile.changeImage') ||
                                                  'Change Image'
                                                : $t('profile.chooseImage') ||
                                                  'Choose Image'
                                        }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Password Section -->
                        <div class="card card__pad">
                            <h3 class="section-title">
                                {{ $t('profile.security') || 'Security' }}
                            </h3>

                            <div class="checkbox-group">
                                <input
                                    type="checkbox"
                                    id="change_password"
                                    v-model="change_password"
                                    class="checkbox-input"
                                />
                                <label
                                    for="change_password"
                                    class="checkbox-label"
                                >
                                    {{
                                        $t('profile.changePassword') ||
                                            'Change Password'
                                    }}
                                </label>
                            </div>

                            <div
                                v-if="change_password"
                                class="form-grid password-fields"
                            >
                                <div class="form-group">
                                    <label for="current_password">{{
                                        $t('login.password') ||
                                            'Current Password'
                                    }}</label>
                                    <input
                                        type="password"
                                        id="current_password"
                                        v-model="current_password"
                                        class="form-input"
                                        :placeholder="
                                            $t(
                                                'profile.currentPasswordPlaceholder'
                                            ) || 'Enter your current password'
                                        "
                                    />
                                </div>

                                <div class="form-group">
                                    <label for="password">{{
                                        $t('login.newPassword') ||
                                            'New Password'
                                    }}</label>
                                    <input
                                        type="password"
                                        id="password"
                                        v-model="password"
                                        class="form-input"
                                        :placeholder="
                                            $t(
                                                'profile.newPasswordPlaceholder'
                                            ) || 'Enter your new password'
                                        "
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="form-actions">
                            <button
                                type="submit"
                                :disabled="btn_loading"
                                class="btn btn--primary btn--block"
                            >
                                <span
                                    v-if="btn_loading"
                                    class="loading-spinner"
                                ></span>
                                {{
                                    btn_loading
                                        ? '...'
                                        : $t('profile.updateProfileInfo') ||
                                          'Update Profile'
                                }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
import { mapGetters, mapActions } from 'vuex';
import Repository, { baseUrl } from '~/repositories/repository';

export default {
    name: 'MarketplaceFrontEndProfile',
    data() {
        return {
            baseUrl: baseUrl,
            isLoading: true,
            dataLoaded: false,
            btn_loading: false,
            status_loading: false,
            isAccountActive: true,
            Image: null,
            imagePreview: null,
            formData: {
                name: '',
                email: '',
                phone: '',
                id: null,
                image_url: null,
                company: null
            },
            change_password: false,
            current_password: '',
            password: '',
            hasCertificate: false
        };
    },
    created() {
        // Clear old profile data from store first
        this.$store.commit('home/clearProfile');

        // Ensure loader shows by setting loading state before fetch
        this.isLoading = true;
        this.dataLoaded = false;

        const userId = localStorage.getItem('userID');

        this.fetchProfile(userId)
            .then(() => {
                // Populate formData with fresh profile data
                this.formData = {
                    ...this.getProfile,
                    id: this.getProfile.id,
                    image_url: this.getProfile.image_url,
                    company: this.getProfile.company
                };
                this.imagePreview = this.getProfile.image_url || null;
                // Set account status from company.enabled field
                this.isAccountActive = this.getProfile.company?.enabled ?? true;
                // Check if CR number is valid in Wathq
                this.checkCertificateValidity();

                // Mark data as loaded
                this.dataLoaded = true;
                this.isLoading = false;
            })
            .catch(error => {
                console.error('Error fetching profile:', error);
                this.$vToastify?.error('Error loading profile');
                this.isLoading = false;
                this.dataLoaded = false;
            });
    },
    computed: {
        ...mapGetters('home', ['getProfile']),
        isLoggedInVendor() {
            // Check if user is logged in (has token) AND is a vendor (companyType === 'Vendor')
            return (
                this.$store.state.login.token &&
                localStorage.getItem('companyType') === 'vendor'
            );
        },
        hasProfileData() {
            return this.dataLoaded && this.formData.id;
        }
    },
    methods: {
        ...mapActions('home', ['fetchProfile', 'UpdateProfile']),
        ...mapActions('login', ['logout']),
        handleFileChange(event) {
            this.Image = event.target.files[0];
            this.previewImage();
        },
        previewImage() {
            if (this.Image) {
                const reader = new FileReader();
                reader.onload = e => {
                    this.imagePreview = e.target.result;
                };
                reader.readAsDataURL(this.Image);
            }
        },
        updateProfileInfo() {
            if (
                !this.formData.name ||
                !this.formData.email ||
                !this.formData.phone
            ) {
                this.$vToastify?.error('Please fill in all fields');
                return;
            }

            this.btn_loading = true;
            let payload = {
                id: this.formData.id,
                name: this.formData.name,
                email: this.formData.email,
                phone: this.formData.phone,
                picture: this.Image,
                change_password: this.change_password,
                current_password: this.current_password,
                password: this.password
            };

            this.UpdateProfile(payload)
                .then(() => {
                    this.$vToastify?.success('Profile updated successfully');
                    setTimeout(() => {
                        this.btn_loading = false;
                    }, 500);
                })
                .catch(error => {
                    this.$vToastify?.error(
                        error?.message || 'Error updating profile'
                    );
                    this.btn_loading = false;
                });
        },
        handleLogout() {
            this.logout()
                .then(() => {
                    this.$vToastify?.success('Logged out successfully');
                    this.$router.push('/pages/login');
                })
                .catch(error => {
                    this.$vToastify?.error('Error logging out');
                });
        },
        async toggleAccountStatus() {
            const companyID = this.formData.company?.id;
            const userID = localStorage.getItem('userID');

            if (!companyID) {
                this.$vToastify?.error('Unable to identify company account');
                return;
            }

            const action = this.isAccountActive ? 'deactivate' : 'activate';
            const confirmMessage = this.isAccountActive
                ? 'Are you sure you want to deactivate your account?'
                : 'Are you sure you want to activate your account?';

            if (!confirm(confirmMessage)) {
                return;
            }

            this.status_loading = true;

            try {
                const response = await Repository.patch(
                    `${baseUrl}/api/marketplace/company/toggle-status`
                );

                if (response.data) {
                    this.$vToastify?.success(`Account ${action}d successfully`);

                    // Refresh profile data to get updated company.enabled status
                    await this.fetchProfile(userID);
                    this.formData.company = this.getProfile.company;
                    this.isAccountActive =
                        this.getProfile.company?.enabled ?? true;
                }
            } catch (error) {
                console.error('Error toggling account status:', error);
                this.$vToastify?.error(
                    error?.response?.data?.message ||
                        `Failed to ${action} account`
                );
            } finally {
                this.status_loading = false;
            }
        },
        async checkCertificateValidity() {
            const crNumber = this.formData.company?.cr_number;

            if (!crNumber) {
                this.hasCertificate = false;
                return;
            }

            try {
                const wathqUrl = `https://api.wathq.sa/commercial-registration/fullinfo/${crNumber}`;

                const apiKey = process.env.WATHQ_KEY || '';

                if (!apiKey) {
                    throw new Error('Wathq API key is not configured');
                }

                const wathqResponse = await fetch(wathqUrl, {
                    method: 'GET',
                    headers: {
                        apiKey: apiKey
                    }
                });

                if (wathqResponse.ok) {
                    const wathqData = await wathqResponse.json();
                    // Check if Wathq returned valid company data
                    this.hasCertificate = !!(wathqData && wathqData.name);
                } else {
                    this.hasCertificate = false;
                }
            } catch (error) {
                console.error('Error checking certificate validity:', error);
                this.hasCertificate = false;
            }
        }
    }
};
</script>

<style lang="scss" scoped>
.page {
    padding: 24px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

.page__header {
    margin-bottom: 24px;
}

.page__title {
    font-size: 28px;
    font-weight: 900;
    color: var(--text);
    margin: 0 0 8px 0;
}

.page__sub {
    /* Account Status Section */
    .account-status-section {
        text-align: center;
    }

    .status-description {
        font-size: 13px;
        color: var(--sub);
        margin: 8px 0 0 0;
        line-height: 1.5;
    }
    font-size: 14px;
    color: var(--sub);
    margin: 0;
}

.row {
    display: flex;
    gap: 24px;
    align-items: flex-start;
}

.col {
    flex: 1;
    min-width: 0;
}

.sidebar {
    flex: 0 0 320px;
    position: sticky;
    top: 20px;
}

.card {
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--white);
    transition: all 0.2s;

    &:not(:last-child) {
        margin-bottom: 24px;
    }
}

.card__pad {
    padding: 24px;
}

/* Profile Section */
.profile-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.avatar-wrapper {
    margin-bottom: 16px;
}

.avatar {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--border);
}

.avatar--placeholder {
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--muted);
    color: var(--sub);
}

.profile-name {
    font-size: 18px;
    font-weight: 700;
    color: var(--text);
    margin: 12px 0 8px 0;
}

.profile-email {
    font-size: 13px;
    color: var(--sub);
    margin: 4px 0;
    word-break: break-all;
}

.profile-phone {
    font-size: 13px;
    color: var(--sub);
    margin: 4px 0;
}

/* Form Styles */
.form {
    width: 100%;
}

.section-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--text);
    margin: 0 0 16px 0;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 16px;

    &.password-fields {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
}

.form-group {
    display: flex;
    flex-direction: column;

    label {
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
        margin-bottom: 6px;
    }
}

.form-input {
    padding: 10px 12px;
    border: 1px solid var(--border);
    border-radius: 6px;
    font-size: 14px;
    color: var(--text);
    background: var(--white);
    transition: all 0.2s;
    font-family: inherit;

    &::placeholder {
        color: var(--muted);
    }

    &:focus {
        outline: none;
        border-color: #29265f;
        box-shadow: 0 0 0 3px rgba(62, 60, 111, 0.35);
    }

    &:disabled {
        background: var(--muted);
        cursor: not-allowed;
        opacity: 0.6;
    }
}

/* Picture Upload */
.picture-upload {
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.image-preview-wrapper {
    flex: 0 0 120px;
    height: 120px;
    border: 2px dashed var(--border);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--muted);
}

.image-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 6px;
}

.image-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    color: var(--sub);
    text-align: center;

    svg {
        margin-bottom: 8px;
        opacity: 0.5;
    }

    p {
        font-size: 12px;
        margin: 0;
    }
}

.file-input-wrapper {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.file-input {
    display: none;
}

.file-label {
    display: inline-block;
    padding: 10px 16px;
    background: #29265f;
    color: var(--white);
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    transition: all 0.2s;
    user-select: none;

    &:hover {
        background: #3e3c6f;
        transform: translateY(-2px);
    }

    &:active {
        transform: translateY(0);
    }
}

/* Checkbox */
.checkbox-group {
    display: flex;
    align-items: center;
    gap: 8px;
}

.checkbox-input {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #29265f;
}

.checkbox-label {
    font-size: 14px;
    color: var(--text);
    cursor: pointer;
    user-select: none;
}

/* Form Actions */
.form-actions {
    margin-top: 24px;
}

.btn {
    padding: 12px 16px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: inherit;

    &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    &--primary {
        background: #29265f;
        color: var(--white);

        &:hover:not(:disabled) {
            background: #3e3c6f;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(62, 60, 111, 0.35);
        }

        &:active:not(:disabled) {
            transform: translateY(0);
        }
    }

    &--danger {
        background: #dc2626;
        color: var(--white);

        &:hover:not(:disabled) {
            background: #b91c1c;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(220, 38, 38, 0.3);
        }

        &:active:not(:disabled) {
            transform: translateY(0);
        }
    }

    &--success {
        background: #16a34a;
        color: var(--white);

        &:hover:not(:disabled) {
            background: #15803d;
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(22, 163, 74, 0.3);
        }

        &:active:not(:disabled) {
            transform: translateY(0);
        }
    }

    &--outline {
        background: transparent;
        color: #29265f;
        border: 1px solid #29265f;
        text-decoration: none;

        &:hover:not(:disabled) {
            background: rgba(62, 60, 111, 0.1);
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(62, 60, 111, 0.2);
        }

        &:active:not(:disabled) {
            transform: translateY(0);
        }

        svg {
            width: 16px;
            height: 16px;
        }
    }

    &--block {
        width: 100%;
    }
}

/* Loading Spinner */
.loading-spinner {
    display: inline-block;
    width: 14px;
    height: 14px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: var(--white);
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Loader Styles */
.loader-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 400px;
    padding: 48px 16px;
}

.loader-spinner {
    width: 48px;
    height: 48px;
    border: 4px solid var(--border);
    border-top-color: #29265f;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

.loader-text {
    margin-top: 16px;
    font-size: 14px;
    color: var(--sub);
}

/* Responsive */
@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }

    .sidebar {
        flex: 0 0 auto;
        position: static;
    }

    .page__title {
        font-size: 24px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .picture-upload {
        flex-direction: column;
    }

    .image-preview-wrapper {
        width: 100%;
    }
}
</style>
