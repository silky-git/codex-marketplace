/**
 * Vendor Settings Store Module
 *
 * UI-only store for the vendor settings (General + ZATCA).
 * API integration will be added once endpoints are ready.
 *
 * @module store/vendorSettings
 */

export const state = () => ({
    general: {
        companyName: 'InDeal Procurement',
        currency: 'SAR',
        timezone: 'Asia/Riyadh',
        defaultLanguage: 'ar',
        notifications: 'important'
    },
    zatca: {
        /* Legacy fields (kept for backwards compat) */
        environment: 'sandbox',
        certificateExpiry: '2026-12-31',
        apiBase: '',
        connected: false,
        /* CSR / certificate form fields */
        organizationName: '',
        commonName: '',
        orgUnitName: '',
        email: '',
        taxNumber: '',
        otp: '',
        businessType: 'both',
        businessCategory: 'Trading',
        registeredAddress: '',
        streetName: '',
        buildingNumber: '',
        postalNumber: '',
        city: '',
        citySubdivision: '',
        plotIdentification: '',
        /* Read-only keys returned from the backend */
        keys: {
            environment: '',
            cnf: '',
            publicKey: '',
            csr: '',
            productionCsid: ''
        }
    },
    saving: false,
    saved: false,
    error: null
});

export const getters = {
    getGeneral: state => state.general,
    getZatca: state => state.zatca,
    isSaving: state => state.saving,
    isSaved: state => state.saved,
    isZatcaConnected: state => state.zatca.connected,
    getError: state => state.error
};

export const mutations = {
    setGeneral(state, payload) {
        state.general = { ...state.general, ...payload };
    },

    setZatca(state, payload) {
        state.zatca = { ...state.zatca, ...payload };
    },

    setSaving(state, saving) {
        state.saving = saving;
    },

    setSaved(state, saved) {
        state.saved = saved;
    },

    setZatcaConnected(state, connected) {
        state.zatca = { ...state.zatca, connected };
    },

    setError(state, error) {
        state.error = error;
    },

    clearError(state) {
        state.error = null;
    }
};

export const actions = {
    /**
     * Save general settings.
     * Placeholder — replace with real API call once backend endpoint is ready.
     */
    async saveGeneral({ commit, state }) {
        commit('setSaving', true);
        commit('setSaved', false);
        commit('clearError');
        try {
            // TODO: replace with real API call once endpoint is available
            // await Repository.put('/api/v2/hub/settings/general', state.general);
            await new Promise(resolve => setTimeout(resolve, 600));
            commit('setSaved', true);
            setTimeout(() => commit('setSaved', false), 2000);
        } catch (e) {
            commit('setError', e?.response?.data?.message || 'Save failed');
        } finally {
            commit('setSaving', false);
        }
    },

    /**
     * Save ZATCA settings.
     * Placeholder — replace with real API call once backend endpoint is ready.
     */
    async saveZatca({ commit, state }) {
        commit('setSaving', true);
        commit('setSaved', false);
        commit('clearError');
        try {
            // TODO: replace with real API call once endpoint is available
            // await Repository.put('/api/v2/hub/settings/zatca', state.zatca);
            await new Promise(resolve => setTimeout(resolve, 600));
            commit('setSaved', true);
            setTimeout(() => commit('setSaved', false), 2000);
        } catch (e) {
            commit('setError', e?.response?.data?.message || 'Save failed');
        } finally {
            commit('setSaving', false);
        }
    },

    connectZatca({ commit }) {
        commit('setZatcaConnected', true);
    },

    disconnectZatca({ commit }) {
        commit('setZatcaConnected', false);
    }
};
