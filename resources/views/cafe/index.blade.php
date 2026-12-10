<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Board Game Cafe Booking</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen p-4 md:p-8">
    <div class="max-w-6xl mx-auto space-y-8">
        <header class="bg-white rounded-xl shadow p-6">
            <h1 class="text-2xl md:text-3xl font-bold">Board Game Cafe Reservation & Ordering</h1>
            <p class="text-slate-600 mt-1">Reserve a table, pick a board game, and add snacks.</p>
        </header>

        @if (session('success'))
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-900 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Booking Form -->
            <section class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Book a Table</h2>
                <form action="{{ route('reservations.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium mb-1">Table</label>
                        <select name="table_id" class="w-full border rounded-lg p-2.5 bg-white" required>
                            <option value="">Select a table</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}" {{ old('table_id') == $table->id ? 'selected' : '' }}>
                                    {{ $table->table_number }} ({{ $table->capacity }} seats - {{ $table->zone }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Board Game (Optional)</label>
                        <select name="board_game_id" class="w-full border rounded-lg p-2.5 bg-white">
                            <option value="">No specific game yet</option>
                            @foreach ($games as $game)
                                <option value="{{ $game->id }}" {{ old('board_game_id') == $game->id ? 'selected' : '' }}>
                                    {{ $game->title }} ({{ $game->genre }}, {{ $game->min_players }}-{{ $game->max_players }} players)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Date</label>
                            <input type="date" name="booking_date" value="{{ old('booking_date', date('Y-m-d')) }}"
                                   class="w-full border rounded-lg p-2.5" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Time Slot</label>
                            <select name="time_slot" class="w-full border rounded-lg p-2.5 bg-white" required>
                                @foreach (['09:00-11:00', '11:00-13:00', '13:00-15:00', '15:00-17:00', '17:00-19:00'] as $slot)
                                    <option value="{{ $slot }}" {{ old('time_slot') == $slot ? 'selected' : '' }}>
                                        {{ $slot }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Snacks / Drinks (Optional)</label>
                        <input type="text" name="snack_order" value="{{ old('snack_order') }}"
                               placeholder="e.g., 2x Iced Latte, Nachos"
                               class="w-full border rounded-lg p-2.5">
                    </div>

                    <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg transition">
                        Confirm Reservation
                    </button>
                </form>
            </section>

            <!-- Board Games Catalog -->
            <section class="bg-white rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Available Board Games</h2>
                <div class="space-y-3">
                    @foreach ($games as $game)
                        <div class="border rounded-lg p-3 flex items-center justify-between">
                            <div>
                                <p class="font-semibold">{{ $game->title }}</p>
                                <p class="text-sm text-slate-600">
                                    {{ $game->genre }} • {{ $game->min_players }}–{{ $game->max_players }} players
                                </p>
                            </div>
                            <span class="text-xs font-medium bg-slate-100 px-2.5 py-1 rounded-full">
                                {{ $game->available_copies }} copies
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- Reservations List -->
        <section class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Recent Reservations</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b text-sm text-slate-600">
                            <th class="py-2 pr-4">Table</th>
                            <th class="py-2 pr-4">Game</th>
                            <th class="py-2 pr-4">Date & Slot</th>
                            <th class="py-2 pr-4">Snacks</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-sm">
                        @forelse ($reservations as $res)
                            <tr>
                                <td class="py-2.5 pr-4 font-medium">{{ $res->cafeTable->table_number ?? '-' }}</td>
                                <td class="py-2.5 pr-4">{{ $res->boardGame->title ?? 'Any' }}</td>
                                <td class="py-2.5 pr-4">{{ $res->booking_date }} ({{ $res->time_slot }})</td>
                                <td class="py-2.5 pr-4">{{ $res->snack_order ?? '-' }}</td>
                                <td class="py-2.5">
                                    <span class="bg-amber-100 text-amber-900 px-2.5 py-0.5 rounded-full text-xs font-medium">
                                        {{ $res->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-slate-500">No reservations yet. Book a table above!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>
</html>