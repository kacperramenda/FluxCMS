<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navigation extends Model
{
    protected $casts = ['items' => 'array'];
    protected $fillable = ['name', 'handle', 'items'];

    protected static function booted()
    {
        static::saving(function ($navigation) {
            // Auto-generate IDs for menu items
            if (isset($navigation->items) && is_array($navigation->items)) {
                // Create mappings BEFORE converting to values
                $keyMapping = [];
                $index = 0;

                foreach ($navigation->items as $key => $item) {
                    $keyMapping[$key] = (string)($index + 1);
                    $index++;
                }

                // Now convert to values for clean array
                $items = array_values($navigation->items);

                // Update IDs and convert parent_id from Filament key to numeric ID
                $navigation->items = collect($items)->map(function ($item, $index) use ($keyMapping) {
                    // Auto-generate ID based on index
                    $item['id'] = (string)($index + 1);

                    // Convert parent_id from Filament UUID key to numeric ID
                    if (isset($item['parent_id']) && $item['parent_id'] !== null) {
                        if (isset($keyMapping[$item['parent_id']])) {
                            // It's a UUID key from Filament, convert to ID
                            $item['parent_id'] = $keyMapping[$item['parent_id']];
                        } elseif (is_numeric($item['parent_id'])) {
                            // Already a numeric value, keep as string
                            $item['parent_id'] = (string)$item['parent_id'];
                        } else {
                            // Invalid value, set to null
                            $item['parent_id'] = null;
                        }
                    }

                    return $item;
                })->toArray();
            }
        });

        static::saved(function () {
            \Illuminate\Support\Facades\Cache::forget('global_menus');
            // Clear all page caches since navigation affects the entire site
            clearCmsCache();
        });

        static::deleted(function () {
            \Illuminate\Support\Facades\Cache::forget('global_menus');
            clearCmsCache();
        });
    }
}
