<?php

namespace App\Exceptions;

use Exception;

class CompareAesException extends Exception
{
    protected $code;
    protected $message;

    public function __construct($code = 401, $message = "So sanhs fail rồi cái đụ má!!! 🤦‍♂️🤦‍♂️🤷‍♂️🤷‍♂️")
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
