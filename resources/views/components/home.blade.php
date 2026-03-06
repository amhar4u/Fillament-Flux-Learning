<?php

use Livewire\Component;

new class extends Component
{
    // Stat cards data
    public array $stats = [
        ['label' => 'Sales Overview', 'value' => '$ 15,000', 'icon' => 'currency-dollar', 'color' => 'from-cyan-500 to-blue-600'],
        ['label' => 'Available Products', 'value' => '400 K', 'icon' => 'squares-2x2', 'color' => 'from-emerald-500 to-green-600'],
        ['label' => 'Clientele', 'value' => '120', 'icon' => 'user-group', 'color' => 'from-amber-500 to-yellow-600'],
        ['label' => 'Total Revenue', 'value' => '$ 11,500', 'icon' => 'currency-dollar', 'color' => 'from-rose-500 to-pink-600'],
    ];

    // Earnings chart data (monthly)
    public array $earnings = [
        ['month' => 'Jan', 'amount' => 320],
        ['month' => 'Feb', 'amount' => 450],
        ['month' => 'Mar', 'amount' => 380],
        ['month' => 'Apr', 'amount' => 520],
        ['month' => 'May', 'amount' => 480],
        ['month' => 'Jun', 'amount' => 550],
        ['month' => 'Jul', 'amount' => 420],
        ['month' => 'Aug', 'amount' => 580],
        ['month' => 'Sep', 'amount' => 500],
        ['month' => 'Oct', 'amount' => 540],
        ['month' => 'Nov', 'amount' => 460],
        ['month' => 'Dec', 'amount' => 350],
    ];

    // Featured items
    public array $featuredItems = [
        ['name' => 'Nimbus Recliner', 'brand' => 'Radiant Skin', 'price' => '$2,500', 'billing' => 'Monthly Subscription', 'image' => 'https://picsum.photos/seed/nimbus/80/80'],
        ['name' => 'Vertex Meeting Table', 'brand' => 'Radiant Skin', 'price' => '$2,500', 'billing' => 'Monthly Subscription', 'image' => 'https://picsum.photos/seed/vertex/80/80'],
        ['name' => 'ZETA Chair', 'brand' => 'Radiant Skin', 'price' => '$1,800', 'billing' => 'Monthly Subscription', 'image' => 'https://picsum.photos/seed/zeta/80/80'],
        ['name' => 'Orbit Basic Table', 'brand' => 'Radiant Skin', 'price' => '$1,800', 'billing' => 'Monthly Subscription', 'image' => 'https://picsum.photos/seed/orbit/80/80'],
        ['name' => 'Elysium Chair', 'brand' => 'Radiant Skin', 'price' => '$1,200', 'billing' => 'Monthly Subscription', 'image' => 'https://picsum.photos/seed/elysium/80/80'],
    ];

    // Product overview donut
    public array $productOverview = [
        ['label' => 'Sent', 'value' => 200, 'color' => '#06b6d4'],
        ['label' => 'Pending', 'value' => 150, 'color' => '#22c55e'],
        ['label' => 'Lost', 'value' => 100, 'color' => '#ec4899'],
    ];

    // Recent acquisitions
    public array $recentAcquisitions = [
        ['title' => 'Fish and Chips', 'order' => '#ORDER987654', 'author' => 'Arlene McCoy', 'price' => '$200.50', 'date' => 'Thu, 14 Sep', 'status' => 'Finished', 'statusColor' => 'text-emerald-400', 'image' => 'https://picsum.photos/seed/fish/40/40', 'avatar' => 'https://i.pravatar.cc/40?u=arlene'],
        ['title' => 'Loaded Nachos', 'order' => '#ORDER987654', 'author' => 'Jane Cooper', 'price' => '$200.50', 'date' => 'Thu, 14 Sep', 'status' => 'Cancel', 'statusColor' => 'text-rose-400', 'image' => 'https://picsum.photos/seed/nachos/40/40', 'avatar' => 'https://i.pravatar.cc/40?u=jane'],
        ['title' => 'Margherita Pizza', 'order' => '#ORDER987654', 'author' => 'Marvin McKinney', 'price' => '$200.50', 'date' => 'Thu, 14 Sep', 'status' => 'Finished', 'statusColor' => 'text-emerald-400', 'image' => 'https://picsum.photos/seed/pizza/40/40', 'avatar' => 'https://i.pravatar.cc/40?u=marvin'],
        ['title' => 'Chicken Alfredo Pasta', 'order' => '#ORDER987654', 'author' => 'Floyd Miles', 'price' => '$200.50', 'date' => 'Thu, 14 Sep', 'status' => 'On the Way', 'statusColor' => 'text-cyan-400', 'image' => 'https://picsum.photos/seed/pasta/40/40', 'avatar' => 'https://i.pravatar.cc/40?u=floyd'],
    ];

    public function render()
    {
        return view('components.home')->layout('layouts.app')
            ->layoutData([
                'title' => 'Home',
            ]);
    }
};
?>

