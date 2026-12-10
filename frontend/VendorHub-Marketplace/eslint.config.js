import vue from 'eslint-plugin-vue'

export default [
  ...vue.configs['flat/recommended'],
  {
    files: ['**/*.{js,vue}'],
    ignores: ['dist/**', 'node_modules/**', 'playwright-report/**', 'coverage/**'],
    languageOptions: {
      ecmaVersion: 2022,
      sourceType: 'module',
      globals: {
        window: 'readonly',
        document: 'readonly',
        localStorage: 'readonly',
        sessionStorage: 'readonly',
        navigator: 'readonly',
        location: 'readonly',
        fetch: 'readonly'
      }
    },
    rules: {
      // Security oriented defaults
      'no-eval': 'error',
      'no-implied-eval': 'error',

      // Vue security: avoid HTML injection patterns
      'vue/no-v-html': 'error',

      // Quality
      'no-unused-vars': ['error', { argsIgnorePattern: '^_' }],
      'vue/multi-word-component-names': 'off'
    }
  }
]
