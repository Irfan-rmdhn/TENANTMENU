<?php
use Livewire\Component;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Illuminate\Support\Facades\Cache;

new class extends Component {
    public $cities = [];

    public function loadData()
    {
        $this->cities = Cache::remember('top-cities', 300, function () {
            return Analytics::get(Period::days(7), ['activeUsers'], ['city'], 5)->map(
                fn($row) => [
                    'city' => $row['city'],
                    'users' => (int) $row['activeUsers'],
                ],
            );
        });
    }

    public function mount()
    {
        $this->loadData();
    }
}; ?>

<aside class="border-8 border-stone-100 dark:border-stone-900 rounded-xl">
@placeholder
    <flux:card class="h-80 p-6 space-y-4">
        <flux:skeleton class="h-6 w-1/2" />
        <flux:skeleton class="h-4 w-full" />
        <flux:skeleton class="h-4 w-full" />
        <flux:skeleton class="h-4 w-full" />
    </flux:card>
@endplaceholder

<flux:card wire:poll.600s="loadData">
    <flux:heading size="lg" class="mb-2">Kota Pengunjung (Top 5)</flux:heading>
    <flux:text>Minggu Ini</flux:text>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Kota</flux:table.column>
            <flux:table.column align="end">User Aktif</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($cities as $city)
                <flux:table.row>
                    <flux:table.cell class="font-medium">{{ $city['city'] }}</flux:table.cell>
                    <flux:table.cell align="end">
                        <flux:badge size="sm" color="zinc" inset="top bottom">{{ $city['users'] }}</flux:badge>
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</flux:card>
</aside>
