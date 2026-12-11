<?php

namespace App\Http\Controllers;

use App\Models\BoardGame;
use App\Models\CafeTable;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class CafeController extends Controller
{
    public function index()
    {
        $allGames = BoardGame::orderBy('title')->get();
        $games = $allGames->where('status', 'Available')->where('available_copies', '>', 0);
        $tables = CafeTable::orderBy('table_number')->get();
        $reservations = Reservation::with(['user', 'cafeTable', 'boardGame'])
            ->latest()
            ->get();

        $weather = $this->getCafeWeather();

        return view('cafe.index', compact('games', 'allGames', 'tables', 'reservations', 'weather'));
    }

    private function getCafeWeather(): array
    {
        try {
            $response = Http::timeout(4)->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => 16.8409,
                'longitude' => 96.1735,
                'current' => 'temperature_2m,precipitation,weather_code',
            ]);

            if ($response->successful()) {
                $current = $response->json('current');
                $temp = $current['temperature_2m'] ?? null;
                $rain = $current['precipitation'] ?? 0;

                if ($rain > 0) {
                    $advice = 'Rainy outside — Indoor tables (T1, T2) recommended.';
                } elseif ($temp !== null && $temp > 33) {
                    $advice = 'Very warm outside — Air-conditioned Indoor tables (T1, T2) recommended.';
                } else {
                    $advice = 'Great weather — Patio table (P1) or Indoor tables are both ideal!';
                }

                return [
                    'available' => true,
                    'temp' => $temp,
                    'rain' => $rain,
                    'advice' => $advice,
                ];
            }
        } catch (\Throwable $e) {
            // Fall through to fallback array if offline or API times out
        }

        return [
            'available' => false,
            'temp' => null,
            'rain' => null,
            'advice' => 'Live weather unavailable — choose Indoor (T1, T2) or Patio (P1) as preferred.',
        ];
    }

    public function storeReservation(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'customer_phone' => 'required|string|max:30',
            'table_id' => 'required|exists:cafe_tables,id',
            'board_game_id' => 'nullable|exists:board_games,id',
            'booking_date' => 'required|date',
            'time_slot' => 'required|string|max:50',
            'snack_order' => 'nullable|string|max:255',
        ]);

        // Prevent double-booking the exact same table, date, and time slot
        $conflict = Reservation::where('table_id', $validated['table_id'])
            ->where('booking_date', $validated['booking_date'])
            ->where('time_slot', $validated['time_slot'])
            ->where('status', '!=', 'Cancelled')
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors(['time_slot' => 'That table is already booked for that date and time slot.']);
        }

        // Use the seeded test player for now until login UI is wired up
        $userId = Auth::id() ?? 1;

        Reservation::create([
            'user_id' => $userId,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'table_id' => $validated['table_id'],
            'board_game_id' => $validated['board_game_id'] ?? null,
            'booking_date' => $validated['booking_date'],
            'time_slot' => $validated['time_slot'],
            'snack_order' => $validated['snack_order'] ?? null,
            'status' => 'Pending',
        ]);

        return redirect()->route('cafe.index')->with('success', 'Reservation created!');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Confirmed,Cancelled',
        ]);

        $reservation->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('cafe.index')->with('success', 'Reservation status updated!');
    }

    public function updateTableStatus(Request $request, CafeTable $cafeTable)
    {
        $validated = $request->validate([
            'status' => 'required|in:Available,Occupied,Maintenance',
        ]);

        $cafeTable->update([
            'status' => $validated['status'],
        ]);

        return redirect()->route('cafe.index')->with('success', "Table {$cafeTable->table_number} status updated!");
    }

    public function storeGame(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:120',
            'genre' => 'required|string|max:50',
            'min_players' => 'required|integer|min:1|max:20',
            'max_players' => 'required|integer|gte:min_players|max:30',
            'available_copies' => 'required|integer|min:0|max:50',
        ]);

        BoardGame::create([
            'title' => $validated['title'],
            'genre' => $validated['genre'],
            'min_players' => $validated['min_players'],
            'max_players' => $validated['max_players'],
            'available_copies' => $validated['available_copies'],
            'status' => $validated['available_copies'] > 0 ? 'Available' : 'Retired',
        ]);

        return redirect()->route('cafe.index')->with('success', "Added board game: {$validated['title']}!");
    }

    public function updateGame(Request $request, BoardGame $boardGame)
    {
        $validated = $request->validate([
            'available_copies' => 'required|integer|min:0|max:50',
            'status' => 'required|in:Available,Lost,Given Away,Retired',
        ]);

        $copies = $validated['status'] === 'Available' ? $validated['available_copies'] : 0;

        $boardGame->update([
            'available_copies' => $copies,
            'status' => $validated['status'],
        ]);

        return redirect()->route('cafe.index')->with('success', "Updated {$boardGame->title}!");
    }
}