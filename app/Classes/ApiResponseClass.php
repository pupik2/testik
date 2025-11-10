<?php

namespace App\Classes;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

class ApiResponseClass
{
    public static function rollback($e, $message = "Что то пошло не так, процесс не выполнен")
    {
        DB::rollBack();
        self::throw($e, $message);
    }

    public static function throw($e, $message = "Что то пошло не так, процесс не выполнен")
    {
        Log::info($e);
        throw new HttpResponseException(response()->json(["message" => $message], 500));
    }

    public static function sendResponse($result, $status, $message, $code = 200)
    {
        $response = [
            'success' => $status,
            'data' => $result
        ];
        if (!empty($message)) {
            $response['message'] = $message;
        }
        return response()->json($response, $code);
    }
}
