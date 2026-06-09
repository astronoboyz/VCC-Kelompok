import { defineConfig } from 'vite'

export default defineConfig({
  root: '.',
  base: '/build/',
  build: {
    outDir: 'public/build',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: 'resources/js/app.js'
    }
  }
})
