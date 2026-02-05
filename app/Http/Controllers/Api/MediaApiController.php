<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
                    // PREFER storage URL over Spatie's getUrl() since we store files directly
                    $storageUrl = $this->storageUrlForMedia($media);

                    if ($isImage && $media->hasGeneratedConversion('thumbnail')) {
                        $thumbnailUrl = $media->getUrl('thumbnail');
                    } else {
                        $thumbnailUrl = $storageUrl;
                    }

                    if ($isImage && $media->hasGeneratedConversion('preview')) {
                        $previewUrl = $media->getUrl('preview');
                    } else {
                        $previewUrl = $storageUrl;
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
                // PREFER storage URL over Spatie's getUrl() since we store files directly
                $url = $this->storageUrlForMedia($media);

                if ($isImage) {
                    if ($media->hasGeneratedConversion('thumbnail')) {
                        $thumbnailUrl = $media->getUrl('thumbnail');
                    } else {
                        $thumbnailUrl = $url;
                    }

                    if ($media->hasGeneratedConversion('preview')) {
                        $previewUrl = $media->getUrl('preview');
                    } else {
                        $previewUrl = $url;
                    }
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

    /**
     * Build a public storage URL for the given media record.
     */
    private function storageUrlForMedia(Media $media): ?string
    {
        if (! $media->disk) {
            return null;
        }

        $fileName = $media->file_name ?? '';

        // If file_name looks like a path (contains a slash), use it directly.
        $possiblePaths = [];
        if (str_contains($fileName, '/')) {
            $possiblePaths[] = $fileName;
        } else {
            // Common locations we store uploads in
            $possiblePaths[] = 'media/' . $fileName;
            $possiblePaths[] = $fileName;
        }

        foreach ($possiblePaths as $path) {
            if (Storage::disk($media->disk)->exists($path)) {
                return Storage::disk($media->disk)->url($path);
            }
        }

        // As a last resort try Spatie's path generation (may throw)
        try {
            return $media->getUrl();
        } catch (\Throwable) {
            return null;
        }
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB
                'mimes:jpeg,png,jpg,gif,svg,webp,pdf,doc,docx,xls,xlsx,txt,mp4'
            ],
        ]);

        $file = $request->file('file');
        $diskName = 'public';

        $fileName = $file->getClientOriginalName();
        $name = pathinfo($fileName, PATHINFO_FILENAME);

        $path = $file->store('media', $diskName);

        $media = new Media();
        $media->collection_name = 'default'; // Wymagane
        $media->name = $name;
        $media->file_name = $path;  // Store full relative path for correct URL reconstruction
        $media->mime_type = $file->getMimeType();
        $media->size = $file->getSize();
        $media->disk = $diskName;
        $media->manipulations = [];
        $media->custom_properties = [];
        $media->generated_conversions = [];
        $media->responsive_images = [];

        if (\Illuminate\Support\Facades\Schema::hasColumn('media', 'model_type')) {
            $media->model_type = 'App\Models\User';
            $media->model_id = auth()->id() ?? 1;
        }

        $media->save();

        $isImage = str_starts_with($media->mime_type, 'image/');
        $url = Storage::disk($diskName)->url($path);

        // Format size
        $size = $media->size ?? 0;
        if ($size >= 1048576) {
            $sizeFormatted = number_format($size / 1048576, 2) . ' MB';
        } elseif ($size >= 1024) {
            $sizeFormatted = number_format($size / 1024, 2) . ' KB';
        } else {
            $sizeFormatted = $size . ' B';
        }

        return response()->json([
            'id' => $media->id,
            'name' => $media->name,
            'file_name' => $media->file_name,
            'mime_type' => $media->mime_type,
            'size' => $media->size,
            'size_formatted' => $sizeFormatted,
            'is_image' => $isImage,
            'thumbnail_url' => $url,
            'preview_url' => $url,
            'url' => $url,
            'alt' => '',
            'title' => '',
            'created_at' => $media->created_at->toIso8601String(),
        ]);
    }
}
