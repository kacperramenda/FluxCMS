<?php

use Illuminate\Support\Facades\Route;

use App\Models\Page;
use Inertia\Inertia;
use App\Models\Form;

Route::get('/{page:slug}', function (Page $page) {
    return Inertia::render('PageTemplate', [
        'page' => $page
    ]);
});

use App\Http\Controllers\FormSubmissionController;

Route::post('/f/{handle}', [FormSubmissionController::class, 'store'])->name('forms.submit');

Route::get('/api/forms/{handle}', function ($handle) {
    $form = Form::where('handle', $handle)->firstOrFail();
    return response()->json($form);
});
