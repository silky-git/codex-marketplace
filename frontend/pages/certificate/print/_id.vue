<template>
    <div class="certificate-container" :dir="isRTL ? 'rtl' : 'ltr'">
        <!-- Error Message -->
        <div v-if="hasError" class="error-container">
            <div class="error-card">
                <svg
                    width="64"
                    height="64"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="error-icon"
                >
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <h2 class="error-title">
                    {{
                        $t('certificate.cannotGenerate') ||
                            'Cannot Generate Certificate'
                    }}
                </h2>
                <p class="error-message">{{ errorMessage }}</p>
                <button
                    @click="$router.push('/pages/profile')"
                    class="btn-back"
                >
                    {{ $t('common.backToProfile') || 'Back to Profile' }}
                </button>
            </div>
        </div>

        <!-- Certificate Content (only show if no error) -->
        <template v-else>
            <!-- A4 Landscape Sheet (297mm × 210mm) -->
            <div class="sheet">
                <!-- Certificate container matching SVG dimensions (842px × 595px) -->
                <div
                    class="cert"
                    :class="{
                        'assets-loaded': assetsLoaded,
                        'cert--rtl': isRTL
                    }"
                >
                    <!-- Background SVG -->
                    <img
                        ref="bgSvg"
                        :src="certificateSVG"
                        alt="Certificate Background"
                        class="cert__bg"
                        @load="onBgLoad"
                    />

                    <!-- Overlay: Company Name (value only) -->
                    <div class="overlay overlay--company-name">
                        {{ certificateData.companyName }}
                    </div>

                    <!-- Overlay: Commercial Registration (value only) -->
                    <div class="overlay overlay--cr-value">
                        {{ certificateData.commercialRegistration }}
                    </div>

                    <!-- Overlay: Status (value only) -->
                    <div class="overlay overlay--status-value">
                        {{ certificateData.status }}
                    </div>

                    <!-- Overlay: Issue Date (value only) -->
                    <div class="overlay overlay--date-value">
                        {{ certificateData.issueDate }}
                    </div>

                    <!-- Overlay: QR Code -->
                    <div class="overlay overlay--qr">
                        <img
                            v-if="qrCodeDataUrl"
                            ref="qrImg"
                            :src="qrCodeDataUrl"
                            alt="QR Code"
                            class="qr-image"
                            @load="onQrLoad"
                        />
                        <div v-else class="qr-loading">...</div>
                    </div>
                </div>
            </div>

            <!-- Print Button (top right, visible only on screen) -->
            <button
                @click="downloadPDF"
                :disabled="!assetsLoaded"
                class="btn-download no-print"
            >
                <svg
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                {{
                    assetsLoaded
                        ? $t('profile.downloadCertificate')
                        : $t('common.loading')
                }}
            </button>
        </template>
    </div>
</template>

<script>
import QRCode from 'qrcode';
import { publicApiUrl } from '~/repositories/repository.js';

