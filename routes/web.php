<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

use App\Models\Page;
use App\Services\MediaResolver;
use Inertia\Inertia;
use App\Models\Form;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\VisualBuilderController;
use App\Http\Controllers\Api\MediaApiController;
use App\Http\Controllers\StripePaymentController;

Route::get('/debug-menu', function () {
    \Illuminate\Support\Facades\Cache::forget('global_menus');
    return response()->json(\Illuminate\Support\Facades\Cache::remember('global_menus', 3600, function () {
        $menus = \App\Models\Navigation::all(['handle', 'items'])
            ->keyBy('handle')
            ->map->items
            ->toArray();

        if (settings('enable_ecommerce', false)) {
            foreach ($menus as $handle => &$items) {
                $hasCartIcon = collect($items)->contains(function ($item) {
                    return isset($item['icon']) && $item['icon'] === 'cart';
                });

                if (!$hasCartIcon) {
                    $maxOrder = collect($items)->max('order') ?? 0;
                    $maxId = collect($items)->pluck('id')->filter()->map(fn($id) => (int)$id)->max() ?? 0;

                    $items[] = [
                        'id' => (string)($maxId + 1),
                        'label' => 'Koszyk',
                        'type' => 'custom',
                        'url' => '/koszyk',
                        'icon' => 'cart',
                        'parent_id' => null,
                        'order' => $maxOrder + 1,
                    ];
                }
            }
        }

        return $menus;
    }));
});

Route::get('/', function () {
    return cmsCache('page', 'home', 3600, function () {
        $page = Page::where('slug', null)->firstOrFail();
        
        // Merge template components with page content
        $content = [];
        if ($page->template_id && $page->template) {
            $templateComponents = $page->template->components ?? [];
            
            // Find ContentPlaceholder and replace it with page content
            foreach ($templateComponents as $block) {
                $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
                
                if ($componentName === 'ContentPlaceholder') {
                    // Insert page content blocks here
                    foreach ($page->page_content ?? [] as $pageBlock) {
                        $content[] = $pageBlock;
                    }
                } else {
                    // Add template block
                    $content[] = $block;
                }
            }
        } else {
            // No template, just use page content
            $content = $page->page_content ?? [];
        }
        
        $content = collect($content)->map(function ($block) {
            if ($block['type'] === 'component' && $block['data']['component_name'] === 'PostsGrid') {
                $block['data']['posts_data'] = \App\Models\Post::where('is_published', true)->latest()->limit(3)->get();
            }
            return $block;
        });

        // Resolve media IDs to URLs for frontend display
        $content = MediaResolver::resolveContentMediaUrls($content->toArray());

        return inertia('PageTemplate', [
            'page' => $page,
            'content' => $content
        ]);
    });
});

Route::post('/f/{handle}', [FormSubmissionController::class, 'store'])->name('forms.submit');

// Visual Builder Routes
Route::get('/admin/visual-builder/page/{page}', [VisualBuilderController::class, 'show'])->name('visual-builder.page');
Route::post('/api/visual-builder/page/{page}', [VisualBuilderController::class, 'update'])->name('visual-builder.page.update');
Route::get('/admin/visual-builder/post/{post}', [VisualBuilderController::class, 'showPost'])->name('visual-builder.post');
Route::post('/api/visual-builder/post/{post}', [VisualBuilderController::class, 'updatePost'])->name('visual-builder.post.update');
Route::get('/admin/visual-builder/shop-page/{id}', [VisualBuilderController::class, 'showShopPage'])->name('visual-builder.shop-page');
Route::post('/api/visual-builder/shop-page/{id}', [VisualBuilderController::class, 'updateShopPage'])->name('visual-builder.shop-page.update');
Route::get('/admin/visual-builder/template/{template}', [VisualBuilderController::class, 'showTemplate'])->name('visual-builder.template');
Route::post('/api/visual-builder/template/{template}', [VisualBuilderController::class, 'updateTemplate'])->name('visual-builder.template.update');
Route::post('/api/upload-file', [VisualBuilderController::class, 'uploadFile'])->name('visual-builder.upload');

Route::get('/api/forms/{handle}', function ($handle) {
    $form = Form::where('handle', $handle)->firstOrFail();
    return response()->json($form);
});

