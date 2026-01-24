<?php

use Illuminate\Support\Facades\Route;

use App\Models\Page;
use Inertia\Inertia;

Route::get('/{page:slug}', function (Page $page) {
    return Inertia::render('PageTemplate', [
        'page' => $page
    ]);
});
