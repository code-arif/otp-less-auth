<?php
namespace App\Traits;

use App\Models\User;
use App\Notifications\OtpNotification;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Hash;

trait apiresponse
{
    // Success response
    public function SuccessResponse($data = [], $message, $code = 200, $token = null,$results = null)
    {
        $response = [
            'status' => true,
            'message' => $message,
            'code' => $code,
        ];

        if ($token) {
            $response['token_type'] = 'bearer';
            $response['token'] = $token;
        }

        if (!empty($data)) {
            $response['data'] = $data;
        }

        if (!empty($results)) {
            $response['pagination'] = [
                'total'         => $results->total(),
                'current_page'  => $results->currentPage(),
                'per_page'      => $results->perPage(),
                'last_page'     => $results->lastPage(),
                'from'          => $results->firstItem(),
                'to'            => $results->lastItem(),
            ];
        }

        return response()->json($response, $code);
    }

    // Error response
    public function ErrorResponse($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'status' => false,
            'message' => $error,
            'code' => $code,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

}
