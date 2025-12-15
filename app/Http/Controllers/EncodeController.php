<?php

namespace App\Http\Controllers;

use App\Helper\EncodedHelper;
use App\Helper\MailOTPHelper;

class EncodeController extends Controller
{
    public function isVaild()
    {
        $enCoded = EncodedHelper::encodeSecretByAES(env("TOTP_SK_TEST"));
        $isSame = EncodedHelper::decodeSecretByAES($enCoded) === env("TOTP_SK_TEST");

        $data = [
            "encoded" => $enCoded,
            "oringinal" => env("TOTP_SK_TEST"),
            "decoded" => EncodedHelper::decodeSecretByAES($enCoded),
            "is compare" => $isSame ? "Same ✅✅✅" : "Not same ❌❌❌"
        ];

        return self::returnResponse($data, "Encode is working 🍾🍾🍾");
    }

    public function testOTPMailHash()
    {
        $otp = MailOTPHelper::generateOTPCode(6);
        $hashedOtp = MailOTPHelper::hashMailOTPCode($otp);
        $data = [
            "otp" => $otp,
            "hashedOtp" => $hashedOtp,
            "is valid" => MailOTPHelper::verifyMailOTPCode($otp, $hashedOtp, 5, now())
        ];
        return self::returnResponse($data, "OTP Mail Hash is working 🍾🍾🍾");
    }

    public function testMailOTPVerifyExample()
    {
        $otp = env("Mail_OTP_Plain");
        $hashedOtp = env("Mail_OTP_Hash");
        $data = [
            "otp" => $otp,
            "hashedOtp" => $hashedOtp,
            "is valid" => MailOTPHelper::verifyMailOTPCode($otp, $hashedOtp, 5, now())
        ];
        return self::returnResponse($data, "OTP Mail Verify is working 🍾🍾🍾");
    }
}
