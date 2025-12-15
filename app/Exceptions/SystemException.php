<?php

namespace App\Exceptions;

use Exception;

class SystemException extends Exception
{
    protected $code;
    protected $message;

    public function __construct($code = 500, $message = "System error unkown!! 🤖💥🔥🛠️🛠️")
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
