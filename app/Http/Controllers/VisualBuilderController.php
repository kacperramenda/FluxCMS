<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Component;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VisualBuilderController extends Controller
{
    public function show(Page $page)
    {
        $availableComponents = Component::all()->map(function ($component) {
            return [
                'id' => $component->id,
                'name' => $component->name,
                'component_name' => $component->component_name,
                'category' => $component->category,
                'icon' => $component->icon,
                'schema' => $component->fields_definition ?? [],
            ];
        });

        return Inertia::render('VisualBuilder', [
            'page' => $page,
            'content' => $page->content,
            'availableComponents' => $availableComponents,
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        $page->update([
            'content' => $validated['content'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Page updated successfully',
        ]);
    }
}
