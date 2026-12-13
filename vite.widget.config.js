import { defineConfig } from 'vite';

export default defineConfig({
    // Không sao chép thư mục public vào chính thư mục con của nó.
    publicDir: false,

    build: {
        outDir: 'public/widget',
        emptyOutDir: true,

        lib: {
            entry: 'resources/widget/js/index.js',
            name: 'AISupportWidget',
            formats: ['iife'],
            fileName: () => 'widget.js',
            cssFileName: 'widget',
        },
    },
});
