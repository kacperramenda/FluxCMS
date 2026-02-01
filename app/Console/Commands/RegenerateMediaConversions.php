<?php

namespace App\Console\Commands;

use App\Models\Media;
use Illuminate\Console\Command;

class RegenerateMediaConversions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'media:regenerate-conversions {--media-id= : Regenerate conversions for a specific media ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenerate optimized conversions for all media files or a specific one';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $mediaId = $this->option('media-id');

        if ($mediaId) {
            $media = Media::find($mediaId);
            
            if (!$media) {
                $this->error("Media with ID {$mediaId} not found.");
                return self::FAILURE;
            }

            $this->info("Regenerating conversions for media ID {$mediaId}...");
            $this->regenerateForMedia($media);
            $this->info('Done!');
            
            return self::SUCCESS;
        }

        // Get all media items
        $mediaItems = Media::whereNotNull('disk')->get();
        $total = $mediaItems->count();

        if ($total === 0) {
            $this->info('No media files found.');
            return self::SUCCESS;
        }

        $this->info("Regenerating conversions for {$total} media files...");
        
        $progressBar = $this->output->createProgressBar($total);
        $progressBar->start();

        foreach ($mediaItems as $media) {
            $this->regenerateForMedia($media);
            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();
        $this->info('All media conversions regenerated successfully!');

        return self::SUCCESS;
    }

    /**
     * Regenerate conversions for a single media item.
     */
    protected function regenerateForMedia(Media $media): void
    {
        try {
            // Only regenerate for images
            if ($media->isImage()) {
                $media->clearMediaConversions();
                $media->registerMediaConversions();
            }
        } catch (\Throwable $e) {
            $this->error("Failed to regenerate conversions for media ID {$media->id}: {$e->getMessage()}");
        }
    }
}

