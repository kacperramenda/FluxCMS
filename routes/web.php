<?php

use Illuminate\Support\Facades\Route;

use App\Models\Page;
use Inertia\Inertia;
use App\Models\Form;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\VisualBuilderController;

Route::get('/', function () {
    $page = Page::where('slug', null)->firstOrFail();
    $content = collect($page->content)->map(function ($block) {
        if ($block['type'] === 'component' && $block['data']['component_name'] === 'PostsGrid') {
            $block['data']['posts_data'] = \App\Models\Post::where('is_published', true)->latest()->limit(3)->get();
        }
        return $block;
    });

    return inertia('PageTemplate', [
        'page' => $page,
        'content' => $content
    ]);
});

Route::get('/{slug}', function ($slug) {
    $page = Page::where('slug', $slug)->firstOrFail();

    $content = collect($page->content)->map(function ($block) {
        if ($block['type'] === 'component' && $block['data']['component_name'] === 'PostsGrid') {
            $block['data']['posts_data'] = \App\Models\Post::where('is_published', true)->latest()->limit(3)->get();
        }
        return $block;
    });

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
