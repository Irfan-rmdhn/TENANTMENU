<?php

namespace App\Livewire\Promotion;

use App\Models\Promotion;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Main extends Component
{
    use WithPagination;

    public $row_status = [];

    #[Computed]
    public function promotions()
    {
        // \App\Models\Promotion::latest()->get()->each(function ($item) {
        //     $item->clearMediaCollection();
        // });

        return \App\Models\Promotion::latest()->paginate(8);
    }

    public function toggleStatus($id)
    {
        $promotion = \App\Models\Promotion::findOrFail($id);
        $promotion->update([
            'is_active' => $promotion->is_active == 0 ? 1 : 0,
        ]);
    }

    public function delete($id)
    {
        $promotion = \App\Models\Promotion::findOrFail($id);

        $promotion->clearMediaCollection('promotion');
        $promotion->qrCodes()->delete();
        $promotion->tags()->detach();
        $promotion->promotionMenus()->delete();

        $promotion->delete();
    }

    public function updatedRowStatus($val, $key)
    {
        $promotion = Promotion::findOrFail($key);
        $promotion->is_active = $val;

        try {
            $promotion->save();

            $status = $val ? 'Aktif' : 'Tidak aktif';

            Flux::toast("Promosi {$promotion->name} {$status}", 'Promosi berhasil diupdate', variant: 'success');
        } catch (\Exception $e) {
            Flux::toast($e->getMessage(), 'Error', variant: 'error');
        }
    }

    public function render()
    {
        $this->row_status = $this->promotions->pluck('is_active', 'id');

        return view('livewire.promotion.main', [
            'title' => 'Manajemen Promotion',
            'subheading' => 'List of Promotion',
        ]);
    }
}
