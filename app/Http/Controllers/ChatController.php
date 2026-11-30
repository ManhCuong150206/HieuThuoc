<?php

namespace App\Http\Controllers;

use App\Services\AiChatService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use LogicException;
use Throwable;

class ChatController extends Controller
{
    public function __invoke(Request $request, AiChatService $chat): JsonResponse
    {
        $input = $request->isJson() ? $request->json()->all() : $request->request->all();
        $validator = Validator::make(['message' => $input['message'] ?? null], [
            'message' => ['required', 'string', 'max:500'],
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Vui lòng nhập câu hỏi có từ 1 đến 500 ký tự.'], 422);
        }

        try {
            return response()->json(['reply' => $chat->reply($validator->validated()['message'])]);
        } catch (Throwable $exception) {
            $upstreamStatus = $exception instanceof RequestException ? $exception->response->status() : null;

            Log::channel('single')->warning('Health chat request failed.', [
                'error_type' => $exception::class,
                'upstream_status' => $upstreamStatus,
            ]);

            $status = match (true) {
                $upstreamStatus === 429 => 429,
                $exception instanceof ConnectionException, $upstreamStatus === 504 => 504,
                $exception instanceof LogicException => 503,
                default => 502,
            };

            return response()->json(['message' => 'Hệ thống đang bận, vui lòng thử lại sau.'], $status);
        }
    }
}
