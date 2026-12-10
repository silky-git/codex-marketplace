import { test, expect } from '@playwright/test'
import AxeBuilder from '@axe-core/playwright'

test('a11y: main dashboard has no critical violations', async ({ page }) => {
  await page.goto('/')

  const results = await new AxeBuilder({ page })
    .disableRules(['color-contrast'])
    .analyze()

  const critical = results.violations.filter(v => v.impact === 'critical')
  expect(critical, JSON.stringify(critical, null, 2)).toHaveLength(0)
})
