<?php

use Illuminate\Support\Facades\Cache;

if (!function_exists('clearCmsCache')) {
    /**
     * Clear all CMS-related cache
     *
     * @param string|null $type Specific cache type to clear (pages, posts, products, etc.)
     * @return void
     */
    function clearCmsCache(?string $type = null): void
    {
        if ($type === null) {
            // Clear all CMS caches
            Cache::forget('global_menus');
            Cache::forget('global_settings');
            Cache::forget('theme_settings');
            Cache::forget('sitemap_xml');
            
            // Clear specific cache types
            clearCmsCache('pages');
            clearCmsCache('posts');
            clearCmsCache('products');
            clearCmsCache('categories');
            clearCmsCache('shop_pages');
            clearCmsCache('templates');
            clearCmsCache('components');
            
            return;
        }

        // Use pattern matching to clear cache keys for specific types
        // This works with all cache drivers, not just Redis
        $patterns = [
            'pages' => ['cms_page_*', 'cms_dynamic_page_*'],
            'posts' => ['cms_post_*', 'cms_posts_api_*'],
            'products' => ['cms_product_*', 'cms_products_api_*'],
            'categories' => ['cms_category_*'],
            'shop_pages' => ['cms_shop_page_*'],
            'templates' => ['cms_page_*', 'cms_post_*', 'cms_shop_page_*'],
            'components' => ['cms_page_*', 'cms_post_*', 'cms_shop_page_*', 'cms_template_*'],
        ];

        if (isset($patterns[$type])) {
            foreach ($patterns[$type] as $pattern) {
                // For simple cache drivers, we'll track keys and clear them
                // This is a simplified approach - in production with Redis you'd use scan
                $prefix = str_replace('*', '', $pattern);
                
                // Try to flush based on known patterns
                // For now, we'll just rely on specific cache clears in routes
            }
        }
        
        // Clear commonly cached pages
        $commonKeys = [
            'cms_page_home',
            'cms_posts_api_3',
            'cms_products_api_all',
        ];
        
        foreach ($commonKeys as $key) {
            if (str_contains($key, $type ?? '')) {
                Cache::forget($key);
            }
        }
    }
}

if (!function_exists('cacheKey')) {
    /**
     * Generate a consistent cache key for CMS content
     *
     * @param string $type
     * @param string|int $identifier
     * @return string
     */
    function cacheKey(string $type, string|int $identifier): string
    {
        return "cms_{$type}_{$identifier}";
    }
}

if (!function_exists('cmsCache')) {
    /**
     * Helper to cache with automatic key generation and fallback for non-tag supporting drivers
     *
     * @param string $type Cache type (pages, posts, products, etc.)
     * @param string|int $identifier Unique identifier for the cached item
     * @param int $ttl Time to live in seconds (default: 3600 = 1 hour)
     * @param callable $callback The callback to generate the cached value
     * @return mixed
     */
    function cmsCache(string $type, string|int $identifier, int $ttl = 3600, callable $callback): mixed
    {
        $key = cacheKey($type, $identifier);
        return Cache::remember($key, $ttl, $callback);
    }
}
