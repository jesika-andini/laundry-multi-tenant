<?php

namespace App\Support;

use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;

class QrisRenderer
{
    public static function dataUri(?string $payload): ?string
    {
        $payload = trim((string) $payload);

        if ($payload === '') {
            return null;
        }

        $qrCode = new QrCode(
            data: $payload,
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 240,
            margin: 8,
        );

        return (new SvgWriter)->write($qrCode)->getDataUri();
    }
}