Route::get('/api/posts', function (Request $request) {
    if (!settings('enable_blog', true)) {
        abort(404);
    }

    $limit = $request->query('limit', 3);

    return cmsCache('posts_api', $limit, 3600, function () use ($limit) {
        $posts = Post::where('is_published', true)
            ->latest('published_at')
            ->limit($limit)
            ->get();

        return response()->json($posts);
    });
})->name('api.posts.index');

Route::get('/api/products', function (Request $request) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    return cmsCache('products_api', 'all', 3600, function () {
        $products = \App\Models\Product::with('category', 'variants')
            ->where('is_active', true)
            ->latest()
            ->get();

        return response()->json($products);
    });
})->name('api.products.index');

// Delivery Methods API
Route::get('/api/delivery-methods', function () {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $methods = \App\Models\DeliveryMethod::where('is_active', true)
        ->orderBy('name')
        ->get();

    return response()->json($methods);
})->name('api.delivery-methods.index');

// Media API Routes (for MediaPicker component)
Route::post('/api/media/upload', [MediaApiController::class, 'store'])->name('api.media.store');
Route::get('/api/media', [MediaApiController::class, 'index'])->name('api.media.index');
Route::get('/api/media/{id}', [MediaApiController::class, 'show'])->name('api.media.show');

// Stripe Payment Routes
Route::get('/api/stripe/config', [StripePaymentController::class, 'getConfig'])->name('stripe.config');
Route::post('/api/stripe/create-checkout-session', [StripePaymentController::class, 'createCheckoutSession'])->name('stripe.create-checkout-session');
Route::get('/checkout/success', [StripePaymentController::class, 'success'])->name('stripe.success');
Route::get('/checkout/cancel', [StripePaymentController::class, 'cancel'])->name('stripe.cancel');
Route::post('/stripe/webhook', [StripePaymentController::class, 'webhook'])->name('stripe.webhook');

// Order Details API
Route::get('/api/orders/details', function (Request $request) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $orderNumber = $request->query('order_number');
    $sessionId = $request->query('session_id');

    if (!$orderNumber && !$sessionId) {
        return response()->json(['error' => 'Missing order_number or session_id'], 400);
    }

    $query = \App\Models\Order::with(['items', 'deliveryMethod']);

    if ($orderNumber) {
        $order = $query->where('order_number', $orderNumber)->first();
    } else {
        $order = $query->where('stripe_session_id', $sessionId)->first();
    }

    if (!$order) {
        return response()->json(['error' => 'Order not found'], 404);
    }

    // Refresh order to get latest data from database
    $order->refresh();
    $order->load(['items', 'deliveryMethod']);

    return response()->json($order);
})->name('api.orders.details');

Route::get('/api/products/{slug}', function ($slug) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    return cmsCache('product_api', $slug, 3600, function () use ($slug) {
        $product = \App\Models\Product::with('category', 'variants')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return response()->json($product);
    });
})->name('api.products.show');

Route::get('/blog/{slug}', function ($slug) {
    if (!settings('enable_blog', true)) {
        abort(404);
    }

    return cmsCache('post', $slug, 3600, function () use ($slug) {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Merge template components with post content
        $content = [];
        if ($post->template_id && $post->template) {
            $templateComponents = $post->template->components ?? [];
            
            // Find ContentPlaceholder and replace it with post content
            foreach ($templateComponents as $block) {
                $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
                
                if ($componentName === 'ContentPlaceholder') {
                    // Insert post content blocks here
                    foreach ($post->page_content ?? [] as $postBlock) {
                        $content[] = $postBlock;
                    }
                } else {
                    // Add template block
                    $content[] = $block;
                }
            }
        } else {
            // No template, just use post content
            $content = $post->page_content ?? [];
        }

        // Resolve media IDs to URLs for frontend display
        $content = MediaResolver::resolveContentMediaUrls($content);

        return inertia('PostView', [
            'post' => $post,
            'content' => $content
        ]);
    });
})->name('posts.show');

