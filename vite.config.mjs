import { defineConfig } from 'vite'

export default defineConfig({
  publicDir: false,
  build: {
    outDir: 'public/css',
    emptyOutDir: false,
    rolldownOptions: {
      input: 'assets/scss/app.scss',
      output: {
        assetFileNames: '[name][extname]',
      },
    },
  },
})
