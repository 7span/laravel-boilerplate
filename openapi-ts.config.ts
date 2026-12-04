import { defineConfig } from '@hey-api/openapi-ts';
import type { UserConfig } from '@hey-api/openapi-ts';

const OUTPUT_DIR = './api-contracts/types/';

const sharedPlugins: UserConfig['plugins'] = [
    {
        name: '@hey-api/typescript',
        enums: 'javascript',
        comments: false,
    },
];

const apis = [
    'api-v1',
    'admin-v1',
] as const;

export default defineConfig(
    apis.map((prefix) => ({
        input: `./api-contracts/specs/${prefix}.json`,
        output: {
            path: OUTPUT_DIR,
            clean: false,
            entryFile: false,
            fileName: { name: (name: string) => `${prefix}.${name}` },
        },
        plugins: sharedPlugins,
    }))
);