export default {
    name: 'CertificatePrint',
    layout: 'empty',
    data() {
        return {
            certificateData: {
                companyName: '',
                commercialRegistration: '',
                status: '',
                issueDate: ''
            },
            qrCodeDataUrl: null,
            bgLoaded: false,
            qrLoaded: false,
            hasError: false,
            errorMessage: ''
        };
    },
    computed: {
        assetsLoaded() {
            return this.bgLoaded && this.qrLoaded;
        },
        isRTL() {
            return this.$i18n.locale === 'ar' || this.$i18n.locale === 'ar-SA';
        },
        certificateSVG() {
            // Load appropriate SVG based on locale
            const locale =
                this.$i18n.locale === 'ar' || this.$i18n.locale === 'ar-SA'
                    ? 'ar'
                    : 'en';
            return `/images/certificate-${locale}.svg`;
        }
    },
    async mounted() {
        await this.loadCertificateData();
        await this.generateQRCode();
    },
    methods: {
        /**
         * Sanitize data by removing common label prefixes
         * E.g., "Commercial Registration: 12345" → "12345"
         * E.g., "Status: Active" → "Active"
         */
        sanitizeValue(value) {
            if (!value || typeof value !== 'string') return value;

            // Remove common label patterns (case-insensitive)
            const patterns = [
                /^Commercial Registration:\s*/i,
                /^CR:\s*/i,
                /^Status:\s*/i,
                /^Issue Date:\s*/i,
                /^Date:\s*/i,
                /^Company Name:\s*/i,
                /^Name:\s*/i
            ];

            let sanitized = value.trim();
            for (const pattern of patterns) {
                sanitized = sanitized.replace(pattern, '');
            }

            return sanitized.trim();
        },
        async loadCertificateData() {
            try {
                const userId = this.$route.params.id;
                let profile = null;

                // Try public certificate endpoint first (works for both logged-in and non-authenticated users)
                try {
                    const publicUrl = `${publicApiUrl}/api/public/certificate/${userId}`;

                    console.log('Fetching from public URL:', publicUrl);

                    const response = await fetch(publicUrl);

                    if (response.ok) {
                        const data = await response.json();
                        profile = data.data?.item;
                        console.log('Public certificate data:', profile);
                    } else {
                        console.error(
                            'Public endpoint response not ok:',
                            response.status
                        );
                        throw new Error(`HTTP ${response.status}`);
                    }
                } catch (publicError) {
                    console.log(
                        'Public certificate fetch failed, trying authenticated endpoint:',
                        publicError
                    );

                    // Fallback to authenticated fetch for logged-in users
                    try {
                        await this.$store.dispatch('home/fetchProfile', userId);
                        profile = this.$store.getters['home/getProfile'];
                        console.log('Authenticated profile data:', profile);
                    } catch (authError) {
                        console.error(
                            'Authenticated fetch also failed:',
                            authError
                        );
                    }
                }

                if (!profile) {
                    throw new Error(
                        'Could not fetch certificate data from either endpoint'
                    );
                }

                // Get CR number from profile
                const crNumber = profile.company?.cr_number;

                if (!crNumber) {
                    this.hasError = true;
                    this.errorMessage =
                        this.$t('certificate.noCrNumber') ||
                        'No CR number found for this company';
                    return;
                }

                let wathqData = null;

                // Fetch Wathq API data - REQUIRED for certificate generation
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
                        wathqData = await wathqResponse.json();
                        console.log('Wathq API Response:', wathqData);

                        // Validate that CR number is registered in Wathq
                        if (!wathqData || !wathqData.name) {
                            this.hasError = true;
                            this.errorMessage =
                                this.$t('certificate.crNotFoundInWathq') ||
                                'CR number not found in Wathq system. Cannot generate certificate.';
                            return;
                        }
                    } else {
                        this.hasError = true;
                        this.errorMessage =
                            this.$t('certificate.wathqValidationFailed') ||
                            'Failed to validate CR number with Wathq. Cannot generate certificate.';
                        return;
                    }
                } catch (wathqError) {
                    console.error('Error fetching Wathq data:', wathqError);
                    this.hasError = true;
                    this.errorMessage =
                        this.$t('certificate.wathqError') ||
                        'Error connecting to Wathq API. Cannot generate certificate.';
                    return;
                }

                // Populate certificate data with Wathq data
                const rawData = {
                    companyName: wathqData.name,
                    commercialRegistration: crNumber,
                    status: profile.company?.enabled
                        ? this.$t('profile.statusRegistered')
                        : this.$t('profile.statusInactive'),
                    issueDate: this.formatDate(new Date())
                };

                // Sanitize all fields to remove any label prefixes
                this.certificateData = {
                    companyName: this.sanitizeValue(rawData.companyName),
                    commercialRegistration: this.sanitizeValue(
                        rawData.commercialRegistration
                    ),
                    status: this.sanitizeValue(rawData.status),
                    issueDate: this.sanitizeValue(rawData.issueDate)
                };
            } catch (error) {
                console.error('Error loading certificate data:', error);
                this.hasError = true;
                this.errorMessage =
                    this.$t('certificate.loadError') ||
                    'Error loading certificate data';
            }
        },
        formatDate(date) {
            if (!date) return '';
            const d = new Date(date);
            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${year}/${month}/${day}`;
        },
        async generateQRCode() {
            try {
                // Generate QR code URL pointing to certificate verification
                const certificateUrl = `${window.location.origin}/certificate/print/${this.$route.params.id}`;

                // Generate QR code as data URL with high resolution
                this.qrCodeDataUrl = await QRCode.toDataURL(certificateUrl, {
                    width: 600,
                    margin: 1,
                    errorCorrectionLevel: 'H',
                    color: {
                        dark: '#000000',
                        light: '#FFFFFF'
                    }
                });
            } catch (error) {
                console.error('Error generating QR code:', error);
                this.qrLoaded = true; // Mark as loaded even on error
            }
        },
        onBgLoad() {
            this.bgLoaded = true;
        },
        onQrLoad() {
            this.qrLoaded = true;
        },
        async downloadPDF() {
            if (!this.assetsLoaded) {
                alert('Certificate is still loading. Please wait...');
                return;
            }

            // Wait a bit for fonts and rendering to complete
            await new Promise(resolve => setTimeout(resolve, 500));

            // Trigger browser print dialog
            window.print();
        }
    }
};
</script>

<style lang="scss" scoped>
/* ===== Constants ===== */
$svg-width: 842px;
$svg-height: 595px;
$a4-width-mm: 297mm;
$a4-height-mm: 210mm;

/* Calculate scale factor: A4 width (297mm) / SVG width (842px) */
/* At 96 DPI: 297mm ≈ 1122.52px */
/* Scale = 1122.52 / 842 ≈ 1.333 */
$scale-factor: 1.333;

/* ===== Base Styles ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* ===== Certificate Container ===== */
.certificate-container {
    width: 100vw;
    min-height: 100vh;
    background: #f0f0f0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

/* ===== A4 Sheet (297mm × 210mm) ===== */
.sheet {
    position: relative;
    width: $a4-width-mm;
    height: $a4-height-mm;
    background: #ffffff;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    overflow: hidden;
}

/* ===== Certificate Container (SVG coordinate system: 842px × 595px) ===== */
.cert {
    position: absolute;
    top: 0;
    left: 0;
    width: $svg-width;
    height: $svg-height;
    transform: scale($scale-factor);
    transform-origin: top left;
    opacity: 0;
    transition: opacity 0.3s ease-in;

    &.assets-loaded {
        opacity: 1;
    }
}

/* ===== Background SVG ===== */
.cert__bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: block;
    user-select: none;
    pointer-events: none;
}

/* ===== Overlay Base Styles ===== */
.overlay {
    position: absolute;
    color: #292664;
    font-family: Arial, sans-serif;
    user-select: text;
    white-space: nowrap;
}

/* ===== Company Name Overlay (value only, no label) ===== */
/* Position from Figma: X=92.9, Y=264 */
.overlay--company-name {
    left: 90px;
    top: 200px;
    max-width: 380px;
    font-size: 24px;
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.02em;
    overflow: hidden;
    text-overflow: ellipsis;
    direction: ltr;
    text-align: left;

    .cert--rtl & {
        left: auto;
        right: 70px;
        direction: rtl;
        text-align: right;
    }
}
/* ===== Commercial Registration Overlay (value only, label in SVG) ===== */
/* Value position from Figma: X=255, Y=347.5 */
.overlay--cr-value {
    left: 320px;
    top: 339px;
    max-width: 320px;
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    direction: ltr;
    text-align: left;

    .cert--rtl & {
        left: auto;
        right: 233px;
        direction: rtl;
        text-align: right;
    }
}

/* ===== Status Overlay (value only, label in SVG) ===== */
/* Value position from Figma: X=145, Y=387.5 */
.overlay--status-value {
    left: 160px;
    top: 379px;
    max-width: 400px;
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    direction: ltr;
    text-align: left;

    .cert--rtl & {
        left: auto;
        right: 140px;
        direction: rtl;
        text-align: right;
    }
}

/* ===== Issue Date Overlay (value only, label in SVG) ===== */
/* Value position from Figma: X=180, Y=427.5 */
.overlay--date-value {
    left: 195px;
    top: 418px;
    max-width: 200px;
    font-size: 14px;
    font-weight: 400;
    letter-spacing: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    direction: ltr;
    text-align: left;

    .cert--rtl & {
        left: auto;
        right: 188px;
        direction: rtl;
        text-align: right;
    }
}

/* ===== QR Code Overlay ===== */
/* Position from Figma: X=655, Y=264 (approx, based on design) */
.overlay--qr {
    left: 540px;
    top: 235px;
    width: 150px;
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;

    .cert--rtl & {
        left: 155px;
        right: auto;
    }
}

.qr-image {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

.qr-loading {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 16px;
}

/* ===== Download Button (Top Right) ===== */
.btn-download {
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 14px 28px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: #2d3e6f;
    color: #ffffff;
    z-index: 1000;
    box-shadow: 0 4px 12px rgba(45, 62, 111, 0.2);

    &:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    &:not(:disabled):hover {
        background: #3e4d7a;
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(45, 62, 111, 0.3);
    }

    &:not(:disabled):active {
        transform: translateY(0);
    }
}

/* ===== Error Container ===== */
.error-container {
    width: 100%;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.error-card {
    background: white;
    border-radius: 12px;
    padding: 48px 32px;
    max-width: 500px;
    width: 100%;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.error-icon {
    color: #dc2626;
    margin-bottom: 24px;
}

.error-title {
    font-size: 24px;
    font-weight: 700;
    color: #292664;
    margin: 0 0 16px 0;
}

.error-message {
    font-size: 16px;
    color: #64748b;
    margin: 0 0 32px 0;
    line-height: 1.6;
}

.btn-back {
    padding: 12px 32px;
    background: #29265f;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;

    &:hover {
        background: #3e3c6f;
        transform: translateY(-2px);
    }
}

/* ===== Print Styles ===== */
@media print {
    /* Hide print controls */
    .no-print,
    .print-controls {
        display: none !important;
    }

    /* Reset page styles */
    html,
    body {
        width: $a4-width-mm;
        height: $a4-height-mm;
        margin: 0;
        padding: 0;
        overflow: hidden;
    }

    /* Remove container styling for print */
    .certificate-container {
        width: $a4-width-mm;
        height: $a4-height-mm;
        padding: 0;
        margin: 0;
        background: transparent;
        min-height: unset;
    }

    /* Sheet fills page exactly */
    .sheet {
        width: $a4-width-mm;
        height: $a4-height-mm;
        box-shadow: none;
        margin: 0;
        page-break-after: avoid;
        page-break-before: avoid;
        page-break-inside: avoid;
    }

    /* Certificate visible immediately in print */
    .cert {
        opacity: 1 !important;
    }

    /* Force backgrounds to print */
    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        /* stylelint-disable-next-line property-no-unknown */
        color-adjust: exact !important;
    }
}

/* ===== Page Setup for Print ===== */
@page {
    size: A4 landscape;
    margin: 0;
}
</style>
