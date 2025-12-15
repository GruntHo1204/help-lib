<?php

namespace App\Helper;

use App\DTO\Mail\DTOCommonMail;
use App\Exceptions\SystemException;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;

class MailHelper
{
    private static function senMailByLater(DTOCommonMail $data, string $mailableClass, float $delayMinute = 0.1): void
    {
        Mail::to($data->getToEmail())->later(
            now()->addMinutes($delayMinute),
            new $mailableClass(...$data->getPayLoad())
        );
    }

    private static function senMailByQueue(DTOCommonMail $data, string $mailableClass): void
    {
        Mail::to($data->getToEmail())->queue(
            new $mailableClass(...$data->getPayLoad())
        );
    }

    private static function sendMailNow(DTOCommonMail $data, string $mailableClass): void
    {
        Mail::to($data->getToEmail())->send(
            new $mailableClass(...$data->getPayLoad())
        );
    }

    public static function sendMail(DTOCommonMail $data, string $mailableClass, string $action): bool
    {
        if (!is_subclass_of($mailableClass, Mailable::class)) {
            throw new SystemException(500, "Invalid mailable class!! 🤖💥🔥🛠️🛠️");
        }

        switch (strtolower($action)) {
            case 'send':
                self::sendMailNow($data, $mailableClass);
                break;
            case 'queue':
                self::senMailByQueue($data, $mailableClass);
                break;
            case 'later':
                self::senMailByLater($data, $mailableClass);
                break;
            default:
                self::sendMailNow($data, $mailableClass);
                break;
        }

        return true;
    }
}
