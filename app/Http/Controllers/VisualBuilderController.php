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
            // Component-specific fields
            $schema = $component->fields_definition ?? [];

            // Add global fields for styling
            $globalFields = [
                ['type' => 'divider', 'label' => 'Styling & Layout'],
                ['name' => 'is_container', 'type' => 'toggle', 'label' => 'Container', 'helperText' => 'Wrap content in a container'],
                ['name' => 'text_color', 'type' => 'color', 'label' => 'Text Color'],
                ['name' => 'background_color', 'type' => 'color', 'label' => 'Background Color'],
                ['name' => 'background_image', 'type' => 'image', 'label' => 'Background Image'],
                ['type' => 'divider', 'label' => 'Spacing'],
                ['name' => 'paddingTop', 'type' => 'text', 'label' => 'Padding Top', 'placeholder' => 'e.g., 2rem'],
                ['name' => 'paddingRight', 'type' => 'text', 'label' => 'Padding Right', 'placeholder' => 'e.g., 2rem'],
                ['name' => 'paddingBottom', 'type' => 'text', 'label' => 'Padding Bottom', 'placeholder' => 'e.g., 2rem'],
                ['name' => 'paddingLeft', 'type' => 'text', 'label' => 'Padding Left', 'placeholder' => 'e.g., 2rem'],
                ['name' => 'marginTop', 'type' => 'text', 'label' => 'Margin Top', 'placeholder' => 'e.g., 2rem'],
                ['name' => 'marginRight', 'type' => 'text', 'label' => 'Margin Right', 'placeholder' => 'e.g., 2rem'],
                ['name' => 'marginBottom', 'type' => 'text', 'label' => 'Margin Bottom', 'placeholder' => 'e.g., 2rem'],
                ['name' => 'marginLeft', 'type' => 'text', 'label' => 'Margin Left', 'placeholder' => 'e.g., 2rem'],
            ];

            return [
                'id' => $component->id,
                'name' => $component->name,
                'component_name' => $component->component_name,
                'category' => $component->category,
                'icon' => $component->icon,
                'schema' => array_merge($schema, $globalFields),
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

    public function uploadFile(Request $request)
    {
        $request->validate([
            'file' => 'required|image|max:10240', // 10MB max
            'directory' => 'string|nullable',
        ]);

        $directory = $request->input('directory', 'page-content');
        $path = $request->file('file')->store($directory, 'public');

        return response()->json([
            'success' => true,
            'path' => $path,
            'url' => '/storage/' . $path,
        ]);
    }
}
