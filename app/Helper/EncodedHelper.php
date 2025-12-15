<?php

namespace App\Helper;

use App\Exceptions\CompareAesException;
use App\Exceptions\VerifyHashException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

class EncodedHelper
{
    public static function encodeSecretByAES(string $secret): string
    {
        return Crypt::encryptString($secret);
    }

    public static function decodeSecretByAES(string $encodedCode): string
    {
        return Crypt::decryptString($encodedCode);
    }

    // config/hashing.php 'driver' => 'bcrypt',
    public static function HashBcrypt(string $baseString, int $costValue = 10): string
    {
        return Hash::make($baseString, [
            'rounds' => $costValue,
        ]);
    }

    public static function verifyHashBcrypt(string $baseString, string $hashedString): bool
    {
        return Hash::check($baseString, $hashedString);
    }
    

    //all functions is only use for testing purpose, you can remove them if you want
    public static function compareAES(string $secret, string $encodedCode): bool
    {
        if (!($secret === self::decodeSecretByAES($encodedCode))) throw new CompareAesException();
        return true;
    }

    public static function testBcrypt(string $baseString, string $hashedString): bool
    {
        if (!self::verifyHashBcrypt($baseString, $hashedString)) throw new VerifyHashException(401, "Hash Bcrypt verification failed!! 🔐🔐🔐");
        return true;
    }
}
