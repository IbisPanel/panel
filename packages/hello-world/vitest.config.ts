import { defineConfig } from 'vitest/config';
import { ibisPanelTestAliases, ibisPanelTestSetup } from '../sdk/vitest.mjs';
import { fileURLToPath } from 'node:url';

export default defineConfig({
    root: fileURLToPath(new URL('.', import.meta.url)),
    resolve: {
        alias: ibisPanelTestAliases(),
    },
    test: {
        name: 'hello-world',
        environment: 'jsdom',
        setupFiles: [ibisPanelTestSetup],
        include: ['src/**/*.spec.{ts,tsx}'],
        clearMocks: true,
        restoreMocks: true,
    },
});
