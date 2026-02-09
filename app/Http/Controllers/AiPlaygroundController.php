<?php

namespace App\Http\Controllers;

use App\Ai\Agents\SimpleChatAgent;
use Illuminate\Http\Request;

class AiPlaygroundController extends Controller
{
    // 👇 NEW: this handles GET /ai
    public function index()
    {
        return view('ai.chat', [
            'question' => null,
            'answer'   => null,
        ]);
    }

    // 👇 Already there: handles POST /ai/ask
    public function ask(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:500',
        ]);

        $question = $data['question'];

        $agent = new SimpleChatAgent();

        $response = $agent->prompt($question); 
        $answer = (string) $response;

        return view('ai.chat', [
            'question' => $question,
            'answer'   => $answer,
        ]);
    }
}
