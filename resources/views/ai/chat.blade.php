<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laravel AI Playground</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Simple Tailwind CDN just for quick styling (optional) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-2xl">
        <h1 class="text-2xl font-bold mb-4 text-slate-800">
            Laravel AI Playground 🤖
        </h1>

        <p class="text-sm text-slate-500 mb-6">
            Ask anything about Laravel or programming. The AI will answer as a friendly tutor.
        </p>

        {{-- Question Form --}}
        <form action="{{ route('ai.ask') }}" method="POST" class="space-y-4">
            @csrf

            <label class="block text-sm font-medium text-slate-700 mb-1">
                Your question
            </label>

            <textarea
                name="question"
                rows="3"
                class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring focus:border-blue-400"
                placeholder="Example: Explain what Eloquent relationships are..."
            >{{ old('question', $question ?? '') }}</textarea>

            @error('question')
                <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                class="mt-2 inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring"
            >
                Ask AI
            </button>
        </form>

        {{-- Answer Section --}}
        @if(!empty($answer))
            <div class="mt-8 border-t pt-4">
                <h2 class="text-sm font-semibold text-slate-700 mb-2">
                    AI Answer:
                </h2>
            <div class="bg-slate-50 border rounded-lg p-4 text-sm text-slate-800 whitespace-pre-wrap">
                    {{ $answer }}
                </div>
            </div>
        @endif
    </div>
</body>
</html>
