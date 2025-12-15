<?php

namespace App\Helper;

use App\Exceptions\ErrorLibException;
use App\Helper\ResponeHelper;

class DebuggerHelper
{
    public static function generateQrCodeForDebugLib(string $query = "", string $action,  $message = "lỗi lib rồi!")
    {
        switch ($action) {
            case "ChatGPT":
                return ResponeHelper::returnResponseDebug([
                    'source' => 'ChatGPT',
                    'prompt'   => 'Ê, ChatGPT, đụ má cái lồn Lib này thường bị sida chỗ nào vậy? ' . $query . "cái này á? mày fix dùm tao cái!",
                ], $message, 500);
            case "GG":
                $baseQR = 'https://www.google.com/search?q=' . urlencode($query);
                $qrCodeUrl = QrCodeHelper::encodeQRToApi($baseQR);

                return ResponeHelper::returnResponseDebug([
                    'source' => 'Google Search',
                    'qr_code_url' => $qrCodeUrl,
                    'search_url' => $baseQR,
                ], $message, 500);

            default:
                throw new ErrorLibException();
        }
    }
}
