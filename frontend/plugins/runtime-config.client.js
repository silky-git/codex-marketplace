export default function ({ $axios, app }) {
  const hasWindow = typeof window !== 'undefined';
  const runtimeEnv = (hasWindow && window.__ENV) ? window.__ENV : null;

  if (!runtimeEnv) {
    console.error(
      '[runtime-config] window.__ENV is missing. ' +
      'Ensure /env.js is generated from ConfigMap and loaded before app scripts.'
    );
    return;
  }

  const runtimeBase =
    runtimeEnv.VUE_APP_BASE_URL ||
    runtimeEnv.BASE_URL ||
    '';

  if (!runtimeBase) {

    console.error(
      '[runtime-config] No VUE_APP_BASE_URL/BASE_URL found in window.__ENV. ' +
      'Populate it via ConfigMap'
    );
    return;
  }

  const baseURL = runtimeBase.replace(/\/+$/, '');

  if ($axios && typeof $axios.setBaseURL === 'function') {
    $axios.setBaseURL(baseURL);
  } else if ($axios && $axios.defaults) {
    $axios.defaults.baseURL = baseURL;
  }
}