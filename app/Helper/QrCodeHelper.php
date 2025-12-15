<?php

namespace App\Helper;

use App\Exceptions\ErrorLibException;

// composer require simplesoftwareio/simple-qrcode
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeHelper
{
    public static function generateQrCodeQueryGG(string $query = "", string $type)
    {
        switch ($type) {
            case "Debug Lib":
                return DebuggerHelper::generateQrCodeForDebugLib($query, array_rand(['ChatGPT', 'GG']), "lỗi lib rồi!");
            default:
                throw new ErrorLibException();
        }
    }

    public static function generateQRImg($content, $size = 300, $margin = 10)
    {
        return QrCode::size($size)
            ->margin($margin)
            ->generate($content);
    }

    public static function encodeQRToApi($baseQR)
    {
        return url('/api/qr-code?q=' . urlencode($baseQR));
    }
}
