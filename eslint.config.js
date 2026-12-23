import js from '@eslint/js';
import globals from 'globals';

export default [
    {
        ignores: ['public/build/**'],
    },
    {
        files: ['resources/js/**/*.js'],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: globals.browser,
        },
        rules: {
            ...js.configs.recommended.rules,
        },
    },
];
