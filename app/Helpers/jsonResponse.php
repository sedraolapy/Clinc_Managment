<?php

if (! function_exists('sendResponse')) {
    function sendResponse(string $message, mixed $data = null,int $code = 20)
{
        $response = [
            'success' => in_array($code, [200, 201]),
            'message' => $message,
            'data' => $data,
        ];

        return response()->json($response, $code);
    }
}

if (! function_exists('sendError')) {
    function sendError($message, $code = 400)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => null,
        ], $code);
    }
}
