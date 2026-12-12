<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Board Game Cafe Booking</title>
    <script>
        if (localStorage.getItem('theme') === 'dark'){
            document.documentElement.classList.add('dark');
        }
        if (localStorage.getItem('cafeRole') === 'staff') {
            document.documentElement.classList.add('role-staff');
        }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
</head>
<body class="bg-slate-100 text-slate-900 dark:bg-slate-950 dark:text-slate-100 min-h-screen p-4 md:p-8 transition-colors duration-200">
    <div class="max-w-6xl mx-auto space-y-8">
        <header class="bg-white dark:bg-slate-900 border border-transparent dark:border-slate-800 rounded-xl shadow p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Board Game Cafe Reservation & Ordering</h1>
                <p class="text-slate-600 dark:text-slate-400 mt-1">Reserve a table, pick a board game, and add snacks.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" id="roleToggle"
                        class="px-4 py-2 rounded-lg border border-indigo-300 dark:border-indigo-700 bg-indigo-50 dark:bg-indigo-950 text-indigo-900 dark:text-indigo-200 text-sm font-medium hover:bg-indigo-100 dark:hover:bg-indigo-900 transition">
                    <span id="roleLabel">Mode: Customer</span>
                </button>
                <button type="button" id="themeToggle"
                        class="px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-700 transition">
                    <span id="themeIcon">🌙</span> <span id="themeLabel">Dark Mode</span>
                </button>
            </div>
        </header>

        <!-- Third-Party Weather API Banner -->
        <section class="bg-sky-50 dark:bg-slate-900 border border-sky-200 dark:border-slate-800 rounded-xl shadow-sm p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div class="flex items-center gap-3">
                <span class="text-2xl">🌤️</span>
                <div>
                    <p class="text-sm font-semibold text-sky-950 dark:text-sky-300">
                        Live Cafe Weather:
                        @if ($weather['available'])
                            {{ $weather['temp'] }}°C ({{ $weather['rain'] }} mm rain)
                        @else
                            Offline / Unavailable
                        @endif
                    </p>
                    <p class="text-xs text-sky-800 dark:text-slate-400">
                        {{ $weather['advice'] }}
                    </p>
                </div>
            </div>
            <span class="text-xs text-sky-700 dark:text-slate-500">Powered by Open-Meteo API</span>
        </section>

        <!-- Mobile / Hardware Geolocation API Card -->
        <section class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-xl shadow-sm p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <p class="text-sm font-semibold">📍 Distance to Board Game Cafe</p>
                <p id="locationStatus" class="text-xs text-slate-600 dark:text-slate-400 mt-0.5">
                    Tap the button to check how far you are from the cafe.
                </p>
            </div>
            <button type="button" id="checkLocationBtn"
                    class="self-start sm:self-auto px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition">
                Check Distance
            </button>
        </section>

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
            <section class="bg-white dark:bg-slate-900 border border-transparent dark:border-slate-800 rounded-xl shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Book a Table</h2>
                <form action="{{ route('reservations.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-1">Your Name</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                                   placeholder="e.g., Alex Tan"
                                   class="w-full border dark:border-slate-700 rounded-lg p-2.5 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Phone Number</label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}"
                                   placeholder="e.g., +95 9 123 456 789"
                                   class="w-full border dark:border-slate-700 rounded-lg p-2.5 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Table</label>
                        <select name="table_id" class="w-full border dark:border-slate-700 rounded-lg p-2.5 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                            <option value="">Select a table</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->id }}"
                                    {{ old('table_id') == $table->id ? 'selected' : '' }}
                                    {{ $table->status !== 'Available' ? 'disabled' : '' }}>
                                    {{ $table->table_number }} ({{ $table->capacity }} seats - {{ $table->zone }})
                                    @if ($table->status !== 'Available')
                                        — {{ $table->status }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-1">Board Game (Optional)</label>
                        <select name="board_game_id" class="w-full border dark:border-slate-700 rounded-lg p-2.5 bg-white dark:bg-slate-800 dark:text-slate-100">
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
                                   class="w-full border dark:border-slate-700 rounded-lg p-2.5 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-1">Time Slot</label>
                            <select name="time_slot" class="w-full border dark:border-slate-700 rounded-lg p-2.5 bg-white dark:bg-slate-800 dark:text-slate-100" required>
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
                               class="w-full border dark:border-slate-700 rounded-lg p-2.5 bg-white dark:bg-slate-800 dark:text-slate-100">
                    </div>

                    <button type="submit"
                            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2.5 px-4 rounded-lg transition">
                        Confirm Reservation
                    </button>
                </form>
            </section>

            <!-- Board Games Catalog -->
            <section class="bg-white dark:bg-slate-900 border border-transparent dark:border-slate-800 rounded-xl shadow p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <h2 class="text-xl font-semibold">Available Board Games</h2>
                    <input type="text" id="gameSearch" placeholder="Search games..."
                           class="border dark:border-slate-700 rounded-lg px-3 py-1.5 text-sm w-full sm:w-48 bg-white dark:bg-slate-800 dark:text-slate-100">
                </div>

                <div class="flex flex-wrap gap-2 mb-4" id="genreFilters">
                    @foreach (['All', 'Strategy', 'Card', 'Party'] as $genre)
                        <button type="button" data-genre="{{ $genre }}"
                                class="genre-btn text-xs font-medium px-3 py-1.5 rounded-full border {{ $genre === 'All' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700' }}">
                            {{ $genre }}
                        </button>
                    @endforeach
                </div>

                <div id="gamesList" class="space-y-3">
                    @foreach ($games as $game)
                        <div class="game-card border dark:border-slate-800 rounded-lg p-3 flex items-center justify-between"
                             data-title="{{ strtolower($game->title) }}"
                             data-genre="{{ $game->genre }}">
                            <div>
                                <p class="font-semibold">{{ $game->title }}</p>
                                <p class="text-sm text-slate-600 dark:text-slate-400">
                                    {{ $game->genre }} • {{ $game->min_players }}–{{ $game->max_players }} players
                                </p>
                            </div>
                            <span class="text-xs font-medium bg-slate-100 dark:bg-slate-800 px-2.5 py-1 rounded-full">
                                {{ $game->available_copies }} copies
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <!-- Staff Panel -->
        <section id="staffSection" class="bg-white dark:bg-slate-900 border border-transparent dark:border-slate-800 rounded-xl shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold">Staff — Reservations & Customer Contact</h2>
                <span class="text-xs font-medium bg-indigo-100 dark:bg-indigo-950 text-indigo-800 dark:text-indigo-300 px-2.5 py-1 rounded-full">
                    Staff View
                </span>
            </div>
            <!-- Reservation Filter & Search Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div class="flex flex-wrap gap-2" id="reservationStatusFilters">
                    @foreach (['All', 'Pending', 'Confirmed', 'Cancelled'] as $st)
                        <button type="button" data-status="{{ $st }}"
                                class="res-filter-btn text-xs font-medium px-3 py-1.5 rounded-full border {{ $st === 'All' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700' }}">
                            {{ $st }}
                        </button>
                    @endforeach
                </div>
                <input type="text" id="reservationSearch" placeholder="Search name or phone..."
                       class="border dark:border-slate-700 rounded-lg px-3 py-1.5 text-sm w-full sm:w-60 bg-white dark:bg-slate-800 dark:text-slate-100">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b dark:border-slate-800 text-sm text-slate-600 dark:text-slate-400">
                            <th class="py-2 pr-4">Customer</th>
                            <th class="py-2 pr-4">Table</th>
                            <th class="py-2 pr-4">Game</th>
                            <th class="py-2 pr-4">Date & Slot</th>
                            <th class="py-2 pr-4">Snacks</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y dark:divide-slate-800 text-sm">
                        @forelse ($reservations as $res)
                            @php
                                $badgeClass = match($res->status) {
                                    'Confirmed' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-300',
                                    'Cancelled' => 'bg-rose-100 text-rose-900 dark:bg-rose-950 dark:text-rose-300',
                                    default => 'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-300',
                                };
                            @endphp
                            <tr class="reservation-row"
                                data-status="{{ $res->status }}"
                                data-search="{{ strtolower(($res->customer_name ?? '') . ' ' . ($res->customer_phone ?? '') . ' ' . ($res->cafeTable->table_number ?? '') . ' ' . ($res->boardGame->title ?? '')) }}">
                                <td class="py-2.5 pr-4">
                                    <div class="font-medium">{{ $res->customer_name }}</div>
                                    <div class="text-xs text-slate-500 dark:text-slate-400">{{ $res->customer_phone }}</div>
                                </td>
                                <td class="py-2.5 pr-4 font-medium">{{ $res->cafeTable->table_number ?? '-' }}</td>
                                <td class="py-2.5 pr-4">{{ $res->boardGame->title ?? 'Any' }}</td>
                                <td class="py-2.5 pr-4">{{ $res->booking_date }} ({{ $res->time_slot }})</td>
                                <td class="py-2.5 pr-4">{{ $res->snack_order ?? '-' }}</td>
                                <td class="py-2.5 pr-4">
                                    <span class="{{ $badgeClass }} px-2.5 py-0.5 rounded-full text-xs font-medium">
                                        {{ $res->status }}
                                    </span>
                                </td>
                                <td class="py-2.5">
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('reservations.updateStatus', $res) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Confirmed">
                                            <button type="submit"
                                                    class="text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1 rounded">
                                                Confirm
                                            </button>
                                        </form>
                                        <form action="{{ route('reservations.updateStatus', $res) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="Cancelled">
                                            <button type="submit"
                                                    class="text-xs bg-slate-200 dark:bg-slate-800 hover:bg-slate-300 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 px-2.5 py-1 rounded">
                                                Cancel
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-4 text-slate-500 dark:text-slate-400">No reservations yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Staff Table & Zone Status Controls -->
            <div class="mt-8 pt-6 border-t dark:border-slate-800">
                <h3 class="text-lg font-semibold mb-3">Tables, Patio, VIP Rooms, Lounge & Zones</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($tables as $table)
                        @php
                            $tBadge = match($table->status) {
                                'Available' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-300',
                                'Occupied' => 'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-300',
                                default => 'bg-rose-100 text-rose-900 dark:bg-rose-950 dark:text-rose-300',
                            };
                        @endphp
                        <div class="border dark:border-slate-800 rounded-lg p-3 flex items-center justify-between gap-2">
                            <div>
                                <div class="font-semibold text-sm">
                                    {{ $table->table_number }} • <span class="text-indigo-600 dark:text-indigo-400">{{ $table->zone }}</span>
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">
                                    {{ $table->capacity }} seats
                                </div>
                                <span class="inline-block mt-1 {{ $tBadge }} px-2 py-0.5 rounded-full text-[11px] font-medium">
                                    {{ $table->status }}
                                </span>
                            </div>
                            <form action="{{ route('tables.updateStatus', $table) }}" method="POST" class="flex flex-col gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs border dark:border-slate-700 rounded px-2 py-1 bg-white dark:bg-slate-800 dark:text-slate-100">
                                    @foreach (['Available', 'Occupied', 'Maintenance'] as $st)
                                        <option value="{{ $st }}" {{ $table->status === $st ? 'selected' : '' }}>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Staff Board Game Catalogue Management -->
            <div class="mt-8 pt-6 border-t dark:border-slate-800">
                <h3 class="text-lg font-semibold mb-3">Board Game Catalogue Management</h3>

                <!-- Add New Game Form -->
                <form action="{{ route('games.store') }}" method="POST"
                      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 mb-5 bg-slate-50 dark:bg-slate-800/60 p-4 rounded-lg border dark:border-slate-800">
                    @csrf
                    <div class="lg:col-span-2">
                        <label class="block text-xs font-medium mb-1">Game Title</label>
                        <input type="text" name="title" placeholder="e.g., Ticket to Ride"
                               class="w-full text-sm border dark:border-slate-700 rounded-lg px-3 py-2 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Genre</label>
                        <select name="genre"
                                class="w-full text-sm border dark:border-slate-700 rounded-lg px-3 py-2 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                            @foreach (['Strategy', 'Card', 'Party'] as $g)
                                <option value="{{ $g }}">{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Min / Max Players</label>
                        <div class="flex items-center gap-1.5">
                            <input type="number" name="min_players" value="2" min="1" max="20"
                                   class="w-full text-sm border dark:border-slate-700 rounded-lg px-2 py-2 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                            <span class="text-xs">-</span>
                            <input type="number" name="max_players" value="4" min="1" max="30"
                                   class="w-full text-sm border dark:border-slate-700 rounded-lg px-2 py-2 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium mb-1">Copies</label>
                        <input type="number" name="available_copies" value="1" min="0" max="50"
                               class="w-full text-sm border dark:border-slate-700 rounded-lg px-3 py-2 bg-white dark:bg-slate-800 dark:text-slate-100" required>
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                                class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2 px-3 rounded-lg transition">
                            + Add Game
                        </button>
                    </div>
                </form>

                <!-- Existing Games Inventory List -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach ($allGames as $game)
                        @php
                            $gBadge = match($game->status) {
                                'Available' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950 dark:text-emerald-300',
                                'Lost' => 'bg-rose-100 text-rose-900 dark:bg-rose-950 dark:text-rose-300',
                                'Given Away' => 'bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-300',
                                default => 'bg-slate-200 text-slate-800 dark:bg-slate-800 dark:text-slate-300',
                            };
                        @endphp
                        <div class="border dark:border-slate-800 rounded-lg p-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <div class="font-semibold text-sm flex items-center gap-2">
                                    <span>{{ $game->title }}</span>
                                    <span class="{{ $gBadge }} px-2 py-0.5 rounded-full text-[11px] font-medium">
                                        {{ $game->status }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                    {{ $game->genre }} • {{ $game->min_players }}–{{ $game->max_players }} players
                                </div>
                            </div>
                            <form action="{{ route('games.update', $game) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="available_copies" value="{{ $game->available_copies }}" min="0" max="50"
                                       title="Copies"
                                       class="w-16 text-xs border dark:border-slate-700 rounded px-2 py-1 bg-white dark:bg-slate-800 dark:text-slate-100">
                                <select name="status"
                                        class="text-xs border dark:border-slate-700 rounded px-2 py-1 bg-white dark:bg-slate-800 dark:text-slate-100">
                                    @foreach (['Available', 'Lost', 'Given Away', 'Retired'] as $gStatus)
                                        <option value="{{ $gStatus }}" {{ $game->status === $gStatus ? 'selected' : '' }}>
                                            {{ $gStatus }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                        class="text-xs bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1 rounded">
                                    Save
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <script>
        // Customer / Staff view toggle with localStorage persistence
        const roleToggle = document.getElementById('roleToggle');
        const roleLabel = document.getElementById('roleLabel');
        const staffSection = document.getElementById('staffSection');
        let isStaffView = localStorage.getItem('cafeRole') === 'staff';

        function applyRoleState() {
            staffSection?.classList.toggle('hidden', !isStaffView);
            roleLabel.textContent = isStaffView ? 'Mode: Staff' : 'Mode: Customer';
            localStorage.setItem('cafeRole', isStaffView ? 'staff' : 'customer');
        }

        applyRoleState();

        roleToggle?.addEventListener('click', () => {
            isStaffView = !isStaffView;
            applyRoleState();
        });

        // Theme toggle with localStorage persistence
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = document.getElementById('themeIcon');
        const themeLabel = document.getElementById('themeLabel');

        function syncThemeButton() {
            const isDark = document.documentElement.classList.contains('dark');
            themeIcon.textContent = isDark ? '☀️' : '🌙';
            themeLabel.textContent = isDark ? 'Light Mode' : 'Dark Mode';
        }

        syncThemeButton();

        themeToggle?.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            syncThemeButton();
        });

        // Live search & genre filter
        const searchInput = document.getElementById('gameSearch');
        const genreButtons = document.querySelectorAll('.genre-btn');
        const gameCards = document.querySelectorAll('.game-card');
        let activeGenre = 'All';

        function filterGames() {
            const query = (searchInput?.value || '').trim().toLowerCase();

            gameCards.forEach(card => {
                const title = card.dataset.title || '';
                const genre = card.dataset.genre || '';
                const matchesSearch = title.includes(query);
                const matchesGenre = activeGenre === 'All' || genre === activeGenre;

                card.classList.toggle('hidden', !(matchesSearch && matchesGenre));
            });
        }

        searchInput?.addEventListener('input', filterGames);

        genreButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                activeGenre = btn.dataset.genre;

                genreButtons.forEach(b => {
                    b.className = 'genre-btn text-xs font-medium px-3 py-1.5 rounded-full border bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700';
                });

                btn.className = 'genre-btn text-xs font-medium px-3 py-1.5 rounded-full border bg-indigo-600 text-white border-indigo-600';

                filterGames();
            });
        });

        // Staff reservation status filter & search
        const resSearchInput = document.getElementById('reservationSearch');
        const resFilterButtons = document.querySelectorAll('.res-filter-btn');
        const resRows = document.querySelectorAll('.reservation-row');
        let activeResStatus = 'All';

        function filterReservations() {
            const query = (resSearchInput?.value || '').trim().toLowerCase();

            resRows.forEach(row => {
                const status = row.dataset.status || '';
                const searchText = row.dataset.search || '';
                const matchesStatus = activeResStatus === 'All' || status === activeResStatus;
                const matchesQuery = !query || searchText.includes(query);

                row.classList.toggle('hidden', !(matchesStatus && matchesQuery));
            });
        }

        resSearchInput?.addEventListener('input', filterReservations);

        resFilterButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                activeResStatus = btn.dataset.status;

                resFilterButtons.forEach(b => {
                    b.className = 'res-filter-btn text-xs font-medium px-3 py-1.5 rounded-full border bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-700';
                });

                btn.className = 'res-filter-btn text-xs font-medium px-3 py-1.5 rounded-full border bg-indigo-600 text-white border-indigo-600';

                filterReservations();
            });
        });

        // Mobile / Hardware API: Geolocation + Haversine distance (km)
        const checkLocationBtn = document.getElementById('checkLocationBtn');
        const locationStatus = document.getElementById('locationStatus');

        const CAFE_LAT = 16.8409;
        const CAFE_LNG = 96.1735;

        function calculateDistanceKm(lat1, lon1, lat2, lon2) {
            const toRad = deg => (deg * Math.PI) / 180;
            const earthRadiusKm = 6371;

            const dLat = toRad(lat2 - lat1);
            const dLon = toRad(lon2 - lon1);

            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(toRad(lat1)) *
                    Math.cos(toRad(lat2)) *
                    Math.sin(dLon / 2) *
                    Math.sin(dLon / 2);

            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return earthRadiusKm * c;
        }

        checkLocationBtn?.addEventListener('click', () => {
            if (!('geolocation' in navigator)) {
                locationStatus.textContent = 'Geolocation is not supported by this browser.';
                return;
            }

            locationStatus.textContent = 'Requesting location permission...';
            checkLocationBtn.disabled = true;

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    const distanceKm = calculateDistanceKm(userLat, userLng, CAFE_LAT, CAFE_LNG);

                    locationStatus.textContent =
                        `You are approx. ${distanceKm.toFixed(2)} km away from the cafe (${userLat.toFixed(4)}, ${userLng.toFixed(4)}).`;
                    checkLocationBtn.disabled = false;
                },
                (error) => {
                    if (error.code === error.PERMISSION_DENIED) {
                        locationStatus.textContent = 'Location permission was denied. Allow location access to calculate distance.';
                    } else if (error.code === error.TIMEOUT) {
                        locationStatus.textContent = 'Location request timed out. Please try again.';
                    } else {
                        locationStatus.textContent = 'Unable to retrieve your current location.';
                    }
                    checkLocationBtn.disabled = false;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 0,
                }
            );
        });
    </script>

</body>
</html>