// Single product page (without category) - MUST be before /{categorySlug}/{productSlug}
Route::get('/produkt/{slug}', function ($slug) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $product = \App\Models\Product::with('category', 'variants')
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    // Get the product page template
    $shopPage = \App\Models\ShopPage::where('type', 'product')->first();

    if (!$shopPage) {
        // If no shop page exists, create a default one with ProductInfo
        return inertia('PageTemplate', [
            'page' => (object)['title' => $product->title, 'slug' => 'produkt/' . $slug],
            'content' => [[
                'type' => 'component',
                'data' => [
                    'component_name' => 'ProductInfo',
                    'fields_data' => [],
                    'uuid' => uniqid(),
                ]
            ]],
            'product' => $product,
        ]);
    }

    // Merge template components with shop page content
    $content = [];
    if ($shopPage->template_id && $shopPage->template) {
        $templateComponents = $shopPage->template->components ?? [];
        
        // Find ContentPlaceholder and replace it with page content
        foreach ($templateComponents as $block) {
            $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
            
            if ($componentName === 'ContentPlaceholder') {
                // Insert shop page content blocks here
                foreach ($shopPage->page_content ?? [] as $pageBlock) {
                    $content[] = $pageBlock;
                }
            } else {
                // Add template block
                $content[] = $block;
            }
        }
    } else {
        // No template, just use shop page content
        $content = $shopPage->page_content ?? [];
    }

    // Convert old format if needed (for backward compatibility)
    $content = collect($content)->map(function ($block) {
        if (isset($block['type']) && !isset($block['data']['component_name'])) {
            // Old format: {id, type, data}
            return [
                'type' => 'component',
                'data' => [
                    'component_name' => $block['type'] ?? 'Unknown',
                    'fields_data' => $block['data'] ?? [],
                    'uuid' => $block['id'] ?? uniqid(),
                ]
            ];
        }
        return $block;
    })->toArray();

    // Resolve media IDs to URLs
    $content = MediaResolver::resolveContentMediaUrls($content);

    return inertia('PageTemplate', [
        'page' => $shopPage->toArray(),
        'content' => $content,
        'product' => $product,
    ]);
})->name('products.show');

// Product with category URL: /category-slug/product-slug
Route::get('/{categorySlug}/{productSlug}', function ($categorySlug, $productSlug) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    // First check if it's a valid category
    $category = \App\Models\Category::where('slug', $categorySlug)
        ->where('is_active', true)
        ->first();

    if (!$category) {
        abort(404);
    }

    // Find the product in this category
    $product = \App\Models\Product::with('variants')
        ->where('slug', $productSlug)
        ->where('category_id', $category->id)
        ->where('is_active', true)
        ->firstOrFail();

    // Get the product page template
    $shopPage = \App\Models\ShopPage::where('type', 'product')->first();

    if (!$shopPage) {
        return inertia('PageTemplate', [
            'page' => (object)['title' => $product->title, 'slug' => $categorySlug . '/' . $productSlug],
            'content' => [[
                'type' => 'component',
                'data' => [
                    'component_name' => 'ProductInfo',
                    'fields_data' => [],
                    'uuid' => uniqid(),
                ]
            ]],
            'product' => $product,
            'category' => $category,
        ]);
    }

    // Merge template components with shop page content
    $content = [];
    if ($shopPage->template_id && $shopPage->template) {
        $templateComponents = $shopPage->template->components ?? [];
        
        foreach ($templateComponents as $block) {
            $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
            
            if ($componentName === 'ContentPlaceholder') {
                foreach ($shopPage->page_content ?? [] as $pageBlock) {
                    $content[] = $pageBlock;
                }
            } else {
                $content[] = $block;
            }
        }
    } else {
        $content = $shopPage->page_content ?? [];
    }

    // Convert old format if needed
    $content = collect($content)->map(function ($block) {
        if (isset($block['type']) && !isset($block['data']['component_name'])) {
            return [
                'type' => 'component',
                'data' => [
                    'component_name' => $block['type'] ?? 'Unknown',
                    'fields_data' => $block['data'] ?? [],
                    'uuid' => $block['id'] ?? uniqid(),
                ]
            ];
        }
        return $block;
    })->toArray();

    $content = MediaResolver::resolveContentMediaUrls($content);

    return inertia('PageTemplate', [
        'page' => $shopPage->toArray(),
        'content' => $content,
        'product' => $product,
        'category' => $category,
    ]);
})->where('categorySlug', '(?!produkt$|kategoria$|blog$|sklep$|koszyk$|admin$|api$)[a-z0-9\-]+')->where('productSlug', '[a-z0-9\-]+')->name('products.show.category');

