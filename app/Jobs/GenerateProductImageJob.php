<?php

namespace App\Jobs;

use App\Services\ImageService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class GenerateProductImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public $model,
        public string $cacheKey,
        public string $imageCollection
    ) {}

    public function handle()
    {
        try {
            $binary = ImageService::generateThumbnail($this->model->name);

            if ($binary) {
                $webpBinary = ImageService::processToWebp($binary);

                $this->model->addMediaFromStream($webpBinary)
                    ->usingFileName(Str::slug($this->model->name).'.webp')
                    ->toMediaCollection($this->imageCollection);
            }
        } finally {
            cache()->forget($this->cacheKey);
        }
    }

    public function failed(\Throwable $exception)
    {
        cache()->forget($this->cacheKey);
        \Log::error('Job gagal: '.$exception->getMessage());
    }
}
