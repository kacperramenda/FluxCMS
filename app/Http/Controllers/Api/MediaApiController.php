<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaApiController extends Controller
{
    /**
     * Get media items for the MediaPicker component.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->input('search', '');
        $filterType = $request->input('filter', 'all');
        $acceptedTypes = $request->input('accepted_types');
        $limit = min((int) $request->input('limit', 50), 100);

        // Parse accepted types if provided
        $acceptedTypesArray = null;
        if ($acceptedTypes && $acceptedTypes !== 'null') {
            $acceptedTypesArray = json_decode($acceptedTypes, true);
        }

        $query = Media::query()
            ->whereNotNull('disk')
            ->orderBy('created_at', 'desc');

        // Filter by accepted file types
        if (is_array($acceptedTypesArray) && count($acceptedTypesArray) > 0) {
            $query->where(function ($q) use ($acceptedTypesArray): void {
                foreach ($acceptedTypesArray as $type) {
                    if (str_ends_with($type, '/*')) {
                        $prefix = str_replace('/*', '', $type);
                        $q->orWhere('mime_type', 'like', $prefix . '/%');
                    } else {
                        $q->orWhere('mime_type', $type);
                    }
                }
            });
        }

        // Apply search filter
        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('file_name', 'like', '%' . $search . '%');
            });
        }

        // Apply type filter
        if ($filterType !== 'all') {
            $query->where(function ($q) use ($filterType): void {
                match ($filterType) {
                    'images' => $q->where('mime_type', 'like', 'image/%'),
                    'documents' => $q->whereIn('mime_type', [
                        'application/pdf',
                        'application/msword',
                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        'application/vnd.ms-excel',
                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'text/plain',
                    ]),
                    'videos' => $q->where('mime_type', 'like', 'video/%'),
                    default => null,
                };
            });
        }

        $mediaItems = $query->limit($limit)->get();

        $items = $mediaItems->map(function (Media $media): array {
            $isImage = str_starts_with($media->mime_type ?? '', 'image/');
            $thumbnailUrl = null;
            $previewUrl = null;

            try {
                if ($media->disk) {
                    if ($isImage) {
                        $thumbnailUrl = $media->hasGeneratedConversion('thumbnail')
                            ? $media->getUrl('thumbnail')
                            : $media->getUrl();

                        $previewUrl = $media->hasGeneratedConversion('preview')
                            ? $media->getUrl('preview')
                            : $media->getUrl();
                    } else {
                        $previewUrl = $media->getUrl();
                    }
                }
            } catch (\Throwable) {
                // Ignore URL generation errors
            }

            // Format size
            $size = $media->size ?? 0;
            if ($size >= 1048576) {
                $sizeFormatted = number_format($size / 1048576, 2) . ' MB';
            } elseif ($size >= 1024) {
                $sizeFormatted = number_format($size / 1024, 2) . ' KB';
            } else {
                $sizeFormatted = $size . ' B';
            }

            return [
                'id' => $media->id,
                'name' => $media->name,
                'file_name' => $media->file_name,
                'mime_type' => $media->mime_type,
                'size' => $media->size,
                'size_formatted' => $sizeFormatted,
                'is_image' => $isImage,
                'thumbnail_url' => $thumbnailUrl,
                'preview_url' => $previewUrl,
                'alt' => $media->getCustomProperty('alt', ''),
                'title' => $media->getCustomProperty('title', ''),
                'created_at' => $media->created_at?->toIso8601String(),
            ];
        });

        return response()->json([
            'items' => $items,
            'total' => $mediaItems->count(),
        ]);
    }

    /**
     * Get a single media item by ID.
     */
    public function show(int $id): JsonResponse
    {
        $media = Media::find($id);

        if ($media === null) {
            return response()->json(['error' => 'Media not found'], 404);
        }

        $isImage = str_starts_with($media->mime_type ?? '', 'image/');
        $thumbnailUrl = null;
        $previewUrl = null;
        $url = null;

        try {
            if ($media->disk) {
                $url = $media->getUrl();

                if ($isImage) {
                    $thumbnailUrl = $media->hasGeneratedConversion('thumbnail')
                        ? $media->getUrl('thumbnail')
                        : $url;

                    $previewUrl = $media->hasGeneratedConversion('preview')
                        ? $media->getUrl('preview')
                        : $url;
                }
            }
        } catch (\Throwable) {
            // Ignore URL generation errors
        }

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'file_name' => $media->file_name,
            'mime_type' => $media->mime_type,
            'size' => $media->size,
            'is_image' => $isImage,
            'url' => $url,
            'thumbnail_url' => $thumbnailUrl,
            'preview_url' => $previewUrl,
            'alt' => $media->getCustomProperty('alt', ''),
            'title' => $media->getCustomProperty('title', ''),
            'created_at' => $media->created_at?->toIso8601String(),
        ]);
    }
}