// Category page route
Route::get('/kategoria/{slug}', function ($slug) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    return cmsCache('category', $slug, 3600, function () use ($slug) {
        $category = \App\Models\Category::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $products = \App\Models\Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->latest()
            ->get();

        // Get child categories
        $childCategories = $category->children()->where('is_active', true)->orderBy('order')->get();

        return inertia('PageTemplate', [
            'page' => (object)[
                'title' => $category->name,
                'slug' => 'kategoria/' . $category->slug,
                'meta_description' => $category->description,
            ],
            'content' => [[
                'type' => 'component',
                'data' => [
                    'component_name' => 'ProductGrid',
                    'fields_data' => [
                        'title' => $category->name,
                        'description' => $category->description,
                    ],
                    'uuid' => uniqid(),
                ]
            ]],
            'category' => $category,
            'products' => $products,
            'childCategories' => $childCategories,
        ]);
    });
})->name('category.show');

// Shop pages routes
Route::get('/sklep', function () {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $shopPage = \App\Models\ShopPage::where('type', 'shop')->first();

    if (!$shopPage) {
        // If no shop page exists, create a default one with ProductGrid
        return inertia('PageTemplate', [
            'page' => (object)['title' => 'Sklep', 'slug' => 'sklep'],
            'content' => [[
                'type' => 'component',
                'data' => [
                    'component_name' => 'ProductGrid',
                    'fields_data' => [],
                    'uuid' => uniqid(),
                ]
            ]]
        ]);
    }

    // Merge template components with shop page content
    $content = [];
    if ($shopPage->template_id && $shopPage->template) {
        $templateComponents = $shopPage->template->components ?? [];
        
        foreach ($templateComponents as $block) {
            $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
            
            if ($componentName === 'ContentPlaceholder') {
                foreach ($shopPage->page_content ?? [] as $pageBlock) {
                    $content[] = $pageBlock;
                }
            } else {
                $content[] = $block;
            }
        }
    } else {
        $content = $shopPage->page_content ?? [];
    }

    $content = MediaResolver::resolveContentMediaUrls($content);

    return inertia('PageTemplate', [
        'page' => $shopPage->toArray(),
        'content' => $content
    ]);
})->name('shop.index');

Route::get('/koszyk', function () {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $cartPage = \App\Models\ShopPage::where('type', 'cart')->first();

    if (!$cartPage) {
        // Default cart page with Cart component
        return inertia('PageTemplate', [
            'page' => (object)['title' => 'Koszyk', 'slug' => 'koszyk'],
            'content' => [[
                'type' => 'component',
                'data' => [
                    'component_name' => 'Cart',
                    'fields_data' => [],
                    'uuid' => uniqid(),
                ]
            ]]
        ]);
    }

    // Merge template components with cart page content
    $content = [];
    if ($cartPage->template_id && $cartPage->template) {
        $templateComponents = $cartPage->template->components ?? [];
        
        foreach ($templateComponents as $block) {
            $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
            
            if ($componentName === 'ContentPlaceholder') {
                foreach ($cartPage->page_content ?? [] as $pageBlock) {
                    $content[] = $pageBlock;
                }
            } else {
                $content[] = $block;
            }
        }
    } else {
        $content = $cartPage->page_content ?? [];
    }

    $content = MediaResolver::resolveContentMediaUrls($content);

    return inertia('PageTemplate', [
        'page' => $cartPage->toArray(),
        'content' => $content
    ]);
})->name('cart.index');

