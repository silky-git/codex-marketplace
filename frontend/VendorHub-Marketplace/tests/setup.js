import { afterEach } from 'vitest'

afterEach(() => {
  // reset html attributes between tests
  document.documentElement.lang = 'en'
  document.documentElement.dir = 'ltr'
})
