<?php

use Illuminate\Support\Facades\Cache;

if (!function_exists('clearCmsCache')) {
    /**
     * Clear all CMS-related cache
     *
     * @param string|null $type Specific cache type to clear (pages, posts, products, etc.)
     * @param string|int|null $slug Specific slug/identifier to clear (e.g. 'o-nas')
     * @return void
     */
    function clearCmsCache(?string $type = null, string|int|null $slug = null): void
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

        // If a specific slug is provided, clear just that item's cache
        if ($slug !== null) {
            $typeKeyMap = [
                'pages' => "cms_dynamic_page_{$slug}",
                'posts' => "cms_post_{$slug}",
                'products' => "cms_product_api_{$slug}",
                'categories' => "cms_category_{$slug}",
                'shop_pages' => "cms_dynamic_page_{$slug}",
            ];

            if (isset($typeKeyMap[$type])) {
                Cache::forget($typeKeyMap[$type]);
            }
            return;
        }

        // Clear all items of a given type by querying the database for slugs
        switch ($type) {
            case 'pages':
                Cache::forget('cms_page_home');
                // Clear all dynamic page caches
                try {
                    $slugs = \App\Models\Page::whereNotNull('slug')->pluck('slug');
                    foreach ($slugs as $pageSlug) {
                        Cache::forget("cms_dynamic_page_{$pageSlug}");
                    }
                } catch (\Throwable $e) {
                    // Table might not exist during migrations
                }
                break;
            case 'posts':
                Cache::forget('cms_posts_api_3');
                Cache::forget('cms_posts_api_6');
                Cache::forget('cms_posts_api_9');
                // Clear individual post caches
                try {
                    $slugs = \App\Models\Post::pluck('slug');
                    foreach ($slugs as $postSlug) {
                        Cache::forget("cms_post_{$postSlug}");
                    }
                } catch (\Throwable $e) {
                }
                break;
            case 'products':
                Cache::forget('cms_products_api_all');
                try {
                    $slugs = \App\Models\Product::pluck('slug');
                    foreach ($slugs as $productSlug) {
                        Cache::forget("cms_product_api_{$productSlug}");
                    }
                } catch (\Throwable $e) {
                }
                break;
            case 'categories':
                try {
                    $slugs = \App\Models\Category::pluck('slug');
                    foreach ($slugs as $categorySlug) {
                        Cache::forget("cms_category_{$categorySlug}");
                    }
                } catch (\Throwable $e) {
                }
                break;
            case 'shop_pages':
                // Shop pages use the dynamic_page cache key
                try {
                    $slugs = \App\Models\ShopPage::pluck('slug');
                    foreach ($slugs as $shopSlug) {
                        Cache::forget("cms_dynamic_page_{$shopSlug}");
                    }
                } catch (\Throwable $e) {
                }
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
