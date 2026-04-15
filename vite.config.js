import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue2';
import { visualizer } from "rollup-plugin-visualizer";

export default defineConfig({
    plugins: [
        vue(),
        visualizer(),
        laravel({
            input: [
                'resources/frontend/sass/app.scss',
                'resources/frontend/app-optimized.css', // Use optimized CSS
                'resources/backend/app.css',
                'resources/frontend/js/app.js',
            ],
            refresh: true,
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js'
        }
    },
    build: {
        chunkSizeWarningLimit: 2000, // Reduced from 5000
        minify: 'terser', // Better minification
        terserOptions: {
            compress: {
                drop_console: true, // Remove console.log in production
                drop_debugger: true,
                pure_funcs: ['console.log', 'console.info', 'console.debug']
            },
        },
        rollupOptions: {
            output: {
                // Manual chunk splitting for better caching
                manualChunks: {
                    vendor: ['axios'], // Essential vendor libraries
                    ui: ['jquery'] // UI libraries only if present
                },
                // Optimize chunk naming for better caching
                chunkFileNames: 'assets/js/[name]-[hash].js',
                entryFileNames: 'assets/js/[name]-[hash].js',
                assetFileNames: (assetInfo) => {
                    const info = assetInfo.name.split('.');
                    const extType = info[info.length - 1];
                    if (/\.(png|jpe?g|svg|gif|tiff|bmp|ico)$/i.test(assetInfo.name)) {
                        return `assets/images/[name]-[hash].${extType}`;
                    }
                    if (/\.(css)$/i.test(assetInfo.name)) {
                        return `assets/css/[name]-[hash].${extType}`;
                    }
                    return `assets/[name]-[hash].${extType}`;
                }
            }
        },
        // Enable compression
        cssCodeSplit: true,
        sourcemap: false, // Disable sourcemaps in production for smaller files
        reportCompressedSize: false, // Faster builds
        assetsInlineLimit: 4096, // Inline small assets
    },
    // Optimize dependencies
    optimizeDeps: {
        include: ['axios', 'jquery'],
        exclude: ['phosphor-icons'] // Exclude heavy icon library
    },
    // Server optimization for development
    server: {
        hmr: {
            overlay: false
        }
    }
});
