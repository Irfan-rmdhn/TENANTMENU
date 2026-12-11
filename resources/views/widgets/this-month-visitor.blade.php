<?php

use Livewire\Component;
use App\Services\PageHitService;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Illuminate\Support\Facades\Cache;

new class extends Component
{
    public $count;
    public $datas = [];

    public function loadData()
    {
        $cacheData = Cache::remember('month-visitor', 300, function() {
            return Analytics::get(Period::months(1), ['activeUsers'], ['date']);
        });

        // $cacheData = Cache::remember('month-visitor' . now()->toDateTimeString(), 300, function() {
        //     return Analytics::get(Period::months(1), ['activeUsers'], ['date']);
        // });

        // dd($cacheData);

        $this->count = $cacheData->sum('activeUsers');

        $this->datas = $cacheData->sortBy('date')
        ->pluck('activeUsers')
        ->map(fn($item) => (int) $item)
        ->toArray();
    }

    public function mount()
    {
        $this->loadData();
        // dd($this->datas);
    }

    // public function with()
    // {
    //     $data = PageHitService::thisMonthStats();
    //     return [
    //         'count' => $data['count'],
    //         'rows' => collect($data['rows'])->values()->toArray(),
    //     ];
    // }
};
?>
<aside class="border-8 border-stone-100 dark:border-stone-900 rounded-xl">
    <div wire:poll.300s="loadData">
        {{-- <x-statistic-card :count="$count" :title="'Pengunjung Bulan Ini'" :datas="[10, 20, 30, 10, 50]" /> --}}
        <x-statistic-card :count="$count" :title="'Pengunjung Bulan Ini'" :datas="$datas" />
    </div>
</aside>
