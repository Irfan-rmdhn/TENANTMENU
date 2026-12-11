<?php

namespace App\Livewire\Promotion;

use App\Models\Promotion;
use Livewire\Attributes\Computed;
use Livewire\Component;

class Detail extends Component
{
    public ?Promotion $promotion = null;

    public $category;

    public $target_type = 'App\Models\Category';

    public $target_id;

    public function mount()
    {
        $this->category = \App\Models\Category::where('id', $this->promotion->category_id)->first();
    }

    #[Computed]
    public function options()
    {
        return match ($this->target_type) {
            \App\Models\Category::class => \App\Models\Category::where('module', 'menu')->get(),
            \App\Models\Tenant::class => \App\Models\Tenant::all(),
            \App\Models\TenantMenu::class => \App\Models\TenantMenu::all(),
            default => [],
        };
    }

    public function rules()
    {
        return [
            'target_id' => 'required',
            'target_type' => 'required',
        ];
    }

    public function save()
    {
        $this->validate();

        \App\Models\PromotionMenu::create([
            'promotion_id' => $this->promotion->id,
            'promoable_type' => $this->target_type,
            'promoable_id' => $this->target_id,
        ]);

        $this->reset('target_id');
        $this->promotion->load('promotionMenus');
    }

    public function removeTarget($id)
    {
        $menuPromo = \App\Models\PromotionMenu::where('id', $id)->first();
        $menuPromo->delete();
        $this->promotion->load('promotionMenus');
    }

    public function render()
    {
        return view('livewire.promotion.detail', [
            'title' => 'Detail Promotion',
            'subheading' => 'Add and delete promotion menus',
        ]);
    }
}
