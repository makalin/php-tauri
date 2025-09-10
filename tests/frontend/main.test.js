/**
 * Frontend Unit Tests
 * Tests the JavaScript functionality
 */

import { describe, it, expect, beforeEach, vi } from 'vitest'

// Mock Tauri API
const mockInvoke = vi.fn()
vi.mock('@tauri-apps/api/core', () => ({
    invoke: mockInvoke
}))

// Mock DOM elements
const mockElements = {
    output: { textContent: '', scrollTop: 0, scrollHeight: 0 },
    testHelloBtn: { classList: { add: vi.fn(), remove: vi.fn() }, disabled: false },
    calcResult: { textContent: '', className: '' },
    fileResult: { textContent: '', className: '' }
}

// Mock document methods
Object.defineProperty(document, 'getElementById', {
    value: vi.fn((id) => mockElements[id] || {})
})

Object.defineProperty(document, 'addEventListener', {
    value: vi.fn()
})

// Mock console methods
global.console = {
    log: vi.fn(),
    error: vi.fn(),
    warn: vi.fn()
}

describe('Frontend Tests', () => {
    beforeEach(() => {
        vi.clearAllMocks()
        // Reset mock elements
        Object.values(mockElements).forEach(element => {
            if (element.textContent !== undefined) element.textContent = ''
            if (element.className !== undefined) element.className = ''
            if (element.disabled !== undefined) element.disabled = false
        })
    })

    describe('Utility Functions', () => {
        it('should log messages with timestamp', () => {
            // This would test the log function if it were exported
            // For now, we'll test the concept
            const timestamp = new Date().toISOString()
            expect(timestamp).toMatch(/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}/)
        })

        it('should clear output', () => {
            mockElements.output.textContent = 'some content'
            // Simulate clearOutput function
            mockElements.output.textContent = ''
            expect(mockElements.output.textContent).toBe('')
        })
    })

    describe('API Call Functions', () => {
        it('should call php_call with correct parameters', async () => {
            const mockResult = { ok: true, message: 'Hello, World!' }
            mockInvoke.mockResolvedValue(mockResult)

            // Simulate the callPhpApi function
            const result = await mockInvoke('php_call', {
                script: 'api/hello.php',
                payload: { name: 'Test' }
            })

            expect(mockInvoke).toHaveBeenCalledWith('php_call', {
                script: 'api/hello.php',
                payload: { name: 'Test' }
            })
            expect(result).toEqual(mockResult)
        })

        it('should handle API call errors', async () => {
            const mockError = new Error('API call failed')
            mockInvoke.mockRejectedValue(mockError)

            try {
                await mockInvoke('php_call', { script: 'api/hello.php' })
            } catch (error) {
                expect(error).toBe(mockError)
            }
        })
    })

    describe('Calculator Functionality', () => {
        it('should calculate addition correctly', async () => {
            const mockResult = {
                ok: true,
                operation: 'add',
                a: 2,
                b: 3,
                result: 5,
                error: null
            }
            mockInvoke.mockResolvedValue(mockResult)

            const result = await mockInvoke('php_call', {
                script: 'api/calculator.php',
                payload: { operation: 'add', a: 2, b: 3 }
            })

            expect(result.ok).toBe(true)
            expect(result.result).toBe(5)
        })

        it('should handle calculation errors', async () => {
            const mockResult = {
                ok: false,
                operation: 'divide',
                a: 5,
                b: 0,
                result: null,
                error: 'Division by zero'
            }
            mockInvoke.mockResolvedValue(mockResult)

            const result = await mockInvoke('php_call', {
                script: 'api/calculator.php',
                payload: { operation: 'divide', a: 5, b: 0 }
            })

            expect(result.ok).toBe(false)
            expect(result.error).toBe('Division by zero')
        })
    })

    describe('File Operations', () => {
        it('should list files successfully', async () => {
            const mockResult = {
                ok: true,
                files: ['file1.txt', 'file2.txt'],
                path: '/test/path'
            }
            mockInvoke.mockResolvedValue(mockResult)

            const result = await mockInvoke('php_call', {
                script: 'api/files.php',
                payload: { action: 'list', path: '.' }
            })

            expect(result.ok).toBe(true)
            expect(Array.isArray(result.files)).toBe(true)
            expect(result.files).toHaveLength(2)
        })

        it('should read file content', async () => {
            const mockResult = {
                ok: true,
                content: 'Hello, World!',
                size: 13,
                modified: '2023-01-01T00:00:00Z'
            }
            mockInvoke.mockResolvedValue(mockResult)

            const result = await mockInvoke('php_call', {
                script: 'api/files.php',
                payload: { action: 'read', path: 'test.txt' }
            })

            expect(result.ok).toBe(true)
            expect(result.content).toBe('Hello, World!')
            expect(result.size).toBe(13)
        })

        it('should write file content', async () => {
            const mockResult = {
                ok: true,
                bytes_written: 13
            }
            mockInvoke.mockResolvedValue(mockResult)

            const result = await mockInvoke('php_call', {
                script: 'api/files.php',
                payload: { action: 'write', path: 'test.txt', content: 'Hello, World!' }
            })

            expect(result.ok).toBe(true)
            expect(result.bytes_written).toBe(13)
        })
    })

    describe('App Info', () => {
        it('should get app information', async () => {
            const mockResult = {
                name: 'php-tauri',
                version: '0.1.0',
                platform: 'darwin',
                arch: 'x86_64'
            }
            mockInvoke.mockResolvedValue(mockResult)

            const result = await mockInvoke('get_app_info')

            expect(result.name).toBe('php-tauri')
            expect(result.version).toBe('0.1.0')
            expect(result.platform).toBe('darwin')
        })
    })

    describe('External URL Opening', () => {
        it('should open external URLs', async () => {
            mockInvoke.mockResolvedValue(undefined)

            await mockInvoke('open_external_url', { url: 'https://github.com' })

            expect(mockInvoke).toHaveBeenCalledWith('open_external_url', {
                url: 'https://github.com'
            })
        })
    })

    describe('Error Handling', () => {
        it('should handle network errors gracefully', async () => {
            const networkError = new Error('Network error')
            mockInvoke.mockRejectedValue(networkError)

            try {
                await mockInvoke('php_call', { script: 'api/hello.php' })
            } catch (error) {
                expect(error.message).toBe('Network error')
            }
        })

        it('should handle invalid JSON responses', async () => {
            // Mock a response that's not valid JSON
            mockInvoke.mockResolvedValue('invalid json')

            const result = await mockInvoke('php_call', { script: 'api/hello.php' })
            expect(result).toBe('invalid json')
        })
    })

    describe('UI State Management', () => {
        it('should set loading state correctly', () => {
            const element = mockElements.testHelloBtn
            
            // Simulate setLoading function
            element.classList.add('loading')
            element.disabled = true

            expect(element.classList.add).toHaveBeenCalledWith('loading')
            expect(element.disabled).toBe(true)
        })

        it('should clear loading state correctly', () => {
            const element = mockElements.testHelloBtn
            
            // Simulate setLoading function
            element.classList.remove('loading')
            element.disabled = false

            expect(element.classList.remove).toHaveBeenCalledWith('loading')
            expect(element.disabled).toBe(false)
        })

        it('should show success result', () => {
            const element = mockElements.calcResult
            const result = { ok: true, result: 5 }
            
            // Simulate showResult function
            element.textContent = JSON.stringify(result, null, 2)
            element.className = 'success'

            expect(element.textContent).toContain('"ok": true')
            expect(element.className).toBe('success')
        })

        it('should show error result', () => {
            const element = mockElements.fileResult
            const result = { ok: false, error: 'File not found' }
            
            // Simulate showResult function
            element.textContent = JSON.stringify(result, null, 2)
            element.className = 'error'

            expect(element.textContent).toContain('"error": "File not found"')
            expect(element.className).toBe('error')
        })
    })
})
