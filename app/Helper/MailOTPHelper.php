<?php

namespace App\Helper;

use App\DTO\Mail\extend\DTOMailOtp;
use App\Exceptions\FailOtpException;
use DateTimeInterface;

class MailOTPHelper
{
    public static function generateOTPCode(int $length = 6): string
    {
        $otp =  '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= rand(0, 9);
        }

        if (strlen($otp) !== $length) {
            throw new FailOtpException(500, "Failed to generate OTP code!! The OTP code is too short or too long 🤦‍♂️🤦‍♂️🤷‍♂️🤷‍♂️");
        }

        return $otp;
    }

    public static function hashMailOTPCode(string $otpCode): string
    {
        return EncodedHelper::HashBcrypt($otpCode, 5);
    }

    public static function verifyMailOTPCode(string $inputOtp, string $hashedOtp, int $timeExpireByMin = 5, DateTimeInterface $timeCreated): bool
    {
        if ((time() - $timeCreated->getTimeStamp()) > ($timeExpireByMin * 60)) {
            throw new FailOtpException(408, "OTP code has expired!! ⏰⏰⏰ Please request a new one 🤦‍♂️🤦‍♂🤷‍♂️🤷‍♂️🤣🤣🤪🤪");
        }

        if (!EncodedHelper::verifyHashBcrypt($inputOtp, $hashedOtp)) {
            throw new FailOtpException(401, "OTP code is incorrect!! Please try again! 🔐🔐🔐");
        }

        return true;
    }

    public static function sendMailWithOTPCode(DTOMailOtp $data, string $mailableClass): bool
    {
        return MailHelper::sendMail($data, $mailableClass, 'queue');
    }
}
