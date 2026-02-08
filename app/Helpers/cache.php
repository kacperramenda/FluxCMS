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
            
            // Clear all content caches
            $allKeys = [
                'cms_page_home',
                'cms_posts_api_3',
                'cms_posts_api_6',
                'cms_posts_api_9',
                'cms_products_api_all',
            ];
            
            foreach ($allKeys as $key) {
                Cache::forget($key);
            }
            
            // Also flush by type
            clearCmsCache('pages');
            clearCmsCache('posts');
            clearCmsCache('products');
            clearCmsCache('categories');
            clearCmsCache('shop_pages');
            
            return;
        }

        // Define specific cache keys to clear for each type
        $keysToDelete = [];
        
        switch ($type) {
            case 'pages':
                $keysToDelete = ['cms_page_home'];
                break;
            case 'posts':
                $keysToDelete = ['cms_posts_api_3', 'cms_posts_api_6', 'cms_posts_api_9'];
                break;
            case 'products':
                $keysToDelete = ['cms_products_api_all'];
                break;
            case 'categories':
                $keysToDelete = [];
                break;
            case 'shop_pages':
                $keysToDelete = [];
                break;
            case 'templates':
                // Templates affect pages, posts, and shop pages
                clearCmsCache('pages');
                clearCmsCache('posts');
                clearCmsCache('shop_pages');
                return;
            case 'components':
                // Components affect everything
                clearCmsCache();
                return;
        }
        
        foreach ($keysToDelete as $key) {
            Cache::forget($key);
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
