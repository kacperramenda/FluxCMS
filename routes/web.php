<?php

use Illuminate\Support\Facades\Route;

use App\Models\Page;
use Inertia\Inertia;
use App\Models\Form;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\FormSubmissionController;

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

Route::get('/api/forms/{handle}', function ($handle) {
    $form = Form::where('handle', $handle)->firstOrFail();
    return response()->json($form);
});

Route::get('/api/posts', function (Request $request) {
    $limit = $request->query('limit', 3);

    $posts = Post::where('is_published', true)
        ->latest('published_at')
        ->limit($limit)
        ->get();

    return response()->json($posts);
})->name('api.posts.index');

Route::get('/blog/{slug}', function ($slug) {
    $post = Post::where('slug', $slug)
        ->where('is_published', true)
        ->firstOrFail();

    return inertia('PostView', [
        'post' => $post
    ]);
})->name('posts.show');
