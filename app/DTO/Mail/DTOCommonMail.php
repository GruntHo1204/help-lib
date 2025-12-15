<?php

namespace App\DTO\Mail;

abstract class DTOCommonMail
{
    private string $toEmail;
    private array $details = [];

    protected function __construct(string $toEmail, array $details = [])
    {
        $this->toEmail = $toEmail;
        $this->details = $details;
    }

    public function getToEmail()
    {
        return $this->toEmail;
    }

    public function getDetails()
    {
        return $this->details;
    }

    abstract public function getPayLoad(): array;
}
