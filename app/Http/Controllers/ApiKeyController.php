<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        $apiKeys = $request->user()->apiKeys()->orderBy('created_at', 'DESC')->get();

        return Inertia::render('ApiKeys/Index', [
            'apiKeys' => $apiKeys,
        ]);
    }

    public function create()
    {
        return Inertia::render('ApiKeys/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->apiKeys()->create([
            'uuid' => 'key-' . Str::uuid(),
            'name' => $request->name,
            'key' => Str::random(40),
        ]);

        return redirect()->route('api-keys.index');
    }

    public function edit(Request $request, ApiKey $apiKey)
    {
        $this->authorizeOwner($request, $apiKey);

        return Inertia::render('ApiKeys/Edit', [
            'apiKey' => $apiKey,
        ]);
    }

    public function update(Request $request, ApiKey $apiKey)
    {
        $this->authorizeOwner($request, $apiKey);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $apiKey->name = $request->name;
        $apiKey->save();

        return redirect()->route('api-keys.index');
    }

    public function destroy(Request $request, ApiKey $apiKey)
    {
        $this->authorizeOwner($request, $apiKey);

        $apiKey->delete();

        return redirect()->back();
    }

    private function authorizeOwner(Request $request, ApiKey $apiKey): void
    {
        abort_unless((int) $apiKey->user_id === (int) $request->user()->id, 403);
    }
}