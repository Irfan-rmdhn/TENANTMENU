<?php

use App\Services\PageHitService;
use Livewire\Component;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Illuminate\Support\Facades\Cache;

new class extends Component {
    public $count;

    public function loadData()
    {
        // logger('Visitor count shown from cache' . now()->toDateTimeString());
        $this->count =
            Cache::remember('today-visitor-' . now()->toDateTimeString(), 300, function () {
                return Analytics::fetchTotalVisitorsAndPageViews(Period::days(0))->sum('activeUsers');
            });

    }

    public function mount()
    {
        $this->loadData();
    }

    // public function with()
    // {
    //     return [
    //         'count' => PageHitService::getTodayHit(),
    //     ];
    // }
};
?>
<aside class="border-8 border-stone-100 dark:border-stone-900 rounded-xl">
    <div wire:poll.300s="loadData">
        <x-statistic-card :count="$this->count" :title="'Pengunjung hari ini (' . now()->isoFormat('ll') . ')'" icon="users" />
    </div>
</aside>
