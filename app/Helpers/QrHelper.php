<?php

use App\Services\QrCodeService;

if (! function_exists('generate_qr')) {
    function generate_qr($text, $style = 'dot', $eye = 'rounded', $size = 200)
    {
        $qr = QrCodeService::generateQr($text, $style, $eye, $size);

        return $qr;
    }
}
