<template>
    <main class="page">
        <!-- Page Header -->
        <div class="page__header">
            <h1 class="page__title">{{ $t('Contact') || 'Contact Us' }}</h1>
            <p class="page__sub">
                {{ $t('contact_subtitle') || 'Keep in touch with us' }}
            </p>
        </div>

        <div class="container-index">
            <!-- Contact Section -->
            <div class="contact-grid">
                <!-- Left: Contact Information -->
                <div class="contact-section">
                    <h2 class="section-title">
                        {{ $t('contact.information') || 'Contact Information' }}
                    </h2>
                    <p class="section-desc">
                        {{
                            $t('contact.informationDesc') ||
                                "Get in touch with our team. We're here to help and answer any question you might have."
                        }}
                    </p>

                    <!-- Contact Info Cards -->
                    <div class="info-cards">
                        <!-- Main Office -->
                        <div class="info-card">
                            <div class="info-card__icon">
                                <svg
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"
                                    ></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div class="info-card__content">
                                <h3 class="info-card__title">
                                    {{ $t('contact.office') || 'Main Office' }}
                                </h3>
                                <p class="info-card__text">
                                    {{
                                        $t('contact.officeAddress1') ||
                                            '66431 King Abdulaziz Rd'
                                    }}<br />
                                    {{
                                        $t('contact.officeAddress2') ||
                                            'Ar Rabi, Riyadh 13322'
                                    }}<br />
                                    {{
                                        $t('contact.officeAddress3') ||
                                            'Saudi Arabia'
                                    }}
                                </p>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="info-card">
                            <div class="info-card__icon">
                                <svg
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"
                                    ></path>
                                </svg>
                            </div>
                            <div class="info-card__content">
                                <h3 class="info-card__title">
                                    {{ $t('contact.phone') || 'Phone' }}
                                </h3>
                                <p class="info-card__text">
                                    <a href="tel:+966920022682"
                                        >+966 9200 22682</a
                                    >
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="info-card">
                            <div class="info-card__icon">
                                <svg
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <rect
                                        x="2"
                                        y="4"
                                        width="20"
                                        height="16"
                                        rx="2"
                                    ></rect>
                                    <path
                                        d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"
                                    ></path>
                                </svg>
                            </div>
                            <div class="info-card__content">
                                <h3 class="info-card__title">
                                    {{ $t('contact.email') || 'Email' }}
                                </h3>
                                <p class="info-card__text">
                                    <a href="mailto:info@indeal.sa"
                                        >info@indeal.sa</a
                                    >
                                </p>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="info-card">
                            <div class="info-card__icon">
                                <svg
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline
                                        points="12 6 12 12 16 14"
                                    ></polyline>
                                </svg>
                            </div>
                            <div class="info-card__content">
                                <h3 class="info-card__title">
                                    {{
                                        $t('contact.hours') || 'Business Hours'
                                    }}
                                </h3>
                                <p class="info-card__text">
                                    {{
                                        $t('contact.hoursText') ||
                                            'Sunday - Thursday 9:00AM - 5:00PM'
                                    }}<br />
                                    {{
                                        $t('contact.hoursTextWeekend') ||
                                            'Friday & Saturday: Closed'
                                    }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Contact Form -->
                <div class="form-section">
                    <div class="form-card">
                        <h2 class="section-title">
                            {{
                                $t('contact.questions') || 'Got Any Questions?'
                            }}
                        </h2>
                        <p class="section-desc">
                            {{
                                $t('contact.questionsDesc') ||
                                    'Use the form below to get in touch with our team'
                            }}
                        </p>

                        <form @submit.prevent="submitForm" class="contact-form">
                            <div class="form-group">
                                <label for="name" class="form-label"
                                    >{{ $t('contact.name') || 'Name' }} *</label
                                >
                                <input
                                    v-model="form.name"
                                    type="text"
                                    id="name"
                                    class="form-input"
                                    :placeholder="
                                        $t('contact.namePlaceholder') ||
                                            'Your name'
                                    "
                                    required
                                />
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label"
                                    >{{
                                        $t('contact.email') || 'Email'
                                    }}
                                    *</label
                                >
                                <input
                                    v-model="form.email"
                                    type="email"
                                    id="email"
                                    class="form-input"
                                    :placeholder="
                                        $t('contact.emailPlaceholder') ||
                                            'your@email.com'
                                    "
                                    required
                                />
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">{{
                                    $t('contact.phone') || 'Phone'
                                }}</label>
                                <input
                                    v-model="form.phone"
                                    type="tel"
                                    id="phone"
                                    class="form-input"
                                    :placeholder="
                                        $t('contact.phonePlaceholder') ||
                                            '+1 (555) 000-0000'
                                    "
                                />
                            </div>

                            <div class="form-group">
                                <label for="subject" class="form-label"
                                    >{{
                                        $t('contact.subject') || 'Subject'
                                    }}
                                    *</label
                                >
                                <input
                                    v-model="form.subject"
                                    type="text"
                                    id="subject"
                                    class="form-input"
                                    :placeholder="
                                        $t('contact.subjectPlaceholder') ||
                                            'How can we help?'
                                    "
                                    required
                                />
                            </div>

                            <div class="form-group">
                                <label for="message" class="form-label"
                                    >{{
                                        $t('contact.message') || 'Message'
                                    }}
                                    *</label
                                >
                                <textarea
                                    v-model="form.message"
                                    id="message"
                                    class="form-input form-textarea"
                                    :placeholder="
                                        $t('contact.messagePlaceholder') ||
                                            'Tell us more about your inquiry...'
                                    "
                                    rows="5"
                                    required
                                ></textarea>
                            </div>

                            <button
                                type="submit"
                                class="btn btn--primary btn--block"
                            >
                                {{ $t('contact.submit') || 'Send Message' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Stores Section -->
            <!-- <div class="stores-section">
                <h2 class="section-title section-title--center">
                    {{ $t('contact.stores') || 'Our Locations' }}
                </h2>
                <p class="section-desc section-desc--center">
                    Visit us at any of our offices
                </p>

                <div class="stores-grid">
                    Store 1 
                    <div class="store-card">
                        <div class="store-card__image">
                            <img
                                v-lazy="'./images/stores/img-1.jpg'"
                                alt="Wall Street Plaza"
                            />
                        </div>
                        <div class="store-card__content">
                            <h3 class="store-card__title">Wall Street Plaza</h3>
                            <div class="store-card__info">
                                <p class="store-card__address">
                                    88 Pine St, New York, NY 10005, USA
                                </p>
                                <p class="store-card__contact">
                                    <a href="tel:+19878766543"
                                        >+1 987-876-6543</a
                                    >
                                </p>
                            </div>
                            <div class="store-card__hours">
                                <h4 class="store-card__subtitle">
                                    {{
                                        $t('contact.storeHours') ||
                                            'Store Hours:'
                                    }}
                                </h4>
                                <p class="store-card__text">
                                    Monday - Saturday: 11am - 7pm
                                </p>
                                <p class="store-card__text">
                                    Sunday: 11am - 6pm
                                </p>
                            </div>
                            <a href="javascript:;" class="btn btn--link">
                                {{ $t('contact.viewMap') || 'View on Map' }}
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline
                                        points="12 5 19 12 12 19"
                                    ></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>

                     Store 2 
                    <div class="store-card">
                        <div class="store-card__image">
                            <img
                                v-lazy="'./images/stores/img-2.jpg'"
                                alt="One New York Plaza"
                            />
                        </div>
                        <div class="store-card__content">
                            <h3 class="store-card__title">
                                One New York Plaza
                            </h3>
                            <div class="store-card__info">
                                <p class="store-card__address">
                                    88 Pine St, New York, NY 10005, USA
                                </p>
                                <p class="store-card__contact">
                                    <a href="tel:+19878766543"
                                        >+1 987-876-6543</a
                                    >
                                </p>
                            </div>
                            <div class="store-card__hours">
                                <h4 class="store-card__subtitle">
                                    {{
                                        $t('contact.storeHours') ||
                                            'Store Hours:'
                                    }}
                                </h4>
                                <p class="store-card__text">
                                    Monday - Friday: 9am - 8pm
                                </p>
                                <p class="store-card__text">
                                    Saturday: 9am - 2pm
                                </p>
                                <p class="store-card__text">Sunday: Closed</p>
                            </div>
                            <a href="javascript:;" class="btn btn--link">
                                {{ $t('contact.viewMap') || 'View on Map' }}
                                <svg
                                    width="16"
                                    height="16"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                >
                                    <line x1="5" y1="12" x2="19" y2="12"></line>
                                    <polyline
                                        points="12 5 19 12 12 19"
                                    ></polyline>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div> -->

            <!-- Map Section -->
            <div class="map-section">
                <h2 class="section-title section-title--center">
                    {{ $t('contact.map') || 'Find Us on Map' }}
                </h2>
                <div id="map" class="map-container">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2665.54764441818!2d46.65408311786872!3d24.795283340780237!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e2ee5f722c00de3%3A0x936978a8a8be491e!2zSW5kZWFsIHwg2KfZhtiv2YrZhA!5e0!3m2!1sen!2ssa!4v1768824559455!5m2!1sen!2ssa"
                        width="100%"
                        height="100%"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>
        </div>
    </main>
</template>

<script>
export default {
    name: 'ContactPage',
    data() {
        return {
            form: {
                name: '',
                email: '',
                phone: '',
                subject: '',
                message: ''
            }
        };
    },
    methods: {
        submitForm() {
            // Handle form submission
            console.log('Form submitted:', this.form);
            this.$toast.success(
                this.$t('contact.successMessage') ||
                    'Thank you! We will get back to you soon.'
            );
            this.resetForm();
        },
        resetForm() {
            this.form = {
                name: '',
                email: '',
                phone: '',
                subject: '',
                message: ''
            };
        }
    }
};
</script>

<style scoped>
.page {
    padding: 60px 0;
    background: var(--white, #fff);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 16px;
}

/* Page Header */
.page__header {
    text-align: center;
    margin-bottom: 60px;
    padding: 40px 0;
}

.page__title {
    font-size: 40px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.page__sub {
    font-size: 16px;
    color: var(--sub, #666);
    margin: 0;
    line-height: 1.6;
}

/* Section Titles */
.section-title {
    font-size: 24px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.section-title--center {
    text-align: center;
}

.section-desc {
    font-size: 14px;
    color: var(--sub, #666);
    margin: 0 0 32px 0;
    line-height: 1.6;
}

.section-desc--center {
    text-align: center;
}

/* Contact Grid */
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    margin-bottom: 80px;
}

/* Contact Section */
.contact-section {
    display: flex;
    flex-direction: column;
}

/* Info Cards */
.info-cards {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.info-card {
    display: flex;
    gap: 16px;
    padding: 20px;
    border: 1px solid var(--border, #eee);
    border-radius: 8px;
    background: var(--white, #fff);
    transition: all 0.3s ease;
}

.info-card:hover {
    border-color: var(--primary, #245bff);
    box-shadow: 0 4px 12px rgba(36, 91, 255, 0.1);
}

.info-card__icon {
    flex-shrink: 0;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(36, 91, 255, 0.1);
    border-radius: 8px;
    color: var(--primary, #245bff);
}

.info-card__content {
    flex: 1;
}

.info-card__title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 6px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-card__text {
    font-size: 13px;
    color: var(--sub, #666);
    margin: 0;
    line-height: 1.6;
}

.info-card__text a {
    color: var(--primary, #245bff);
    text-decoration: none;
    transition: color 0.3s ease;
}

.info-card__text a:hover {
    color: var(--primary-dark, #0324a5);
    text-decoration: underline;
}

/* Form Section */
.form-section {
    display: flex;
    align-items: flex-start;
}

.form-card {
    width: 100%;
    background: var(--white, #fff);
    border: 1px solid var(--border, #eee);
    border-radius: 8px;
    padding: 32px;
}

/* Form */
.contact-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-input {
    padding: 12px 16px;
    border: 1px solid var(--border, #eee);
    border-radius: 6px;
    font-size: 14px;
    color: var(--text, #1a1a1a);
    background: var(--white, #fff);
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-input::placeholder {
    color: var(--muted, #999);
}

.form-input:focus {
    outline: none;
    border-color: var(--primary, #245bff);
    box-shadow: 0 0 0 3px rgba(36, 91, 255, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 120px;
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 12px 24px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    transition: all 0.3s ease;
    cursor: pointer;
    white-space: nowrap;
}

.btn--primary {
    background: var(--primary, #245bff);
    color: var(--white, #fff);
}

.btn--primary:hover {
    background: var(--primary-dark, #0324a5);
    box-shadow: 0 4px 12px rgba(36, 91, 255, 0.2);
}

.btn--block {
    width: 100%;
}

.btn--link {
    background: transparent;
    color: var(--primary, #245bff);
    padding: 0;
    margin-top: 12px;
    font-size: 13px;
    font-weight: 600;
}

.btn--link:hover {
    color: var(--primary-dark, #0324a5);
}

.btn--link svg {
    width: 16px;
    height: 16px;
    stroke-width: 2;
    transition: transform 0.3s ease;
}

.btn--link:hover svg {
    transform: translateX(4px);
}

/* Stores Section */
.stores-section {
    margin-bottom: 80px;
    padding: 60px 0;
    border-top: 1px solid var(--border, #eee);
}

.stores-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
}

.store-card {
    border: 1px solid var(--border, #eee);
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.store-card:hover {
    border-color: var(--primary, #245bff);
    box-shadow: 0 8px 24px rgba(36, 91, 255, 0.1);
}

.store-card__image {
    width: 100%;
    height: 240px;
    overflow: hidden;
    background: var(--muted, #f5f5f5);
}

.store-card__image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.store-card:hover .store-card__image img {
    transform: scale(1.05);
}

.store-card__content {
    padding: 24px;
}

.store-card__title {
    font-size: 18px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 12px 0;
}

.store-card__info {
    margin-bottom: 16px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border, #eee);
}

.store-card__address {
    font-size: 13px;
    color: var(--sub, #666);
    margin: 0 0 8px 0;
    line-height: 1.6;
}

.store-card__contact {
    font-size: 13px;
    margin: 0;
}

.store-card__contact a {
    color: var(--primary, #245bff);
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.store-card__contact a:hover {
    color: var(--primary-dark, #0324a5);
}

.store-card__hours {
    margin-bottom: 16px;
}

.store-card__subtitle {
    font-size: 12px;
    font-weight: 700;
    color: var(--text, #1a1a1a);
    margin: 0 0 8px 0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.store-card__text {
    font-size: 13px;
    color: var(--sub, #666);
    margin: 0 0 4px 0;
    line-height: 1.5;
}

/* Map Section */
.map-section {
    padding: 60px 0;
    border-top: 1px solid var(--border, #eee);
}

.map-container {
    width: 100%;
    height: 400px;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid var(--border, #eee);
}

/* Responsive Design */
@media (max-width: 768px) {
    .page {
        padding: 40px 0;
    }

    .page__header {
        margin-bottom: 40px;
        padding: 24px 0;
    }

    .page__title {
        font-size: 28px;
    }

    .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
        margin-bottom: 60px;
    }

    .form-card {
        padding: 24px;
    }

    .stores-grid {
        grid-template-columns: 1fr;
        gap: 24px;
    }

    .store-card__image {
        height: 200px;
    }

    .map-container {
        height: 300px;
    }

    .section-title {
        font-size: 20px;
    }

    .section-desc {
        font-size: 13px;
        margin-bottom: 24px;
    }
}

@media (max-width: 640px) {
    .page {
        padding: 24px 0;
    }

    .page__header {
        margin-bottom: 32px;
        padding: 16px 0;
    }

    .page__title {
        font-size: 24px;
    }

    .page__sub {
        font-size: 14px;
    }

    .contact-grid {
        gap: 32px;
    }

    .info-card {
        padding: 16px;
    }

    .form-card {
        padding: 20px;
    }

    .btn {
        padding: 10px 16px;
        font-size: 13px;
    }

    .stores-section {
        margin-bottom: 60px;
        padding: 40px 0;
    }

    .map-container {
        height: 250px;
    }

    .section-title {
        font-size: 18px;
    }
}

/* RTL Support */
[dir='rtl'] .info-card {
    direction: rtl;
}

[dir='rtl'] .info-card__icon {
    margin-left: 16px;
    margin-right: 0;
}

[dir='rtl'] .form-label {
    text-align: right;
}

[dir='rtl'] .form-input {
    text-align: right;
    direction: rtl;
}

[dir='rtl'] .btn--link:hover svg {
    transform: translateX(-4px);
}

[dir='rtl'] .info-card__title {
    text-align: right;
}

[dir='rtl'] .info-card__text {
    text-align: right;
}

[dir='rtl'] .section-title {
    text-align: right;
}

[dir='rtl'] .section-title--center {
    text-align: center;
}

[dir='rtl'] .section-desc {
    text-align: right;
}

[dir='rtl'] .section-desc--center {
    text-align: center;
}

[dir='rtl'] .page__header {
    text-align: center;
}

[dir='rtl'] .page__title {
    text-align: center;
}

[dir='rtl'] .page__sub {
    text-align: center;
}
</style>