<div class="space-y-6" x-data="{}" x-init="$nextTick(() => { initEarningsChart(); initDonutChart(); })">

    {{-- ===== TOP SEARCH BAR ===== --}}
    <div class="flex items-center justify-between gap-4 rounded-2xl bg-zinc-800/60 px-5 py-3 backdrop-blur">
        <div class="flex items-center gap-2 text-zinc-400 flex-1">
            <flux:icon.magnifying-glass class="size-5" />
            <input type="text" placeholder="Search here..." class="bg-transparent text-sm text-zinc-300 placeholder-zinc-500 outline-none w-full" />
        </div>
        <div class="flex items-center gap-4">
            <button class="relative text-zinc-400 hover:text-white transition">
                <flux:icon.bell class="size-5" />
            </button>
            <button class="relative text-zinc-400 hover:text-white transition">
                <flux:icon.chat-bubble-left class="size-5" />
            </button>
            <img src="https://i.pravatar.cc/36?u=dashboard" alt="avatar" class="size-9 rounded-full ring-2 ring-emerald-500" />
        </div>
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach($stats as $stat)
        <div class="relative overflow-hidden rounded-2xl bg-linear-to-br {{ $stat['color'] }} p-5 text-white shadow-lg">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-white/80">{{ $stat['label'] }}</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight">{{ $stat['value'] }}</p>
                </div>
                <div class="rounded-xl bg-white/20 p-2.5 backdrop-blur">
                    <flux:icon :name="$stat['icon']" class="size-6" />
                </div>
            </div>
            {{-- Decorative circle --}}
            <div class="absolute -bottom-4 -right-4 size-24 rounded-full bg-white/10"></div>
        </div>
        @endforeach
    </div>

    {{-- ===== EARNINGS CHART + FEATURED ITEMS ===== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Earnings Chart --}}
        <div class="xl:col-span-2 rounded-2xl bg-zinc-800/60 p-6 backdrop-blur">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-white">Earnings</h2>
                <flux:badge color="zinc" size="sm">Summary</flux:badge>
            </div>
            <div class="w-full" style="height: 280px;">
                <canvas id="earningsChart"></canvas>
            </div>
        </div>

        {{-- Featured Items --}}
        <div class="rounded-2xl bg-zinc-800/60 p-6 backdrop-blur">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-white">Featured Items</h2>
                <a href="#" class="text-xs text-zinc-400 hover:text-emerald-400 transition">View All</a>
            </div>
            <div class="space-y-4">
                @foreach($featuredItems as $item)
                <div class="flex items-center gap-3">
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="size-12 rounded-xl object-cover" />
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ $item['name'] }}</p>
                        <p class="text-xs text-zinc-500">{{ $item['brand'] }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-semibold text-white">Starting at {{ $item['price'] }}</p>
                        <p class="text-xs text-zinc-500">{{ $item['billing'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== PRODUCT OVERVIEW + RECENT ACQUISITIONS ===== --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Product Overview Donut --}}
        <div class="rounded-2xl bg-zinc-800/60 p-6 backdrop-blur">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-semibold text-white">Current Product Overview</h2>
                <flux:badge color="zinc" size="sm">Specifications</flux:badge>
            </div>
            <div class="flex items-center justify-center" style="height:200px;">
                <div class="relative">
                    <canvas id="donutChart" width="200" height="200"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-3xl font-bold text-white">450 U.</span>
                        <span class="text-xs text-zinc-400">Products</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-center gap-6 mt-4">
                @foreach($productOverview as $segment)
                <div class="flex items-center gap-2">
                    <span class="size-2.5 rounded-full" style="background:{{ $segment['color'] }}"></span>
                    <span class="text-xs text-zinc-400">{{ $segment['label'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Recent Acquisitions --}}
        <div class="xl:col-span-2 rounded-2xl bg-zinc-800/60 p-6 backdrop-blur">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-white">Recent Acquisitions</h2>
                <a href="#" class="text-xs text-zinc-400 hover:text-emerald-400 transition">See Everything</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-zinc-700 text-zinc-400">
                            <th class="pb-3 font-medium">Product Title</th>
                            <th class="pb-3 font-medium">Author</th>
                            <th class="pb-3 font-medium">Price</th>
                            <th class="pb-3 font-medium">Updated On</th>
                            <th class="pb-3 font-medium text-right">Present Condition</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentAcquisitions as $item)
                        <tr class="border-b border-zinc-700/50 last:border-0">
                            <td class="py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="size-10 rounded-lg object-cover" />
                                    <div>
                                        <p class="font-medium text-white">{{ $item['title'] }}</p>
                                        <p class="text-xs text-zinc-500">{{ $item['order'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $item['avatar'] }}" alt="{{ $item['author'] }}" class="size-7 rounded-full" />
                                    <span class="text-zinc-300">{{ $item['author'] }}</span>
                                </div>
                            </td>
                            <td class="py-3 text-zinc-300">{{ $item['price'] }}</td>
                            <td class="py-3 text-zinc-400">{{ $item['date'] }}</td>
                            <td class="py-3 text-right font-medium {{ $item['statusColor'] }}">{{ $item['status'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ===== Chart.js Scripts ===== --}}
@push('scripts')
<script>
function initEarningsChart() {
    const ctx = document.getElementById('earningsChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode(collect($earnings)->pluck('month')) !!},
            datasets: [{
                data: {!! json_encode(collect($earnings)->pluck('amount')) !!},
                backgroundColor: '#34d399',
                borderRadius: 6,
                borderSkipped: false,
                barThickness: 28,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: '#71717a', font: { size: 12 } },
                    border: { display: false },
                },
                y: {
                    grid: { color: 'rgba(63,63,70,0.4)', drawBorder: false },
                    ticks: { color: '#71717a', font: { size: 12 }, callback: v => '$' + v },
                    border: { display: false },
                    min: 100,
                    max: 600,
                }
            }
        }
    });
}

function initDonutChart() {
    const ctx = document.getElementById('donutChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(collect($productOverview)->pluck('label')) !!},
            datasets: [{
                data: {!! json_encode(collect($productOverview)->pluck('value')) !!},
                backgroundColor: {!! json_encode(collect($productOverview)->pluck('color')) !!},
                borderWidth: 0,
                cutout: '72%',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: false,
            plugins: { legend: { display: false }, tooltip: { enabled: true } },
        }
    });
}
</script>
@endpush