<?php

namespace App\Livewire\Tenant;

use App\Models\Tenant;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Detail extends Component
{
    use WithPagination;

    public Tenant $tenant;

    public $menu_id = null;

    public $DataMenuToDelete = null;

    public $tab {
        get => cache()->get(Auth::id().'-tenant-tab', 'menu');
        set => cache()->put(Auth::id().'-tenant-tab', $value);
    }

    // public function mount($tenant)
    // {
    //     $this->tenant = Tenant::where('slug', $tenant)->first();
    // }

    #[On('refresh-table-tenant-menu')]
    public function refreshTable($message)
    {
        if ($message) {
            Flux::toast(
                heading: 'Berhasil!',
                text: $message,
                variant: 'success'
            );
        }
        $this->render();
    }

    public function showMenu($id)
    {
        $menu = \App\Models\TenantMenu::find($id);
        $is_available = $menu->is_available === 1 ? 0 : 1;
        $menu->update([
            'is_available' => $is_available,
        ]);

        $message = $menu->is_available === 1 ? 'Menu Berhasil Diaktifkan' : 'Menu Berhasil Dinonaktifkan';

        $this->refreshTable($message);
    }

    public function confirmDelete($id = null)
    {
        $menu = \App\Models\TenantMenu::where('id', $id)->first();
        $this->menu_id = $menu->id;
        $this->DataMenuToDelete = $menu;
        $this->modal('delete-menu')->show();
    }

    public function delete()
    {
        $menu = \App\Models\TenantMenu::where('id', $this->menu_id)->first();

        if ($menu) {
            $menu->clearMediaCollection('images');
            $menu->clearMediaCollection('video');

            $menu->qrCodes()->delete();

            $menu->delete();
            $this->reset(['menu_id', 'DataMenuToDelete']);
            $this->refreshTable('Menu Berhasil Dihapus.');
            $this->modal('delete-menu')->close();
        }
    }

    public function render()
    {
        return view('livewire.tenant.detail', [
            'title' => 'Detail Tenant',
            'subheading' => 'Tenant '.$this->tenant?->name,
        ]);
    }

    #[Computed()]
    public function getMenusProperty()
    {
        return $this->tenant->menus()->paginate(6);
    }

    public function createPromotion()
    {
        session()->flash('tenant_slug', $this->tenant->slug);

        return redirect()->route('promotion.form');
    }

    public function editPromotion($id)
    {
        $promo = \App\Models\Promotion::find($id);

        session()->flash('tenant_slug', $this->tenant->slug);

        return redirect()->route('promotion.edit', $promo);
    }

    #[Computed]
    public function promotions()
    {
        return \App\Models\Promotion::whereHas('promotionMenus', function ($q) {
            $q->where('promoable_type', 'promo_toko')
                ->where('promoable_id', $this->tenant->id);
        })->latest()->paginate(6);
    }

    // update promotion status
    public function togglePromotionStatus($id)
    {
        $promotion = \App\Models\Promotion::findOrFail($id);

        $promotion->update([
            'is_active' => ! $promotion->is_active,
        ]);

        \Flux\Flux::toast(
            heading: 'Berhasil!',
            text: "Status promo {$promotion->name} diperbarui.",
            variant: 'success'
        );
    }

    // delete promotion
    public function deletePromotion($id)
    {
        $promotion = \App\Models\Promotion::findOrFail($id);

        $promotion->clearMediaCollection('promotion');
        $promotion->qrCodes()->delete();
        $promotion->tags()->detach();
        $promotion->promotionMenus()->delete();

        $promotion->delete();

        \Flux\Flux::toast(
            heading: 'Berhasil!',
            text: "Promo {$promotion->name} dihapus.",
            variant: 'success'
        );
    }
}
