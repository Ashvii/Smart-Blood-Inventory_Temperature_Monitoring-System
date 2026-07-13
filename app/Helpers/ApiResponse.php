<?php

if (! function_exists('api_success')) {
    /**
     * Standard success API envelope.
     */
    function api_success(mixed $data = null, string $message = 'Success', int $status = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }
}

if (! function_exists('api_error')) {
    /**
     * Standard error API envelope.
     */
    function api_error(string $message = 'Error', int $status = 400, mixed $errors = null): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
