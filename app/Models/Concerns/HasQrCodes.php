<?php

namespace App\Models\Concerns;

use App\Models\QrCode;
use App\Services\QrCodeService;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasQrCodes
{
    public function qrCodes(): MorphMany
    {
        return $this->morphMany(QrCode::class, 'qrable');
    }

    public function primaryQr(): ?QrCode
    {
        return $this->qrCodes()
            ->where('is_primary', true)
            ->latest()
            ->first();
    }

    public function generateQr(
        string $payload,
        bool $primary = true,
        array $options = []
    ): QrCode {
        $hash = md5($payload.'-'.json_encode($options));

        if ($primary) {
            $this->qrCodes()->update(['is_primary' => false]);
        }

        $qrPath = QrCodeService::generateQrAndSave(
            $payload,
            $options['style'] ?? 'dot',
            $options['eye'] ?? 'rounded',
            $options['size'] ?? 200
        );

        $qrPath = str($qrPath)->after('/storage/');
        $qrPath = 'storage/'.$qrPath;

        return $this->qrCodes()->firstOrCreate(
            ['hash' => $hash],
            [
                'payload' => $payload,
                'path' => $qrPath,
                'style' => $options['style'] ?? 'dot',
                'eye' => $options['eye'] ?? 'rounded',
                'size' => $options['size'] ?? 200,
                'is_primary' => $primary,
            ]
        );
    }

    public function setPrimaryQr(QrCode $qr): void
    {
        if (! $this->qrCodes()->where('id', $qr->id)->exists()) {
            throw new \LogicException('QR Code does not belong to this model.');
        }

        $this->qrCodes()->update(['is_primary' => false]);
        $qr->update(['is_primary' => true]);
    }
}
