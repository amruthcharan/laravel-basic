<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ApiKeyController extends Controller
{
    public function index()
    {
        $apiKeys = auth()->user()->apiKeys()->latest()->get();
        return view('api-keys.index', compact('apiKeys'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $key = Str::random(40);

        auth()->user()->apiKeys()->create([
            'name' => $request->name,
            'key' => $key,
        ]);

        return back()->with('status', 'API Key generated successfully! Your key is: ' . $key);
    }

    public function destroy(ApiKey $apiKey)
    {
        if ($apiKey->user_id !== auth()->id()) {
            abort(403);
        }

        $apiKey->delete();

        return back()->with('status', 'API Key deleted.');
    }
}
