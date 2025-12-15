<?php

namespace App\Helper;

class ResponeHelper
{
    public static function returnResponseDebug($details = [], $message = "Success", $code = 200)
    {
        return response()->json([
            'status' => $code,
            'message' => $message,
            'details' => $details,
        ], $code);
    }

    //this function is same as Controller::returnResponse, only use for api response, if you dont want use by extend Controller, you can use this function
    public static function returnResponse($data = [], $message = "Success", $code = 200)
    {
        return response()->json([
            'status' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}
