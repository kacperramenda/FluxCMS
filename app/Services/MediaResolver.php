<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use Illuminate\Support\Collection;

class MediaResolver
{
    /**
     * Resolve media IDs to URLs in fields data.
     * Converts integer media IDs to their corresponding URLs for frontend display.
     *
     * @param array $fieldsData The fields data from component
     * @param array $imageFieldNames Array of field names that contain image/media IDs
     * @return array The fields data with resolved media URLs
     */
    public static function resolveMediaUrls(array $fieldsData, array $imageFieldNames = []): array
    {
        // Common image field names to always check
        $commonImageFields = ['image', 'background_image', 'backgroundImage', 'thumbnail', 'photo', 'avatar', 'cover', 'banner', 'logo', 'img'];

        // Combine with provided field names
        $imageFields = array_unique(array_merge($commonImageFields, $imageFieldNames));

        foreach ($imageFields as $fieldName) {
            if (isset($fieldsData[$fieldName])) {
                $value = $fieldsData[$fieldName];

                // Check if it's a numeric media ID
                if (is_numeric($value) && (int) $value > 0) {
                    $media = Media::find((int) $value);
                    if ($media && $media->disk) {
                        try {
                            // Get the URL
                            $url = $media->hasGeneratedConversion('optimized')
                                ? $media->getUrl('optimized')
                                : $media->getStorageUrl();

                            // Convert to relative URL to avoid domain mismatch issues
                            $parsed = parse_url($url);
                            $relativeUrl = ($parsed['path'] ?? '') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');

                            // Store the resolved URL (replacing the ID)
                            $fieldsData[$fieldName] = $relativeUrl;

                            // Store metadata in separate fields
                            $fieldsData[$fieldName . '_id'] = (int) $value;
                            $fieldsData[$fieldName . '_alt'] = $media->getCustomProperty('alt', '');
                            $fieldsData[$fieldName . '_title'] = $media->getCustomProperty('title', '');
                        } catch (\Throwable) {
                            // If URL generation fails, leave the ID as is (frontend fallback)
                        }
                    }
                } elseif (is_string($value) && $value !== '') {
                    // If it's already a string, ensure it has proper prefix
                    if (!str_starts_with($value, 'http') && !str_starts_with($value, '/storage/') && !str_starts_with($value, '/')) {
                        // It's a relative path, convert it to absolute
                        $fieldsData[$fieldName] = '/storage/' . $value;
                    }
                    // Otherwise, it's already a valid URL (http or /storage or /)
                }
            }
        }

        return $fieldsData;
    }

    /**
     * Resolve media URLs in page/post content blocks.
     *
     * @param array|Collection $content The content blocks
     * @param array|null $availableComponents Optional collection of available components for schema lookup
     * @return array The content with resolved media URLs
     */
    public static function resolveContentMediaUrls(array|Collection $content, ?Collection $availableComponents = null): array
    {
        return collect($content)->map(function ($block) use ($availableComponents) {
            $data = $block['data'] ?? [];
            $fieldsData = $data['fields_data'] ?? [];

            // Determine image fields from component schema if available
            $imageFieldNames = [];
            $componentName = $data['component_name'] ?? null;

            if ($componentName && $availableComponents) {
                $component = $availableComponents->firstWhere('component_name', $componentName);
                if ($component && is_array($component)) {
                    $schema = $component['schema'] ?? [];
                    $imageFieldNames = collect($schema)
                        ->filter(fn($field) => ($field['type'] ?? '') === 'image')
                        ->pluck('name')
                        ->toArray();
                }
            }

            // Resolve URLs but DON'T modify the original field values for Filament
            $resolvedFieldsData = self::resolveMediaUrlsForFrontend($fieldsData, $imageFieldNames);

            $data['fields_data'] = $resolvedFieldsData;
            $block['data'] = $data;

            return $block;
        })->toArray();
    }

    /**
     * Resolve media IDs to URLs for frontend display only (keeps IDs intact).
     *
     * @param array $fieldsData The fields data from component
     * @param array $imageFieldNames Array of field names that contain image/media IDs
     * @return array The fields data with resolved media URLs
     */
    protected static function resolveMediaUrlsForFrontend(array $fieldsData, array $imageFieldNames = []): array
    {
        // Common image field names to always check
        $commonImageFields = ['image', 'background_image', 'backgroundImage', 'thumbnail', 'photo', 'avatar', 'cover', 'banner', 'logo', 'img'];

        // Combine with provided field names
        $imageFields = array_unique(array_merge($commonImageFields, $imageFieldNames));

        foreach ($imageFields as $fieldName) {
            if (isset($fieldsData[$fieldName])) {
                $value = $fieldsData[$fieldName];

                // Check if it's a numeric media ID
                if (is_numeric($value) && (int) $value > 0) {
                    $media = Media::find((int) $value);
                    if ($media && $media->disk) {
                        try {
                            // Get the URL
                            $url = $media->hasGeneratedConversion('optimized')
                                ? $media->getUrl('optimized')
                                : $media->getStorageUrl();

                            // For frontend: replace ID with URL
                            // For Filament: keep ID in original field, add URL to _resolved field
                            $fieldsData[$fieldName] = $url;
                            $fieldsData[$fieldName . '_id'] = (int) $value;
                            $fieldsData[$fieldName . '_alt'] = $media->getCustomProperty('alt', '');
                            $fieldsData[$fieldName . '_title'] = $media->getCustomProperty('title', '');
                        } catch (\Throwable) {
                            // If URL generation fails, keep the ID
                        }
                    }
                } elseif (is_string($value) && $value !== '') {
                    // If it's already a string, ensure it has proper prefix
                    if (!str_starts_with($value, 'http') && !str_starts_with($value, '/storage/') && !str_starts_with($value, '/')) {
                        // It's a relative path, convert it to absolute
                        $fieldsData[$fieldName] = '/storage/' . $value;
                    }
                    // Otherwise, it's already a valid URL (http or /storage or /)
                }
            }
        }

        return $fieldsData;
    }

    /**
     * Get the URL for a media item by ID.
     *
     * @param int|null $mediaId The media ID
     * @param string $conversion The conversion to use (thumbnail, preview, optimized, or empty for original)
     * @return string|null The URL or null if not found
     */
    public static function getUrl(?int $mediaId, string $conversion = ''): ?string
    {
        if ($mediaId === null || $mediaId <= 0) {
            return null;
        }

        $media = Media::find($mediaId);

        if ($media === null || ! $media->disk) {
            return null;
        }

        try {
            if ($conversion !== '' && $media->hasGeneratedConversion($conversion)) {
                return $media->getUrl($conversion);
            }
            return $media->getStorageUrl();
        } catch (\Throwable) {
            return null;
        }
    }
}
