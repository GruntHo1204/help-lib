<?php

namespace App\DTO\Mail\extend;

use App\DTO\Mail\DTOCommonMail;

class DTOMailOtp extends DTOCommonMail
{
    private string $otpCode;

    public function __construct(string $toEmail, string $otpCode, array $details = [])
    {
        parent::__construct($toEmail, $details);
        $this->otpCode = $otpCode;
    }

    public function getOtpCode(): string
    {
        return $this->otpCode;
    }

    public function getPayLoad(): array
    {
        return [$this->otpCode, ...$this->getDetails()];
    }
}
