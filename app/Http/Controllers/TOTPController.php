<?php

namespace App\Http\Controllers;

use App\Exceptions\FailOtpException;
use App\Helper\EncodedHelper;
use Illuminate\Http\Request;
use \App\Helper\TOTPHelper as TOTPHelper;

class TOTPController extends Controller
{
    public function getQRCodeUrl()
    {
        $sk = TOTPHelper::generateSecretKey();
        $qrCodeUrl = TOTPHelper::getQRCodeTOTP("My Sida App", "gruntmad@gmail.sida", $sk);
        return self::returnResponse(['qr_code' => $qrCodeUrl, "secret_key" => $sk], "QR Code URL generated successfully 🤡");
    }

    public function validateTOTP(Request $req)
    {
        $secretKeyTest = EncodedHelper::encodeSecretByAES(env("TOTP_SK_TEST")); // Thay thế bằng secret key thực tế được lưu trữ cho người dùng, ảnh qr code để test được lưu trong folder public
        $isValid = TOTPHelper::verifyTOTPCode(EncodedHelper::decodeSecretByAES($secretKeyTest), $req->otp);
        if (!$isValid) throw new FailOtpException();
        return self::returnResponse([], "TOTP Code is valid 🍾🍾🍾");
    }
}
