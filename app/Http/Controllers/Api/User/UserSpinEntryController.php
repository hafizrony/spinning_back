<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\SpinEntry;
use Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserSpinEntryController extends Controller
{
    public function store(Request $request, Client $client)
    {
        Gate::authorize('update', $client);

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $entry = SpinEntry::create([
            'client_id' => $client->id,
            'title' => $data['title'] ?? null,
            'phone' => $data['phone'] ?? null,
            'status' => 'active',
        ]);

        return response()->json(['ok' => true, 'spin_entry' => $entry], 201);
    }

    // CSV: header optional. columns: title,phone
    public function importCsv(Request $request, Client $client)
    {
        Gate::authorize('update',$client);

        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $hasHeader = (bool)($request->input('has_header', true));
        $filePath = $request->file('file')->getRealPath();

        $file = new \SplFileObject($filePath);
        $file->setFlags(\SplFileObject::READ_CSV | \SplFileObject::SKIP_EMPTY);

        $rows = [];
        foreach ($file as $index => $row) {
            if ($row === [null] || $row === false) continue;

            if ($index === 0 && $hasHeader) {
                continue;
            }

            // expects: title, phone
            $title = isset($row[0]) ? trim((string)$row[0]) : null;
            $phone = isset($row[1]) ? trim((string)$row[1]) : null;

            if ($title === '' && $phone === '') continue;

            $rows[] = [
                'client_id' => $client->id,
                'title' => $title ?: null,
                'phone' => $phone ?: null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        if (count($rows) === 0) {
            return response()->json(['ok' => false, 'message' => 'No valid rows found in CSV'], 422);
        }

        DB::table('spin_entries')->insert($rows);

        return response()->json([
            'ok' => true,
            'inserted' => count($rows),
        ]);
    }
}
