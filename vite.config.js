import { defineConfig } from "vite";
import codeigniter from "vite-plugin-codeigniter";

export default defineConfig(() => ({
    server: {
        port: 5173,
        strictPort: true,
        host: "127.0.0.1",
        hmr: {
            host: "127.0.0.1",
        },
    },
    css: {
        preprocessorOptions: {
            scss: {
                silenceDeprecations: [
                    "import",
                    "mixed-decls",
                    "color-functions",
                    "global-builtin",
                    "if-function",
                ],
            },
        },
    },
    plugins: [codeigniter()],
}));
