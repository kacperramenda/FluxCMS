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
                ['type' => 'divider', 'label' => 'Stylizacja i układ'],
                ['name' => 'is_container', 'type' => 'toggle', 'label' => 'Kontener', 'helperText' => 'Opakuj zawartość w kontener'],
                ['name' => 'maxWidth', 'type' => 'text', 'label' => 'Maks. szerokość', 'placeholder' => 'np. 1200px'],
                ['name' => 'text_color', 'type' => 'color', 'label' => 'Kolor tekstu'],
                ['name' => 'background_color', 'type' => 'color', 'label' => 'Kolor tła'],
                ['name' => 'background_image', 'type' => 'image', 'label' => 'Zdjęcie tła'],
                ['name' => 'borderRadius', 'type' => 'text', 'label' => 'Zaokrąglenie rogów', 'placeholder' => 'np. 8px'],
                ['name' => 'shadow', 'type' => 'select', 'label' => 'Cień', 'options' => [
                    ['value' => '', 'label' => 'Brak'],
                    ['value' => 'shadow-sm', 'label' => 'Mały'],
                    ['value' => 'shadow-md', 'label' => 'Średni'],
                    ['value' => 'shadow-lg', 'label' => 'Duży'],
                    ['value' => 'shadow-xl', 'label' => 'Bardzo duży'],
                ]],
                ['type' => 'divider', 'label' => 'Odstępy'],
                ['name' => 'paddingTop', 'type' => 'text', 'label' => 'Padding góra', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingRight', 'type' => 'text', 'label' => 'Padding prawo', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingBottom', 'type' => 'text', 'label' => 'Padding dół', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingLeft', 'type' => 'text', 'label' => 'Padding lewo', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginTop', 'type' => 'text', 'label' => 'Margines góra', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginRight', 'type' => 'text', 'label' => 'Margines prawo', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginBottom', 'type' => 'text', 'label' => 'Margines dół', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginLeft', 'type' => 'text', 'label' => 'Margines lewo', 'placeholder' => 'np. 2rem'],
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

        // Normalize content structure - move global styling fields into fields_data
        $normalizedContent = collect($page->content)->map(function ($block) {
            $data = $block['data'] ?? [];
            $fieldsData = $data['fields_data'] ?? [];

            // Global styling field names
            $globalFields = [
                'is_container',
                'maxWidth',
                'text_color',
                'background_color',
                'background_image',
                'borderRadius',
                'shadow',
                'paddingTop',
                'paddingRight',
                'paddingBottom',
                'paddingLeft',
                'marginTop',
                'marginRight',
                'marginBottom',
                'marginLeft'
            ];

            // Move global fields from root to fields_data
            foreach ($globalFields as $field) {
                if (isset($data[$field]) && !isset($fieldsData[$field])) {
                    $fieldsData[$field] = $data[$field];
                    unset($data[$field]);
                }
            }

            $data['fields_data'] = $fieldsData;
            $block['data'] = $data;

            return $block;
        })->toArray();

        return Inertia::render('VisualBuilder', [
            'page' => $page,
            'content' => $normalizedContent,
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

    public function showPost(\App\Models\Post $post)
    {
        $availableComponents = Component::all()->map(function ($component) {
            // Component-specific fields
            $schema = $component->fields_definition ?? [];

            // Add global fields for styling
            $globalFields = [
                ['type' => 'divider', 'label' => 'Stylizacja i układ'],
                ['name' => 'is_container', 'type' => 'toggle', 'label' => 'Kontener', 'helperText' => 'Opakuj zawartość w kontener'],
                ['name' => 'maxWidth', 'type' => 'text', 'label' => 'Maks. szerokość', 'placeholder' => 'np. 1200px'],
                ['name' => 'text_color', 'type' => 'color', 'label' => 'Kolor tekstu'],
                ['name' => 'background_color', 'type' => 'color', 'label' => 'Kolor tła'],
                ['name' => 'background_image', 'type' => 'image', 'label' => 'Zdjęcie tła'],
                ['name' => 'borderRadius', 'type' => 'text', 'label' => 'Zaokrąglenie rogów', 'placeholder' => 'np. 8px'],
                ['name' => 'shadow', 'type' => 'select', 'label' => 'Cień', 'options' => [
                    ['value' => '', 'label' => 'Brak'],
                    ['value' => 'shadow-sm', 'label' => 'Mały'],
                    ['value' => 'shadow-md', 'label' => 'Średni'],
                    ['value' => 'shadow-lg', 'label' => 'Duży'],
                    ['value' => 'shadow-xl', 'label' => 'Bardzo duży'],
                ]],
                ['type' => 'divider', 'label' => 'Odstępy'],
                ['name' => 'paddingTop', 'type' => 'text', 'label' => 'Padding góra', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingRight', 'type' => 'text', 'label' => 'Padding prawo', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingBottom', 'type' => 'text', 'label' => 'Padding dół', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingLeft', 'type' => 'text', 'label' => 'Padding lewo', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginTop', 'type' => 'text', 'label' => 'Margines góra', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginRight', 'type' => 'text', 'label' => 'Margines prawo', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginBottom', 'type' => 'text', 'label' => 'Margines dół', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginLeft', 'type' => 'text', 'label' => 'Margines lewo', 'placeholder' => 'np. 2rem'],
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

        // Normalize content structure - move global styling fields into fields_data
        $normalizedContent = collect($post->content)->map(function ($block) {
            $data = $block['data'] ?? [];
            $fieldsData = $data['fields_data'] ?? [];

            // Global styling field names
            $globalFields = [
                'is_container',
                'maxWidth',
                'text_color',
                'background_color',
                'background_image',
                'borderRadius',
                'shadow',
                'paddingTop',
                'paddingRight',
                'paddingBottom',
                'paddingLeft',
                'marginTop',
                'marginRight',
                'marginBottom',
                'marginLeft'
            ];

            // Move global fields from root to fields_data
            foreach ($globalFields as $field) {
                if (isset($data[$field]) && !isset($fieldsData[$field])) {
                    $fieldsData[$field] = $data[$field];
                    unset($data[$field]);
                }
            }

            $data['fields_data'] = $fieldsData;
            $block['data'] = $data;

            return $block;
        })->toArray();

        return Inertia::render('VisualBuilder', [
            'page' => $post,
            'content' => $normalizedContent,
            'availableComponents' => $availableComponents,
        ]);
    }

    public function updatePost(Request $request, \App\Models\Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        $post->update([
            'content' => $validated['content'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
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

    public function showShopPage($id)
    {
        $shopPage = \App\Models\ShopPage::findOrFail($id);

        $availableComponents = Component::all()->map(function ($component) {
            $schema = $component->fields_definition ?? [];

            $globalFields = [
                ['type' => 'divider', 'label' => 'Stylizacja i układ'],
                ['name' => 'is_container', 'type' => 'toggle', 'label' => 'Kontener', 'helperText' => 'Opakuj zawartość w kontener'],
                ['name' => 'maxWidth', 'type' => 'text', 'label' => 'Maks. szerokość', 'placeholder' => 'np. 1200px'],
                ['name' => 'text_color', 'type' => 'color', 'label' => 'Kolor tekstu'],
                ['name' => 'background_color', 'type' => 'color', 'label' => 'Kolor tła'],
                ['name' => 'background_image', 'type' => 'image', 'label' => 'Zdjęcie tła'],
                ['name' => 'borderRadius', 'type' => 'text', 'label' => 'Zaokrąglenie rogów', 'placeholder' => 'np. 8px'],
                ['name' => 'shadow', 'type' => 'select', 'label' => 'Cień', 'options' => [
                    ['value' => '', 'label' => 'Brak'],
                    ['value' => 'shadow-sm', 'label' => 'Mały'],
                    ['value' => 'shadow-md', 'label' => 'Średni'],
                    ['value' => 'shadow-lg', 'label' => 'Duży'],
                    ['value' => 'shadow-xl', 'label' => 'Bardzo duży'],
                ]],
                ['type' => 'divider', 'label' => 'Odstępy'],
                ['name' => 'paddingTop', 'type' => 'text', 'label' => 'Padding góra', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingRight', 'type' => 'text', 'label' => 'Padding prawo', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingBottom', 'type' => 'text', 'label' => 'Padding dół', 'placeholder' => 'np. 2rem'],
                ['name' => 'paddingLeft', 'type' => 'text', 'label' => 'Padding lewo', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginTop', 'type' => 'text', 'label' => 'Margines góra', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginRight', 'type' => 'text', 'label' => 'Margines prawo', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginBottom', 'type' => 'text', 'label' => 'Margines dół', 'placeholder' => 'np. 2rem'],
                ['name' => 'marginLeft', 'type' => 'text', 'label' => 'Margines lewo', 'placeholder' => 'np. 2rem'],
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

        // Normalize shop page content to match expected structure
        $content = $shopPage->content ?? [];

        // Convert shop page content format to visual builder format
        $normalizedContent = collect($content)->map(function ($block) {
            // Shop pages store content as: {id, type, data}
            // Visual builder expects: {type: 'component', data: {component_id, component_name, fields_data, uuid}}

            $componentName = $block['type'] ?? 'Unknown';
            $component = Component::where('component_name', $componentName)->first();

            return [
                'type' => 'component',
                'data' => [
                    'component_id' => $component?->id,
                    'component_name' => $componentName,
                    'display_name' => $component?->name ?? $componentName,
                    'fields_data' => $block['data'] ?? [],
                    'uuid' => $block['id'] ?? uniqid(),
                ]
            ];
        })->toArray();

        return Inertia::render('VisualBuilder', [
            'page' => $shopPage,
            'content' => $normalizedContent,
            'availableComponents' => $availableComponents,
        ]);
    }

    public function updateShopPage(Request $request, $id)
    {
        $shopPage = \App\Models\ShopPage::findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        // Convert visual builder format back to shop page format
        $content = collect($validated['content'])->map(function ($block) {
            // Visual builder sends: {type: 'component', data: {component_name, fields_data, uuid}}
            // Shop page needs: {id, type, data}

            $componentName = $block['data']['component_name'] ?? 'Unknown';
            $fieldsData = $block['data']['fields_data'] ?? [];
            $uuid = $block['data']['uuid'] ?? uniqid();

            return [
                'id' => $uuid,
                'type' => $componentName,
                'data' => $fieldsData,
            ];
        })->toArray();

        $shopPage->update([
            'content' => $content,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Strona sklepu zaktualizowana',
        ]);
    }
}
