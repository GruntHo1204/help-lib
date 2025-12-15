<?php

namespace App\Helper;

// composer require pragmarx/google2fa
use PragmaRX\Google2FA\Google2FA;

class TOTPHelper
{

    // private static function getGG2FA()
    // {
    //     // if (!class_exists(Google2FA::class)) {
    //     //     return QrCodeHelper::generateQrCodeQueryGG(
    //     //         'How to fix Google2FA library not working in PHP Laravel?',
    //     //         "Debug Lib"
    //     //     );
    //     // }

    //     return new Google2FA();
    // }

    public static function generateSecretKey(): string
    {
        return (new Google2FA())->generateSecretKey();
    }

    public static function getQRCodeTOTP($companyName = "My Sida App", $userEmail, $secretKey)
    {
        $qrUrl = (new Google2FA())->getQRCodeUrl(
            $companyName,
            $userEmail,
            $secretKey
        );
        return QrCodeHelper::encodeQRToApi($qrUrl);
    }

    public static function verifyTOTPCode($secretKey, $otp, $delta = 0): bool
    {
        return (new Google2FA())->verifyKey($secretKey, $otp, $delta);
    }
}
