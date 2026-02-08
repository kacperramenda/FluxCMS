<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Category;
use App\Models\ShopPage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        // Cache sitemap for 24 hours
        $sitemap = Cache::remember('sitemap_xml', 86400, function () {
            return $this->generateSitemap();
        });

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    private function generateSitemap(): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        // Home page
        $xml .= $this->addUrl(url('/'), now(), 'weekly', 1.0);

        // Regular pages
        $pages = Page::where('slug', '!=', null)
            ->orderBy('updated_at', 'desc')
            ->get();

        foreach ($pages as $page) {
            $xml .= $this->addUrl(
                url('/' . $page->slug),
                $page->updated_at ?? $page->created_at,
                'monthly',
                0.8
            );
        }

        // Blog posts
        if (settings('enable_blog', true)) {
            $posts = Post::where('is_published', true)
                ->orderBy('updated_at', 'desc')
                ->get();

            foreach ($posts as $post) {
                $xml .= $this->addUrl(
                    route('posts.show', $post->slug),
                    $post->updated_at ?? $post->created_at,
                    'monthly',
                    0.8
                );
            }
        }

        // E-commerce pages
        if (settings('enable_ecommerce', false)) {
            // Categories
            $categories = Category::where('is_active', true)
                ->orderBy('updated_at', 'desc')
                ->get();

            foreach ($categories as $category) {
                $xml .= $this->addUrl(
                    route('category.show', $category->slug),
                    $category->updated_at ?? $category->created_at,
                    'weekly',
                    0.9
                );
            }

            // Products
            $products = Product::where('is_active', true)
                ->with('category')
                ->orderBy('updated_at', 'desc')
                ->get();

            foreach ($products as $product) {
                // Product with category
                if ($product->category) {
                    $xml .= $this->addUrl(
                        route('products.show.category', [
                            'categorySlug' => $product->category->slug,
                            'productSlug' => $product->slug,
                        ]),
                        $product->updated_at ?? $product->created_at,
                        'weekly',
                        0.9
                    );
                } else {
                    // Product without category
                    $xml .= $this->addUrl(
                        route('products.show', $product->slug),
                        $product->updated_at ?? $product->created_at,
                        'weekly',
                        0.9
                    );
                }
            }

            // Shop pages
            $xml .= $this->addUrl(route('shop.index'), now(), 'weekly', 0.9);
            $xml .= $this->addUrl(route('cart.index'), now(), 'monthly', 0.7);
            $xml .= $this->addUrl(route('checkout.index'), now(), 'monthly', 0.7);
            $xml .= $this->addUrl(route('order-confirmation.index'), now(), 'monthly', 0.5);

            // Custom shop pages
            $shopPages = ShopPage::where('slug', '!=', null)
                ->where('type', '!=', 'product')
                ->orderBy('updated_at', 'desc')
                ->get();

            foreach ($shopPages as $page) {
                $xml .= $this->addUrl(
                    url('/' . $page->slug),
                    $page->updated_at ?? $page->created_at,
                    'monthly',
                    0.8
                );
            }
        }

        $xml .= '</urlset>' . PHP_EOL;

        return $xml;
    }

    private function addUrl(string $loc, $lastmod, string $changefreq = 'monthly', float $priority = 0.5): string
    {
        $lastmodFormatted = $lastmod->toAtomString();

        return <<<XML
    <url>
        <loc>{$loc}</loc>
        <lastmod>{$lastmodFormatted}</lastmod>
        <changefreq>{$changefreq}</changefreq>
        <priority>{$priority}</priority>
    </url>

XML;
    }
}
