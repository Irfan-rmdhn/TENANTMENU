<?php

use App\Services\PageHitService;
use Livewire\Component;
use Illuminate\Database\Eloquent\Model;

new class extends Component
{
    public $model;

    public string $title;

    public function mount($model, string $title)
    {
        $this->model = $model;
        $this->title = $title;
    }

    private function modelBinding() {
        return match($this->model) {
            'tenant' => \App\Models\Tenant::class,
            'tenant-menu' => \App\Models\TenantMenu::class,
            'promotion' => \App\Models\Promotion::class,
            'category' => \App\Models\Category::class,
            default => null,
        };
    }

    private function iconBinding() {
        return match($this->model) {
            'tenant' => 'store',
            'tenant-menu' => 'utensils-crossed',
            'promotion' => 'percent',
            'category' => 'tags',
            default => 'chart-spline',
        };
    }

    public function with()
    {
        $count = 0;
        $datas = [];

        if($this->modelBinding()) {
            $datas = PageHitService::chartDataModel($this->model);
            $count = $this->modelBinding()::count();
        }

        return [
            'count' => $count,
            'datas' => $datas,
            'icon' => $this->iconBinding(),
        ];
    }
};
?>

<aside class="border-8 border-stone-100 dark:border-stone-900 rounded-xl">
    <x-statistic-card :count="$count" :title="$title" :icon="$icon" :$datas />
</aside>
