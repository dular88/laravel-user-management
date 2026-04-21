<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiResponseMiddleware
{
 
public function handle(Request $request, Closure $next)
{
    $response = $next($request);

    // Skip file/stream responses
    if (
        $response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse ||
        $response instanceof \Symfony\Component\HttpFoundation\StreamedResponse
    ) {
        return $response;
    }

    // Only handle responses with content
    if (!method_exists($response, 'getContent')) {
        return $response;
    }

    $content = $response->getContent();
    $decoded = json_decode($content, true);

    // Skip if not JSON
    if (json_last_error() !== JSON_ERROR_NONE) {
        return $response;
    }

    // ✅ FIX 1: avoid double wrapping (fallback safe)
    if (isset($decoded['status'])) {
        return $response;
    }

    $statusCode = $response->getStatusCode();

    return response()->json([
        'status' => $statusCode >= 200 && $statusCode < 300,

        // ✅ FIX 2: preserve message if exists
        'message' => $decoded['message'] ?? $this->getMessageByStatus($statusCode),

        // ✅ FIX 3: safe data handling
        'data' => $decoded ?? null,

        'meta' => [
            'timestamp' => now(),
            'path' => $request->path()
        ]
    ], $statusCode);
}

   private function getMessageByStatus(int $code): string
{
    switch (true) {
        case ($code >= 200 && $code < 300):
            return 'Success';
        case ($code === 401):
            return 'Unauthorized';
        case ($code === 403):
            return 'Forbidden';
        case ($code === 404):
            return 'Not Found';
        case ($code === 422):
            return 'Validation Error';
        default:
            return 'Error';
    }
}
}