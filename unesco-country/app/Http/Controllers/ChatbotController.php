<?php

namespace App\Http\Controllers;

use App\Support\Site;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        abort_unless((bool) data_get(Site::content(), 'chatbot.enabled', false), 404);
        $validated = $request->validate([
            'question' => ['required', 'string', 'min:2', 'max:500'],
        ]);

        return response()->json([
            'result' => Site::answer($validated['question']),
        ]);
    }
}
