<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use tbQuar\Facades\Quar;

class QrCodeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function generateQr($text, $style = 'dot', $eye = 'rounded', $size = 200, $footer = null)
    {
        $qr = Quar::format('png')
            ->eye($eye)
            ->style($style)
            ->merge(public_path(setting('logo')), 0.2, 'VERTICAL')
            ->margin(1)
            ->size($size)
            // ->withText($footer ?? '')
            // ->configureText(function ($text) {
            //     $text->setFontSize(10);
            // })
            ->backgroundColor(255, 255, 255)
            ->generate($text);

        return $qr;
    }

    public static function generateWhatsappQr($menu, $text, $style = 'dot', $eye = 'rounded', $size = 200)
    {
        $textPrefix = "https://wa.me/{$menu->tenant->whatsapp_number}?text=";
        $text = $textPrefix.$text;

        $qr = Quar::format('png')
            ->eye($eye)
            ->style($style)
            ->merge(public_path(setting('logo')), 0.2, 'HORIZONTAL')
            ->margin(1)
            ->size($size)
            ->withText($menu->name.' - '.$menu->tenant->name)
            ->configureText(function ($text) {
                $text->setFontSize(10);
            })
            ->backgroundColor(255, 255, 255)
            ->generate($text);

        return $qr;
    }

    public static function saveResult($file, $filename)
    {
        $path = public_path('storage/qr');
        if (! is_dir($path)) {
            mkdir($path, 0755, true);
        }

        if (! Storage::exists("qr/{$filename}.webp")) {
            $manager = new ImageManager(new Driver);

            $image = $manager->read(base64_encode($file));
            $image
                ->toWebp(90)
                ->save(storage_path("app/public/qr/{$filename}.webp"));
        }

        return asset("storage/qr/{$filename}.webp");
    }

    public static function generateQrAndSave(string $text, $style = 'dot', $eye = 'rounded', $size = 200, ?string $filename = null)
    {
        $qr = self::generateQr($text, $style, $eye, $size);

        $filename = md5($text.'-'.$size);

        return self::saveResult($qr, $filename);
    }
}
