import axios from 'axios';
// import store from '../store'
const runtime = typeof window !== 'undefined' ? window.__ENV || {} : {};
const loginBaseURL = (runtime.VUE_APP_BASE_URL || runtime.BASE_URL ||
    process.env.VUE_APP_BASE_URL || 'https://erp.silkysystems.com').replace(/\/+$/, '');

const companyID = localStorage.getItem('companyID');

const baseDomain = companyID && companyID !== 'undefined' ? loginBaseURL + '/' + companyID : loginBaseURL;
export const customHeaders = {
    'Content-Type': 'application/json',
    Accept: 'application/json',
    'X-DEFAULT-LANG': localStorage.getItem('lang') || 'en-GB',
    // withCredentials: true,
    // 'Access-Control-Allow-Origin': '*',
    Authorization: 'Bearer ' + (localStorage.getItem('token') || '')
};

export const baseUrl = `${baseDomain}`;
export const baseLogin = `${loginBaseURL}`;
// Public API base URL (without companyID) - for marketplace browsing without login
export const publicApiUrl = loginBaseURL;

const repository = axios.create({
    baseURL: baseUrl,
    headers: customHeaders
});

// Add request interceptor to include X-DEFAULT-LANG header
repository.interceptors.request.use(config => {
    try {
        const langHeader = localStorage.getItem('lang') || 'en-GB';
        config.headers['X-DEFAULT-LANG'] = langHeader;

        // Update Authorization header dynamically
        const token = localStorage.getItem('token') || '';
        config.headers['Authorization'] = `Bearer ${token}`;

        // Update baseURL dynamically with current companyID
        const currentCompanyID = localStorage.getItem('companyID');
        if (currentCompanyID && currentCompanyID !== 'undefined') {
            config.baseURL = `${loginBaseURL}/${currentCompanyID}`;
        }
    } catch (error) {
        // Silent fail
        console.error('Request interceptor error:', error);
    }

    return config;
});

export default repository;