Route::get('/checkout', function () {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $checkoutPage = \App\Models\ShopPage::where('type', 'checkout')->first();

    if (!$checkoutPage) {
        // Default checkout page with Checkout component
        return inertia('PageTemplate', [
            'page' => (object)['title' => 'Kasa', 'slug' => 'checkout'],
            'content' => [[
                'type' => 'component',
                'data' => [
                    'component_name' => 'Checkout',
                    'fields_data' => [],
                    'uuid' => uniqid(),
                ]
            ]]
        ]);
    }

    // Merge template components with checkout page content
    $content = [];
    if ($checkoutPage->template_id && $checkoutPage->template) {
        $templateComponents = $checkoutPage->template->components ?? [];
        
        foreach ($templateComponents as $block) {
            $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
            
            if ($componentName === 'ContentPlaceholder') {
                foreach ($checkoutPage->page_content ?? [] as $pageBlock) {
                    $content[] = $pageBlock;
                }
            } else {
                $content[] = $block;
            }
        }
    } else {
        $content = $checkoutPage->page_content ?? [];
    }

    $content = MediaResolver::resolveContentMediaUrls($content);

    return inertia('PageTemplate', [
        'page' => $checkoutPage->toArray(),
        'content' => $content
    ]);
})->name('checkout.index');

Route::get('/dziekujemy-za-zamowienie', function () {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $confirmationPage = \App\Models\ShopPage::where('type', 'order-confirmation')->first();

    if (!$confirmationPage) {
        // Default order confirmation page
        return inertia('PageTemplate', [
            'page' => (object)['title' => 'Dziękujemy za zamówienie', 'slug' => 'dziekujemy-za-zamowienie'],
            'content' => [[
                'type' => 'OrderConfirmation',
                'data' => []
            ]]
        ]);
    }

    // Merge template components with confirmation page content
    $content = [];
    if ($confirmationPage->template_id && $confirmationPage->template) {
        $templateComponents = $confirmationPage->template->components ?? [];
        
        foreach ($templateComponents as $block) {
            $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
            
            if ($componentName === 'ContentPlaceholder') {
                foreach ($confirmationPage->page_content ?? [] as $pageBlock) {
                    $content[] = $pageBlock;
                }
            } else {
                $content[] = $block;
            }
        }
    } else {
        $content = $confirmationPage->page_content ?? [];
    }

    $content = MediaResolver::resolveContentMediaUrls($content);

    return inertia('PageTemplate', [
        'page' => $confirmationPage->toArray(),
        'content' => $content
    ]);
})->name('order-confirmation.index');

// Order submission endpoint
Route::post('/api/orders', function (Request $request) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $validated = $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_email' => 'required|email|max:255',
        'customer_phone' => 'required|string|max:20',
        'shipping_address' => 'required|string',
        'payment_method' => 'required|in:transfer,cod,stripe',
        'delivery_method_id' => 'required|exists:delivery_methods,id',
        'notes' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.id' => 'required|exists:products,id',
        'items.*.variant_id' => 'nullable|exists:product_variants,id',
        'items.*.quantity' => 'required|integer|min:1',
        'total_amount' => 'required|numeric|min:0',
    ]);

    // Create order
    $order = \App\Models\Order::create([
        'customer_name' => $validated['customer_name'],
        'customer_email' => $validated['customer_email'],
        'customer_phone' => $validated['customer_phone'],
        'shipping_address' => $validated['shipping_address'],
        'billing_address' => $validated['shipping_address'], // Same as shipping for now
        'payment_method' => $validated['payment_method'],
        'payment_status' => $validated['payment_method'] === 'cod' ? 'unpaid' : 'unpaid',
        'status' => 'pending',
        'notes' => $validated['notes'] ?? null,
        'total_amount' => $validated['total_amount'],
        'delivery_method_id' => $validated['delivery_method_id'],
    ]);

    // Create order items
    foreach ($validated['items'] as $item) {
        $product = \App\Models\Product::find($item['id']);
        $variant = isset($item['variant_id']) ? \App\Models\ProductVariant::find($item['variant_id']) : null;

        $orderItem = [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->title,
            'price' => $variant ? $variant->price : $product->price,
            'quantity' => $item['quantity'],
        ];

        // Add variant info if exists
        if ($variant) {
            $orderItem['variant_id'] = $variant->id;
            $orderItem['variant_name'] = $variant->name;
            $orderItem['variant_sku'] = $variant->sku;
        }

        \App\Models\OrderItem::create($orderItem);

        // Decrease stock
        if ($variant) {
            if ($variant->stock > 0) {
                $variant->decrement('stock', $item['quantity']);
            }
        } else {
            if ($product->stock > 0) {
                $product->decrement('stock', $item['quantity']);
            }
        }
    }

    return response()->json([
        'success' => true,
        'order_number' => $order->order_number,
        'order_id' => $order->id,
    ]);
})->name('api.orders.store');

