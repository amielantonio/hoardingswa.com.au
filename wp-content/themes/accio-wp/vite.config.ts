import { defineConfig, type Plugin } from 'vite';
import vue from '@vitejs/plugin-vue';
import tailwindcss from '@tailwindcss/vite';
import { existsSync, rmSync, writeFileSync } from 'node:fs';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('.', import.meta.url));
const DEV_ORIGIN = 'http://localhost:5173';

/**
 * Writes a `hot` file while the dev server runs. PHP (inc/Core/Vite.php)
 * reads it to switch from built assets to the Vite dev server with HMR.
 */
function wpHotFile(): Plugin {
  const hotFile = `${root}hot`;
  const cleanup = () => existsSync(hotFile) && rmSync(hotFile);

  return {
    name: 'wp-hot-file',
    apply: 'serve',
    configureServer() {
      writeFileSync(hotFile, DEV_ORIGIN);
      process.on('exit', cleanup);
      process.on('SIGINT', () => process.exit());
      process.on('SIGTERM', () => process.exit());
    },
  };
}

export default defineConfig(({ command }) => ({
  // Relative base so built assets resolve wherever the theme folder lives.
  base: command === 'build' ? './' : '/',
  plugins: [vue(), tailwindcss(), wpHotFile()],
  resolve: {
    alias: { '@': `${root}src` },
  },
  server: {
    host: 'localhost',
    port: 5173,
    strictPort: true,
    origin: DEV_ORIGIN,
    cors: true,
  },
  build: {
    outDir: 'dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        frontend: 'src/frontend/main.ts',
        admin: 'src/admin/main.ts',
        editor: 'src/editor/editor.ts',
      },
    },
  },
}));
