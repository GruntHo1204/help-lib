<?php

namespace App\Helper;

use App\Exceptions\VerifyHashException;

class AuthHelper
{
    public static function hashPassword(string $password): string
    {
        return EncodedHelper::HashBcrypt($password);
    }

    public static function verifyPassword(string $inputPassword, string $hashedPassword): bool
    {
        if (!EncodedHelper::verifyHashBcrypt($inputPassword, $hashedPassword)) throw new VerifyHashException(401, "Password is incorrect! Please try again! 🔐🔐🔐");
        return true;
    }

    // Add other authentication-related helper methods as needed
}