// Stripe Payment Routes
Route::prefix('stripe')->group(function () {
    Route::get('/config', [StripePaymentController::class, 'getConfig'])->name('stripe.config');
    Route::post('/create-checkout-session', [StripePaymentController::class, 'createCheckoutSession'])->name('stripe.create-session');
    Route::get('/success', [StripePaymentController::class, 'success'])->name('stripe.success');
    Route::get('/cancel', [StripePaymentController::class, 'cancel'])->name('stripe.cancel');
    Route::post('/webhook', [StripePaymentController::class, 'webhook'])->name('stripe.webhook');
});

// Delivery Methods API
Route::get('/api/delivery-methods', function () {
    return response()->json(\App\Models\DeliveryMethod::where('is_active', true)->get());
})->name('api.delivery-methods');

// Sitemap route
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Robots.txt route
Route::get('/robots.txt', function () {
    $robots = "User-agent: *\n";
    $robots .= "Allow: /\n";
    $robots .= "Disallow: /admin/\n";
    $robots .= "Disallow: /api/\n\n";
    $robots .= "Sitemap: " . url('/sitemap.xml');

    return response($robots, 200)
        ->header('Content-Type', 'text/plain; charset=utf-8');
})->name('robots');

// DYNAMIC SHOP PAGES ROUTE - before generic catch-all
Route::get('/{slug}', function ($slug) {
    return cmsCache('dynamic_page', $slug, 3600, function () use ($slug) {
        // First, check if it's a shop page
        if (settings('enable_ecommerce', false)) {
            $shopPage = \App\Models\ShopPage::where('slug', $slug)->first();

            if ($shopPage) {
                // Merge template components with shop page content
                $content = [];
                if ($shopPage->template_id && $shopPage->template) {
                    $templateComponents = $shopPage->template->components ?? [];
                    
                    foreach ($templateComponents as $block) {
                        $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
                        
                        if ($componentName === 'ContentPlaceholder') {
                            foreach ($shopPage->page_content ?? [] as $pageBlock) {
                                $content[] = $pageBlock;
                            }
                        } else {
                            $content[] = $block;
                        }
                    }
                } else {
                    $content = $shopPage->page_content ?? [];
                }

                // Resolve media IDs to URLs for frontend display
                $content = MediaResolver::resolveContentMediaUrls($content);

                return inertia('PageTemplate', [
                    'page' => $shopPage->toArray(),
                    'content' => $content
                ]);
            }
        }

        // Otherwise, treat it as a regular page
        $page = Page::where('slug', $slug)->firstOrFail();

        // Merge template components with page content
        $content = [];
        if ($page->template_id && $page->template) {
            $templateComponents = $page->template->components ?? [];
            
            // Find ContentPlaceholder and replace it with page content
            foreach ($templateComponents as $block) {
                $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);
                
                if ($componentName === 'ContentPlaceholder') {
                    // Insert page content blocks here
                    foreach ($page->page_content ?? [] as $pageBlock) {
                        $content[] = $pageBlock;
                    }
                } else {
                    // Add template block
                    $content[] = $block;
                }
            }
        } else {
            // No template, just use page content
            $content = $page->page_content ?? [];
        }

        $content = collect($content)->map(function ($block) {
            if ($block['type'] === 'component' && $block['data']['component_name'] === 'PostsGrid') {
                $block['data']['posts_data'] = \App\Models\Post::where('is_published', true)->latest()->limit(3)->get();
            }
            return $block;
        });

        // Resolve media IDs to URLs for frontend display
        $content = MediaResolver::resolveContentMediaUrls($content->toArray());

        return inertia('PageTemplate', [
            'page' => $page,
            'content' => $content
        ]);
    });
})->where('slug', '[^/]+')->name('dynamic-page'); // Single segment only, no slashes
