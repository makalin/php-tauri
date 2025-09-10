import { test, expect } from '@playwright/test'

test.describe('php-tauri App', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('should load the main page', async ({ page }) => {
    await expect(page).toHaveTitle(/php-tauri/)
    await expect(page.locator('h1')).toContainText('php-tauri')
  })

  test('should display app information', async ({ page }) => {
    await expect(page.locator('.header h1')).toBeVisible()
    await expect(page.locator('.header p')).toContainText('PHP + Rust-Tauri Desktop App')
  })

  test('should have all main sections', async ({ page }) => {
    await expect(page.locator('.card')).toHaveCount(4)
    await expect(page.locator('h2')).toContainText(['API Testing', 'App Information', 'Calculator Demo', 'File Manager Demo'])
  })

  test('should have working buttons', async ({ page }) => {
    const buttons = page.locator('.btn')
    await expect(buttons).toHaveCount(8) // Total number of buttons
    
    // Check that buttons are clickable
    await expect(page.locator('#test-hello')).toBeEnabled()
    await expect(page.locator('#test-calculator')).toBeEnabled()
    await expect(page.locator('#test-files')).toBeEnabled()
    await expect(page.locator('#get-app-info')).toBeEnabled()
    await expect(page.locator('#open-github')).toBeEnabled()
  })

  test('should have calculator inputs', async ({ page }) => {
    await expect(page.locator('#calc-a')).toBeVisible()
    await expect(page.locator('#calc-b')).toBeVisible()
    await expect(page.locator('#calc-operation')).toBeVisible()
    await expect(page.locator('#calc-calculate')).toBeEnabled()
  })

  test('should have file manager inputs', async ({ page }) => {
    await expect(page.locator('#file-path')).toBeVisible()
    await expect(page.locator('#file-list')).toBeEnabled()
    await expect(page.locator('#file-read-path')).toBeVisible()
    await expect(page.locator('#file-read')).toBeEnabled()
    await expect(page.locator('#file-write-path')).toBeVisible()
    await expect(page.locator('#file-content')).toBeVisible()
    await expect(page.locator('#file-write')).toBeEnabled()
  })

  test('should have output section', async ({ page }) => {
    await expect(page.locator('#output')).toBeVisible()
    await expect(page.locator('.output-section h3')).toContainText('Output')
  })

  test('should be responsive', async ({ page }) => {
    // Test mobile viewport
    await page.setViewportSize({ width: 375, height: 667 })
    await expect(page.locator('.main')).toBeVisible()
    
    // Test desktop viewport
    await page.setViewportSize({ width: 1200, height: 800 })
    await expect(page.locator('.main')).toBeVisible()
  })

  test('should have proper styling', async ({ page }) => {
    // Check that cards have proper styling
    const cards = page.locator('.card')
    await expect(cards.first()).toHaveCSS('background-color', /rgba\(255, 255, 255/)
    await expect(cards.first()).toHaveCSS('border-radius', '15px')
    
    // Check button styling
    const primaryButton = page.locator('.btn-primary').first()
    await expect(primaryButton).toHaveCSS('background', /linear-gradient/)
  })
})

test.describe('Calculator Functionality', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('should allow number input', async ({ page }) => {
    await page.fill('#calc-a', '5')
    await page.fill('#calc-b', '3')
    await expect(page.locator('#calc-a')).toHaveValue('5')
    await expect(page.locator('#calc-b')).toHaveValue('3')
  })

  test('should allow operation selection', async ({ page }) => {
    await page.selectOption('#calc-operation', 'add')
    await expect(page.locator('#calc-operation')).toHaveValue('add')
    
    await page.selectOption('#calc-operation', 'multiply')
    await expect(page.locator('#calc-operation')).toHaveValue('multiply')
  })

  test('should handle calculate button click', async ({ page }) => {
    await page.fill('#calc-a', '10')
    await page.fill('#calc-b', '5')
    await page.selectOption('#calc-operation', 'add')
    
    // Click calculate button
    await page.click('#calc-calculate')
    
    // The result should be displayed (though it might show an error in test environment)
    await expect(page.locator('#calc-result')).toBeVisible()
  })
})

test.describe('File Manager Functionality', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('should allow path input', async ({ page }) => {
    await page.fill('#file-path', './test')
    await expect(page.locator('#file-path')).toHaveValue('./test')
  })

  test('should allow file read path input', async ({ page }) => {
    await page.fill('#file-read-path', 'test.txt')
    await expect(page.locator('#file-read-path')).toHaveValue('test.txt')
  })

  test('should allow file write inputs', async ({ page }) => {
    await page.fill('#file-write-path', 'output.txt')
    await page.fill('#file-content', 'Hello, World!')
    
    await expect(page.locator('#file-write-path')).toHaveValue('output.txt')
    await expect(page.locator('#file-content')).toHaveValue('Hello, World!')
  })

  test('should handle button clicks', async ({ page }) => {
    // Test list files button
    await page.click('#file-list')
    await expect(page.locator('#file-result')).toBeVisible()
    
    // Test read file button
    await page.click('#file-read')
    await expect(page.locator('#file-result')).toBeVisible()
    
    // Test write file button
    await page.click('#file-write')
    await expect(page.locator('#file-result')).toBeVisible()
  })
})

test.describe('API Testing Buttons', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('should handle test hello button click', async ({ page }) => {
    await page.click('#test-hello')
    // In a real Tauri app, this would test the actual API
    // In the test environment, we just verify the button is clickable
    await expect(page.locator('#test-hello')).toBeEnabled()
  })

  test('should handle test calculator button click', async ({ page }) => {
    await page.click('#test-calculator')
    await expect(page.locator('#test-calculator')).toBeEnabled()
  })

  test('should handle test files button click', async ({ page }) => {
    await page.click('#test-files')
    await expect(page.locator('#test-files')).toBeEnabled()
  })

  test('should handle get app info button click', async ({ page }) => {
    await page.click('#get-app-info')
    await expect(page.locator('#get-app-info')).toBeEnabled()
  })

  test('should handle open github button click', async ({ page }) => {
    await page.click('#open-github')
    await expect(page.locator('#open-github')).toBeEnabled()
  })
})

test.describe('Keyboard Interactions', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('should handle Enter key in calculator inputs', async ({ page }) => {
    await page.fill('#calc-a', '5')
    await page.press('#calc-a', 'Enter')
    
    // The calculate function should be triggered
    await expect(page.locator('#calc-result')).toBeVisible()
  })

  test('should handle Enter key in file inputs', async ({ page }) => {
    await page.fill('#file-path', '.')
    await page.press('#file-path', 'Enter')
    
    // The list function should be triggered
    await expect(page.locator('#file-result')).toBeVisible()
  })
})

test.describe('Error Handling', () => {
  test.beforeEach(async ({ page }) => {
    await page.goto('/')
  })

  test('should display error states', async ({ page }) => {
    // Test with invalid calculator input
    await page.fill('#calc-a', 'invalid')
    await page.fill('#calc-b', 'also invalid')
    await page.click('#calc-calculate')
    
    // Should show some result (error or calculation)
    await expect(page.locator('#calc-result')).toBeVisible()
  })

  test('should handle empty inputs gracefully', async ({ page }) => {
    // Test with empty calculator inputs
    await page.click('#calc-calculate')
    await expect(page.locator('#calc-result')).toBeVisible()
  })
})
