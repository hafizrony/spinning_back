<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\SpinEntry;
use App\Models\Winner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicSpinController extends Controller
{
    private function findActiveUserBySlug(string $slug): User
    {
        $user = User::where('slug', $slug)->where('is_active', true)->first();
        abort_if(!$user, 404, 'User not found or inactive');
        return $user;
    }

    private function findClientOrFail(User $user, string $clientUsername, string $clientPhone): Client
    {
        $client = Client::where('user_id', $user->id)
            ->where('client_username', $clientUsername)
            ->where('client_phone', $clientPhone)
            ->where('is_active', true)
            ->first();

        abort_if(!$client, 404, 'Client not found or inactive');
        return $client;
    }

    private function winnersTodayCount(int $clientId): int
    {
        $start = now()->startOfDay();
        $end = now()->addDay()->startOfDay();

        return Winner::where('client_id', $clientId)
            ->where('won_at', '>=', $start)
            ->where('won_at', '<', $end)
            ->count();
    }

    // ✅ Form link: creates client (or reuses existing)
    // POST /api/public/c/{slug}/form
    public function formUpsertClient(string $slug, Request $request)
    {
        $user = $this->findActiveUserBySlug($slug);

        $data = $request->validate([
            'client_username' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'string', 'max:50'],
            'spin_limit_perday' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        // create or reuse client under this user
        $client = Client::firstOrCreate(
            [
                'user_id' => $user->id,
                'client_username' => $data['client_username'],
                'client_phone' => $data['client_phone'],
            ],
            [
                'spin_limit_perday' => $data['spin_limit_perday'] ?? 1,
                'is_active' => true,
            ]
        );

        // if exists, optionally update limit when provided
        if (isset($data['spin_limit_perday']) && $client->spin_limit_perday !== (int)$data['spin_limit_perday']) {
            $client->spin_limit_perday = (int)$data['spin_limit_perday'];
            $client->save();
        }

        return response()->json([
            'ok' => true,
            'message' => 'Client created/updated successfully',
            'user_slug' => $user->slug,
            'client' => [
                'id' => $client->id,
                'client_username' => $client->client_username,
                'client_phone' => $client->client_phone,
                'spin_limit_perday' => $client->spin_limit_perday,
            ],
            'links' => [
                'spin' => "/c/{$user->slug}/spin",
                'form' => "/c/{$user->slug}/form",
            ],
        ]);
    }

    // ✅ Verify client and return remaining spins today
    // POST /api/public/c/{slug}/spin/auth
    public function spinAuth(string $slug, Request $request)
    {
        $user = $this->findActiveUserBySlug($slug);

        $data = $request->validate([
            'client_username' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'string', 'max:50'],
        ]);

        $client = $this->findClientOrFail($user, $data['client_username'], $data['client_phone']);

        $wonToday = $this->winnersTodayCount($client->id);
        $remaining = max(0, $client->spin_limit_perday - $wonToday);

        return response()->json([
            'ok' => true,
            'client_id' => $client->id,
            'spin_limit_perday' => $client->spin_limit_perday,
            'won_today' => $wonToday,
            'remaining_spins_today' => $remaining,
        ]);
    }

    // ✅ Get active pool (requires username+phone)
    // POST /api/public/c/{slug}/spin/pool
    public function spinPool(string $slug, Request $request)
    {
        $user = $this->findActiveUserBySlug($slug);

        $data = $request->validate([
            'client_username' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'string', 'max:50'],
        ]);

        $client = $this->findClientOrFail($user, $data['client_username'], $data['client_phone']);

        $wonToday = $this->winnersTodayCount($client->id);
        if ($wonToday >= $client->spin_limit_perday) {
            return response()->json([
                'ok' => false,
                'message' => 'Daily spin limit reached',
                'won_today' => $wonToday,
                'spin_limit_perday' => $client->spin_limit_perday,
            ], 429);
        }

        $entries = SpinEntry::where('client_id', $client->id)
            ->where('status', 'active')
            ->orderBy('id', 'desc')
            ->get(['id', 'title', 'phone', 'status']);

        return response()->json([
            'ok' => true,
            'client_id' => $client->id,
            'won_today' => $wonToday,
            'remaining_spins_today' => max(0, $client->spin_limit_perday - $wonToday),
            'entries' => $entries,
        ]);
    }

    // ✅ Confirm winner (MUST save winner every spin)
    // POST /api/public/c/{slug}/spin/confirm
    public function spinConfirmWinner(string $slug, Request $request)
    {
        $user = $this->findActiveUserBySlug($slug);

        $data = $request->validate([
            'client_username' => ['required', 'string', 'max:255'],
            'client_phone' => ['required', 'string', 'max:50'],
            'spin_entry_id' => ['required', 'integer'],
        ]);

        $client = $this->findClientOrFail($user, $data['client_username'], $data['client_phone']);

        $result = DB::transaction(function () use ($client, $data) {
            // Re-check limit inside transaction
            $wonToday = $this->winnersTodayCount($client->id);
            if ($wonToday >= $client->spin_limit_perday) {
                return [
                    'ok' => false,
                    'status' => 429,
                    'message' => 'Daily spin limit reached',
                    'won_today' => $wonToday,
                ];
            }

            // Lock the spin entry row to avoid double confirm
            $entry = SpinEntry::where('id', $data['spin_entry_id'])
                ->where('client_id', $client->id)
                ->lockForUpdate()
                ->first();

            if (!$entry) {
                return ['ok' => false, 'status' => 404, 'message' => 'Spin entry not found'];
            }

            if ($entry->status !== 'active') {
                return ['ok' => false, 'status' => 409, 'message' => 'Spin entry already won'];
            }

            // Create winner (unique spin_entry_id prevents duplicates)
            $winner = Winner::create([
                'client_id' => $client->id,
                'spin_entry_id' => $entry->id,
                'won_at' => now(),
            ]);

            // Mark entry as won
            $entry->update([
                'status' => 'won',
                'won_at' => $winner->won_at,
            ]);

            $newWonToday = $this->winnersTodayCount($client->id);

            return [
                'ok' => true,
                'status' => 200,
                'winner' => [
                    'winner_id' => $winner->id,
                    'spin_entry_id' => $entry->id,
                    'title' => $entry->title,
                    'phone' => $entry->phone,
                    'won_at' => $winner->won_at,
                ],
                'won_today' => $newWonToday,
                'remaining_spins_today' => max(0, $client->spin_limit_perday - $newWonToday),
            ];
        });

        return response()->json(
            collect($result)->except(['status'])->all(),
            $result['status'] ?? 200
        );
    }
}
