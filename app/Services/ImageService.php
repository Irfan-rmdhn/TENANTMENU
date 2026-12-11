<?php

namespace App\Services;

use App\Jobs\GenerateProductImageJob;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageService
{
    const DEFAULT_IMAGE = 'images/no_img.png';

    protected static function getProviderUrl($text, $width, $height)
    {
        $provider = config('services.image_ai.provider', 'placeholders');

        // $prompt = urlencode("Professional food photography of {$text}");
        $prompt = urlencode($text);

        return match ($provider) {
            'pollinations' => "https://image.pollinations.ai/prompt/{$prompt}?width={$width}&height={$height}&nologo=true",
            'placeholders' => "https://placeholders.io/{$width}/{$height}/".urlencode($text),
            default => "https://placeholders.io/{$width}/{$height}/".urlencode($text),
        };
    }

    public static function generateThumbnail(
        string $text,
        int $width = 360,
        int $height = 360
    ): ?string {
        try {
            // $url = sprintf('https://placeholders.io/%d/%d/%s', $width, $height, urlencode($text));
            $url = self::getProviderUrl($text, $width, $height);

            $response = Http::timeout(5)
                ->withOptions(['verify' => false])
                ->get($url);

            return $response->successful() ? $response->body() : null;

        } catch (\Throwable $e) {
            \Log::error('Gagal generate thumbnail: '.$e->getMessage());

            return null;
        }
    }

    public static function processToWebp(string $binary, $quality = 80): string
    {
        $manager = new ImageManager(new Driver);
        $image = $manager->read($binary);

        return (string) $image->toWebp($quality);
    }

    public static function fetchAndStore(
        string $text,
        string $path = 'placeholders',
        int $width = 360,
        int $height = 360,
        int $quality = 80
    ): ?string {
        try {
            $imageBinary = self::generateThumbnail($text, $width, $height);

            $webp = self::processToWebp($imageBinary, $quality);

            $filename = $path.'/'.Str::slug($text).'.webp';

            Storage::disk('public')->put($filename, $webp);

            return $filename;
        } catch (\Throwable $e) {
            \Log::error('ImageService Error: '.$e->getMessage());

            return null;
        }
    }

    public static function providePlaceholder(string $text, Model $model, $imageCollection = 'thumbnail'): string
    {
        try {
            $image = $model->getFirstMediaUrl($imageCollection);

            if (! empty($image)) {
                return $image;
            }

            $binary = self::generateThumbnail($text);

            if ($binary) {
                $webpBinary = self::processToWebp($binary);

                $model->addMediaFromStream($webpBinary)
                    ->usingFileName(Str::slug($text).'.webp')
                    ->toMediaCollection($imageCollection);

                return $model->getFirstMediaUrl($imageCollection);
            }

            $filename = self::fetchAndStore($text);

            $model->addMediaFromDisk($filename)
                ->toMediaCollection($imageCollection);

            return $model->getFirstMediaUrl($imageCollection);
        } catch (\Throwable $e) {
            \Log::warning('Fallback triggered for model '.get_class($model));
        }

        return asset(self::DEFAULT_IMAGE);
    }

    public static function providePlaceholderWithJob(string $text, Model $model, $imageCollection = 'thumbnail'): string
    {
        $image = $model->getFirstMediaUrl($imageCollection);

        if (! empty($image)) {
            return $image;
        }

        $cacheKey = 'generating_image_'.get_class($model).'_'.$model->id;

        if (! cache()->has($cacheKey)) {
            cache()->put($cacheKey, true, now()->addMinutes(30));

            GenerateProductImageJob::dispatch($model, $cacheKey, $imageCollection);
        }

        return asset(self::DEFAULT_IMAGE);
    }
}
