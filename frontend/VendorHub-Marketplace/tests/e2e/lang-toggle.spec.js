import { test, expect } from '@playwright/test'

test('language toggle switches dir and text', async ({ page }) => {
  await page.goto('/')

  const toggle = page.getByRole('button', { name: 'Toggle language' })
  await expect(toggle).toBeVisible()

  // default should be ltr
  await expect(page.locator('html')).toHaveAttribute('dir', 'ltr')

  await toggle.click()
  await expect(page.locator('html')).toHaveAttribute('dir', 'rtl')

  // click again
  await toggle.click()
  await expect(page.locator('html')).toHaveAttribute('dir', 'ltr')
})
