import js from '@eslint/js';
import globals from 'globals';
import importPlugin from 'eslint-plugin-import';
import prettier from 'eslint-plugin-prettier';
import prettierConfig from 'eslint-config-prettier';

export default [
  js.configs.recommended,
  prettierConfig,
  {
    files: ['src/js/**/*.js'],
    languageOptions: {
      ecmaVersion: 2020,
      sourceType: 'module',
      globals: {
        ...globals.browser,
        ...globals.jquery,
        $: 'readonly',
        jQuery: 'readonly',
        bootstrap: 'readonly'
      }
    },
    plugins: {
      import: importPlugin,
      prettier: prettier
    },
    rules: {
      'prettier/prettier': 'off',
      'no-console': 'off',
      'no-unused-vars': ['warn'],
      'no-undef': 'error',
      'prefer-const': 'warn',
      'no-var': 'error',
      eqeqeq: ['warn', 'always'],
      curly: ['warn', 'all'],
      'brace-style': ['warn', '1tbs'],
      semi: ['warn', 'always'],
      quotes: ['warn', 'single', { avoidEscape: true }],
      indent: ['warn', 2, { SwitchCase: 1 }],
      'no-case-declarations': 'off'
    }
  },
  {
    ignores: [
      'vendor/**',
      'node_modules/**',
      '*.min.js',
      '*.min.css',
      'webpack.config.js'
    ]
  }
];
