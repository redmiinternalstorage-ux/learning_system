<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Server Error — Learning Curve</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>body{font-family:monospace;}</style>
</head>
<body class="bg-slate-900 text-white min-h-screen p-6">
<div class="max-w-4xl mx-auto">
    <div class="mb-6 p-4 rounded-xl bg-rose-500/20 border border-rose-500/30">
        <h1 class="text-3xl font-black text-rose-400 mb-1">500 — Server Error</h1>
        <p class="text-slate-300 text-sm">Debug mode is ON — showing full error details</p>
    </div>

    @if(config('app.debug') && isset($exception))
    <div class="mb-4 p-5 rounded-xl bg-slate-800 border border-rose-500/40">
        <p class="text-rose-300 font-black text-lg mb-2">{{ get_class($exception) }}</p>
        <p class="text-yellow-300 text-base mb-4">{{ $exception->getMessage() }}</p>
        <p class="text-slate-400 text-sm">
            <span class="text-slate-300">File:</span> {{ $exception->getFile() }}
            &nbsp;&nbsp;<span class="text-slate-300">Line:</span> {{ $exception->getLine() }}
        </p>
    </div>

    <div class="p-4 rounded-xl bg-slate-800 border border-slate-700 overflow-x-auto">
        <p class="text-slate-400 text-xs font-black uppercase tracking-widest mb-3">Stack Trace</p>
        <pre class="text-green-300 text-xs leading-relaxed whitespace-pre-wrap">{{ $exception->getTraceAsString() }}</pre>
    </div>
    @else
    <div class="p-5 rounded-xl bg-slate-800 border border-slate-700 text-center">
        <p class="text-slate-400 text-sm mb-4">The server encountered an error. Check Render logs for details.</p>
        <div class="flex gap-3 justify-center">
            <a href="javascript:history.back()" class="px-5 py-2.5 rounded-xl bg-slate-700 hover:bg-slate-600 text-sm font-bold transition">← Go Back</a>
            <a href="/" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-sm font-bold transition">🏠 Home</a>
        </div>
    </div>
    @endif
</div>
</body>
</html>
