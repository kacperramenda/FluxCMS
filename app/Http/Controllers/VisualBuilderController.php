<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Models\Page;
use App\Models\Component;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VisualBuilderController extends Controller
{
    /**
     * Resolve media IDs to URLs in fields data.
     * Converts integer media IDs to their corresponding URLs for frontend display.
     *
     * @param array $fieldsData The fields data from component
     * @param array $schema The component schema to identify image fields
     * @return array The fields data with resolved media URLs
     */
    protected function resolveMediaUrls(array $fieldsData, array $schema): array
    {
        // Find all image field names from the schema
        $imageFields = collect($schema)
            ->filter(fn($field) => ($field['type'] ?? '') === 'image')
            ->pluck('name')
            ->toArray();

        // Also check common background image field
        $imageFields[] = 'background_image';

        foreach ($imageFields as $fieldName) {
            if (isset($fieldsData[$fieldName])) {
                $value = $fieldsData[$fieldName];

                // Check if it's a numeric media ID
                if (is_numeric($value) && (int) $value > 0) {
                    $media = Media::find((int) $value);
                    if ($media && $media->disk) {
                        try {
                            // Store both the ID and the URL for frontend flexibility
                            $fieldsData[$fieldName . '_id'] = (int) $value;
                            $fieldsData[$fieldName] = $media->hasGeneratedConversion('optimized')
                                ? $media->getUrl('optimized')
                                : $media->getUrl();
                            $fieldsData[$fieldName . '_alt'] = $media->getCustomProperty('alt', '');
                            $fieldsData[$fieldName . '_title'] = $media->getCustomProperty('title', '');
                        } catch (\Throwable) {
                            // Keep original value if URL generation fails
                        }
                    }
                }
            }
        }

        return $fieldsData;
    }

    /**
     * Normalize a block structure for Visual Builder
     *
     * @param array $block The block to normalize
     * @param \Illuminate\Support\Collection $availableComponents Available components
     * @param bool $isTemplateBlock Whether this block comes from a template
     * @return array Normalized block
     */
    protected function normalizeBlock(array $block, $availableComponents, bool $isTemplateBlock = false): array
    {
        $data = $block['data'] ?? [];
        $type = $block['type'] ?? 'component';

        // OLD FORMAT DETECTION: If type is not 'component' or 'custom_code', it's the component name
        if ($type !== 'component' && $type !== 'custom_code' && $type !== 'Unknown') {
            $componentName = $type;
            $component = Component::where('component_name', $componentName)->first();

            $data['component_id'] = $component?->id;
            $data['component_name'] = $componentName;
            $data['display_name'] = $component?->name ?? $componentName;
            $data['uuid'] = $block['id'] ?? uniqid();
            $data['fields_data'] = array_diff_key($data, array_flip(['component_name', 'fields_data', 'component_id', 'display_name', 'uuid']));
            $block['type'] = 'component';
        }

        // Ensure UUID exists for all blocks
        if (!isset($data['uuid'])) {
            $data['uuid'] = $block['id'] ?? uniqid();
        }

        // Mark as template block if needed
        if ($isTemplateBlock) {
            $data['is_template_block'] = true;
        }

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

        // Move global fields from root data to fields_data
        foreach ($globalFields as $field) {
            if (isset($data[$field]) && !isset($fieldsData[$field])) {
                $fieldsData[$field] = $data[$field];
                unset($data[$field]);
            }
        }

        // Resolve media IDs to URLs
        $componentName = $data['component_name'] ?? null;
        $componentSchema = [];
        if ($componentName) {
            $component = $availableComponents->firstWhere('component_name', $componentName);
            $componentSchema = $component['schema'] ?? [];
        }
        $fieldsData = $this->resolveMediaUrls($fieldsData, $componentSchema);

        $data['fields_data'] = $fieldsData;
        $block['data'] = $data;

        return $block;
    }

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
                'folder' => $component->folder ?? 'Własne bloki',
                'is_layout' => $component->is_layout ?? false,
                'icon' => $component->icon,
                'schema' => array_merge($schema, $globalFields),
            ];
        });

        // Merge template components with page content
        $contentToDisplay = [];
        $pageContentBlocks = $page->page_content ?? [];

        if ($page->template_id && $page->template) {
            $templateComponents = $page->template->components ?? [];

            // Find ContentPlaceholder and replace it with page content
            foreach ($templateComponents as $block) {
                $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);

                if ($componentName === 'ContentPlaceholder') {
                    // Insert page content blocks here
                    foreach ($pageContentBlocks as $pageBlock) {
                        $contentToDisplay[] = $this->normalizeBlock($pageBlock, $availableComponents, false);
                    }
                } else {
                    // Add template block as locked
                    $contentToDisplay[] = $this->normalizeBlock($block, $availableComponents, true);
                }
            }
        } else {
            // No template, just show page content
            foreach ($pageContentBlocks as $block) {
                $contentToDisplay[] = $this->normalizeBlock($block, $availableComponents, false);
            }
        }

        return Inertia::render('VisualBuilder', [
            'page' => $page,
            'content' => $contentToDisplay,
            'availableComponents' => $availableComponents,
        ]);
    }

    public function update(Request $request, Page $page)
    {
        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        // Filter out template blocks - only save page content blocks
        $pageContentBlocks = collect($validated['content'])
            ->filter(function ($block) {
                return !($block['data']['is_template_block'] ?? false);
            })
            ->values()
            ->toArray();

        $page->update([
            'page_content' => $pageContentBlocks,
        ]);

        // Clear cache for this specific page
        if ($page->slug) {
            clearCmsCache('pages', $page->slug);
        } else {
            clearCmsCache('pages'); // homepage
        }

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
                'folder' => $component->folder ?? 'Własne bloki',
                'is_layout' => $component->is_layout ?? false,
                'icon' => $component->icon,
                'schema' => array_merge($schema, $globalFields),
            ];
        });

        // Merge template components with page content
        $contentToDisplay = [];
        $pageContentBlocks = $post->page_content ?? [];

        if ($post->template_id && $post->template) {
            $templateComponents = $post->template->components ?? [];

            // Find ContentPlaceholder and replace it with page content
            foreach ($templateComponents as $block) {
                $componentName = $block['data']['component_name'] ?? ($block['type'] ?? null);

                if ($componentName === 'ContentPlaceholder') {
                    // Insert page content blocks here
                    foreach ($pageContentBlocks as $pageBlock) {
                        $contentToDisplay[] = $this->normalizeBlock($pageBlock, $availableComponents, false);
                    }
                } else {
                    // Add template block as locked
                    $contentToDisplay[] = $this->normalizeBlock($block, $availableComponents, true);
                }
            }
        } else {
            // No template, just show page content
            foreach ($pageContentBlocks as $block) {
                $contentToDisplay[] = $this->normalizeBlock($block, $availableComponents, false);
            }
        }

        return Inertia::render('VisualBuilder', [
            'page' => $post,
            'content' => $contentToDisplay,
            'availableComponents' => $availableComponents,
        ]);
    }

    public function updatePost(Request $request, \App\Models\Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        // Filter out template blocks - only save page content blocks
        $pageContentBlocks = collect($validated['content'])
            ->filter(function ($block) {
                return !($block['data']['is_template_block'] ?? false);
            })
            ->values()
            ->toArray();

        $post->update([
            'page_content' => $pageContentBlocks,
        ]);

        // Clear cache for this specific post
        clearCmsCache('posts', $post->slug);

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
                'folder' => $component->folder ?? 'Własne bloki',
                'is_layout' => $component->is_layout ?? false,
                'icon' => $component->icon,
                'schema' => array_merge($schema, $globalFields),
            ];
        });

        // Get template components if shop page has a template
        $templateBlocks = [];
        $contentPlaceholderIndex = -1;

        if ($shopPage->template_id) {
            $template = \App\Models\Template::find($shopPage->template_id);
            if ($template && $template->components) {
                $templateComponents = is_string($template->components)
                    ? json_decode($template->components, true)
                    : $template->components;

                foreach ($templateComponents as $index => $block) {
                    $normalized = $this->normalizeBlock($block, $availableComponents, true);

                    // Check if this is the ContentPlaceholder
                    if (
                        isset($normalized['data']['component_name']) &&
                        $normalized['data']['component_name'] === 'ContentPlaceholder'
                    ) {
                        $contentPlaceholderIndex = $index;
                    } else {
                        $templateBlocks[] = $normalized;
                    }
                }
            }
        }

        // Get shop page content
        $pageContent = $shopPage->page_content ?? [];
        $normalizedPageContent = collect($pageContent)->map(function ($block) use ($availableComponents) {
            return $this->normalizeBlock($block, $availableComponents, false);
        })->toArray();

        // Merge: template blocks + page content at ContentPlaceholder position
        if ($contentPlaceholderIndex >= 0) {
            // Insert page content at the placeholder position
            array_splice($templateBlocks, $contentPlaceholderIndex, 0, $normalizedPageContent);
            $finalContent = $templateBlocks;
        } else {
            // No placeholder or no template - just show page content with template blocks before
            $finalContent = array_merge($templateBlocks, $normalizedPageContent);
        }

        return Inertia::render('VisualBuilder', [
            'page' => $shopPage,
            'content' => $finalContent,
            'availableComponents' => $availableComponents,
        ]);
    }

    public function updateShopPage(Request $request, $id)
    {
        $shopPage = \App\Models\ShopPage::findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        // Filter out template blocks (user can only edit page content)
        $pageContent = collect($validated['content'])
            ->filter(function ($block) {
                return !($block['data']['is_template_block'] ?? false);
            })
            ->map(function ($block) {
                $componentName = $block['data']['component_name'] ?? 'Unknown';
                $fieldsData = $block['data']['fields_data'] ?? [];
                $uuid = $block['data']['uuid'] ?? uniqid();

                return [
                    'id' => $uuid,
                    'type' => $componentName,
                    'data' => $fieldsData,
                ];
            })
            ->values()
            ->toArray();

        $shopPage->update([
            'page_content' => $pageContent,
        ]);

        // Clear cache for this specific shop page
        clearCmsCache('shop_pages', $shopPage->slug);

        return response()->json([
            'success' => true,
            'message' => 'Strona sklepu zaktualizowana',
        ]);
    }

    public function showTemplate(\App\Models\Template $template)
    {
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
                'folder' => $component->folder ?? 'Własne bloki',
                'is_layout' => $component->is_layout ?? false,
                'icon' => $component->icon,
                'schema' => array_merge($schema, $globalFields),
            ];
        });

        $normalizedContent = collect($template->components ?? [])->map(function ($block) use ($availableComponents) {
            $data = $block['data'] ?? [];
            $type = $block['type'] ?? 'component';

            // OLD FORMAT DETECTION: If type is not 'component' or 'custom_code', it's the component name
            // Convert: [type => "Navigation", data => [...]] 
            // To:      [type => "component", data => [component_name => "Navigation", fields_data => [...]]]
            if ($type !== 'component' && $type !== 'custom_code' && $type !== 'Unknown') {
                // Old format: type is the component name
                $componentName = $type;
                $component = Component::where('component_name', $componentName)->first();

                $data['component_id'] = $component?->id;
                $data['component_name'] = $componentName;
                $data['display_name'] = $component?->name ?? $componentName;
                $data['uuid'] = $block['id'] ?? uniqid();
                $data['fields_data'] = array_diff_key($data, array_flip(['component_name', 'fields_data', 'component_id', 'display_name', 'uuid']));
                $block['type'] = 'component';
            }

            // Ensure UUID exists for all blocks
            if (!isset($data['uuid'])) {
                $data['uuid'] = $block['id'] ?? uniqid();
            }

            $fieldsData = $data['fields_data'] ?? [];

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

            foreach ($globalFields as $field) {
                if (isset($data[$field]) && !isset($fieldsData[$field])) {
                    $fieldsData[$field] = $data[$field];
                    unset($data[$field]);
                }
            }

            $componentName = $data['component_name'] ?? null;
            $componentSchema = [];
            if ($componentName) {
                $component = $availableComponents->firstWhere('component_name', $componentName);
                $componentSchema = $component['schema'] ?? [];
            }
            $fieldsData = $this->resolveMediaUrls($fieldsData, $componentSchema);

            $data['fields_data'] = $fieldsData;
            $block['data'] = $data;

            return $block;
        })->toArray();

        return Inertia::render('VisualBuilder', [
            'template' => $template,
            'content' => $normalizedContent,
            'availableComponents' => $availableComponents,
        ]);
    }

    public function updateTemplate(Request $request, \App\Models\Template $template)
    {
        $validated = $request->validate([
            'content' => 'required|array',
        ]);

        // Save content directly in the new format
        // Visual Builder sends: [type: 'component', data: {component_id, component_name, fields_data, uuid}]
        $template->update([
            'components' => $validated['content'],
        ]);

        // Templates affect all pages/posts that use them
        clearCmsCache('templates');

        return response()->json([
            'success' => true,
            'message' => 'Szablon zaktualizowany',
        ]);
    }
}
