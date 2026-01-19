<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Winner;
use Gate;
use Illuminate\Http\Request;

class UserClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::where('user_id', $request->user()->id)
            ->orderByDesc('id')
            ->paginate(20);

        return response()->json(['ok' => true, 'data' => $clients]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'client_username' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'string', 'max:50'],
            'spin_limit_perday' => ['nullable', 'integer', 'min:1', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $client = Client::create([
            'user_id' => $request->user()->id,
            'client_username' => $data['client_username'],
            'client_phone' => $data['client_phone'],
            'spin_limit_perday' => $data['spin_limit_perday'] ?? 1,
            'is_active' => $data['is_active'] ?? true,
        ]);

        return response()->json(['ok' => true, 'client' => $client], 201);
    }

    public function show(Request $request, Client $client)
    {
        Gate::authorize('view', $client);

        return response()->json(['ok' => true, 'client' => $client]);
    }

    public function update(Request $request, Client $client)
    {
        Gate::authorize('update', $client);

        $data = $request->validate([
            'spin_limit_perday' => ['nullable', 'integer', 'min:1', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $client->update($data);

        return response()->json(['ok' => true, 'client' => $client]);
    }

    public function destroy(Request $request, Client $client)
    {
        Gate::authorize('delete', $client);

        $client->delete();

        return response()->json(['ok' => true]);
    }

    public function winners(Request $request, Client $client)
    {
        Gate::authorize('view', $client);

        $winners = Winner::where('client_id', $client->id)
            ->with(['spinEntry:id,title,phone,status'])
            ->orderByDesc('won_at')
            ->paginate(30);

        return response()->json(['ok' => true, 'data' => $winners]);
    }
}
