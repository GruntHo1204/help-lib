<?php

namespace App\Http\Controllers;

use App\Helper\QrCodeHelper;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected static function returnResponse($data = [], $message = "Success", $code = 200)
    {
        return response()->json([
            'status' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function getQRApi()
    {
        return QrCodeHelper::generateQRImg(request()->get('q', 'default'));
    }
}
