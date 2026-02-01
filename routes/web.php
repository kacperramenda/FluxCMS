<?php

use Illuminate\Support\Facades\Route;

use App\Models\Page;
use App\Services\MediaResolver;
use Inertia\Inertia;
use App\Models\Form;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\VisualBuilderController;
use App\Http\Controllers\Api\MediaApiController;

Route::get('/', function () {
    $page = Page::where('slug', null)->firstOrFail();
    $content = collect($page->content)->map(function ($block) {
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

Route::get('/{slug}', function ($slug) {
    // Check if it's a shop page first
    if (settings('enable_ecommerce', false)) {
        $shopPage = \App\Models\ShopPage::where('slug', $slug)->first();

        if ($shopPage) {
            $content = MediaResolver::resolveContentMediaUrls($shopPage->content ?? []);
            
            return inertia('PageTemplate', [
                'page' => $shopPage,
                'content' => $content
            ]);
        }
    }

    // Otherwise, treat it as a regular page
    $page = Page::where('slug', $slug)->firstOrFail();

    $content = collect($page->content)->map(function ($block) {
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


Route::post('/f/{handle}', [FormSubmissionController::class, 'store'])->name('forms.submit');

// Visual Builder Routes
Route::get('/admin/visual-builder/page/{page}', [VisualBuilderController::class, 'show'])->name('visual-builder.page');
Route::post('/api/visual-builder/page/{page}', [VisualBuilderController::class, 'update'])->name('visual-builder.page.update');
Route::get('/admin/visual-builder/post/{post}', [VisualBuilderController::class, 'showPost'])->name('visual-builder.post');
Route::post('/api/visual-builder/post/{post}', [VisualBuilderController::class, 'updatePost'])->name('visual-builder.post.update');
Route::get('/admin/visual-builder/shop-page/{id}', [VisualBuilderController::class, 'showShopPage'])->name('visual-builder.shop-page');
Route::post('/api/visual-builder/shop-page/{id}', [VisualBuilderController::class, 'updateShopPage'])->name('visual-builder.shop-page.update');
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

    $posts = Post::where('is_published', true)
        ->latest('published_at')
        ->limit($limit)
        ->get();

    return response()->json($posts);
})->name('api.posts.index');

Route::get('/api/products', function (Request $request) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $products = \App\Models\Product::where('is_active', true)
        ->latest()
        ->get();

    return response()->json($products);
})->name('api.products.index');

// Media API Routes (for MediaPicker component)
Route::get('/api/media', [MediaApiController::class, 'index'])->name('api.media.index');
Route::get('/api/media/{id}', [MediaApiController::class, 'show'])->name('api.media.show');

Route::get('/api/products/{slug}', function ($slug) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $product = \App\Models\Product::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    return response()->json($product);
})->name('api.products.show');

Route::get('/blog/{slug}', function ($slug) {
    if (!settings('enable_blog', true)) {
        abort(404);
    }

    $post = Post::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    return inertia('PostView', [
        'post' => $post
    ]);
})->name('posts.show');

Route::get('/produkt/{slug}', function ($slug) {
    if (!settings('enable_ecommerce', false)) {
        abort(404);
    }

    $product = \App\Models\Product::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    // Get the product page template
    $shopPage = \App\Models\ShopPage::where('type', 'product')->firstOrFail();

    // Normalize content format
    $content = collect($shopPage->content ?? [])->map(function ($block) {
        return [
            'type' => 'component',
            'data' => [
                'component_name' => $block['type'] ?? 'Unknown',
                'fields_data' => $block['data'] ?? [],
                'uuid' => $block['id'] ?? uniqid(),
            ]
        ];
    })->toArray();

    return inertia('PageTemplate', [
        'page' => $shopPage,
        'content' => $content,
        'product' => $product,
    ]);
})->name('products.show');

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
        'payment_method' => 'required|in:transfer,cod',
        'notes' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.id' => 'required|exists:products,id',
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
    ]);

    // Create order items
    foreach ($validated['items'] as $item) {
        $product = \App\Models\Product::find($item['id']);

        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->title,
            'price' => $product->price,
            'quantity' => $item['quantity'],
            // total is calculated automatically in the model's saving event
        ]);

        // Decrease stock
        if ($product->stock > 0) {
            $product->decrement('stock', $item['quantity']);
        }
    }

    return response()->json([
        'success' => true,
        'order_number' => $order->order_number,
        'order_id' => $order->id,
    ]);
})->name('api.orders.store');
