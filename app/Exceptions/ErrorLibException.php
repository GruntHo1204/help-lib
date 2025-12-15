<?php

namespace App\Exceptions;

use Exception;

class ErrorLibException extends Exception
{
    protected $code;
    protected $message;

    public function __construct($code = 500, $message = "Library Error nói chung là bị c lồn gì đó rồi! 🤦‍♂️🤦‍♂️🤷‍♂️🤷‍♂️")
    {
        parent::__construct($message, $code);
        $this->code = $code;
        $this->message = $message;
    }

    public function render()
    {
        return response()->json([
            'status' => $this->code,
            'message' => $this->message,
        ], $this->code);
    }
}
