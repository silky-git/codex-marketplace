// Centralized error handling.
// In production, wire this to your monitoring tool (Sentry, Datadog, New Relic, etc).

export function installGlobalErrorHandling(app){
  app.config.errorHandler = (err, _instance, info) => {
    if (import.meta.env.DEV) {
      // eslint-disable-next-line no-console
      console.error('[vue-error]', info, err)
      return
    }
    // In production, avoid leaking stack traces to end users.
    // TODO: send to monitoring endpoint.
  }

  window.addEventListener('error', (e) => {
    if (import.meta.env.DEV) {
      // eslint-disable-next-line no-console
      console.error('[window-error]', e.error || e.message)
    }
  })

  window.addEventListener('unhandledrejection', (e) => {
    if (import.meta.env.DEV) {
      // eslint-disable-next-line no-console
      console.error('[unhandled-rejection]', e.reason)
    }
  })
}
