<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant;
use App\Services\PageHitService;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Statistic extends Component
{
    public Tenant $tenant;

    public $datas;

    #[Computed]
    public function totalMenu()
    {
        return $this->tenant->menus()->count();
    }

    #[Computed]
    public function totalPromosi()
    {
        return $this->tenant->promotions()->count();
    }

    #[Computed]
    public function dailyHits()
    {
        return PageHitService::getModelDataRaw($this->tenant->getMorphClass(), 30);
    }

    #[Computed]
    public function chartData(): array
    {
        return PageHitService::chartDataModel($this->tenant->getMorphClass());
    }

    #[Computed]
    public function totalHits()
    {
        return $this->dailyHits()->sum('hit');
    }

    #[Computed]
    public function yesterdayHits()
    {
        return $this->dailyHits()->where('date', now()->subDay()->format('Y-m-d'))->first()?->hit ?? 0;
    }

    #[Computed]
    public function todayHits()
    {
        return $this->dailyHits()->where('date', now()->format('Y-m-d'))->first()?->hit ?? 0;
    }

    public function render()
    {
        $this->datas = $this->chartData;

        return view('livewire.tenant.statistic');
    }
}
