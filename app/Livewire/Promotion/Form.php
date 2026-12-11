<?php

namespace App\Livewire\Promotion;

use App\Models\Promotion;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public Promotion $promotion;

    public $category_id;

    public $title;

    public $slug;

    public $description;

    public $promo_type = 'percentage';

    public $value;

    public $image;

    public $currentImage;

    public $imageDelete = false;

    public $photo;

    // public $start_date;
    // public $end_date;
    public $date_range;

    public $is_active = true;

    public $tenant;

    public function mount(Promotion $promotion)
    {
        $this->promotion = $promotion;

        $slug = session()->pull('tenant_slug');
        if ($slug) {
            $this->tenant = \App\Models\Tenant::where('slug', $slug)->first();
            // dd($this->tenant);
        }

        if ($promotion->exists) {
            $this->category_id = $this->promotion->category_id;
            $this->title = $this->promotion->title;
            $this->slug = $this->promotion->slug;
            $this->description = $this->promotion->description;
            $this->promo_type = $this->promotion->promo_type;
            $this->value = $this->promotion->value;
            $this->currentImage = $this->promotion->getFirstMedia('image')?->getUrl();
            $this->currentImage = $this->promotion->getFirstMedia('image')?->getUrl();
            $this->photo = $this->promotion->photo;
            // $this->start_date = $this->promotion->start_date;
            // $this->end_date = $this->promotion->end_date;
            $this->date_range = [
                'start' => $this->promotion->start_date,
                'end' => $this->promotion->end_date,
            ];
            $this->is_active = $this->promotion->is_active;
        }
    }

    #[Computed()]
    public function categories()
    {
        return \App\Models\Category::where('module', 'promotion')->get();
    }

    public function rules()
    {
        return [
            'title' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'promo_type' => 'required|in:percentage,fixed_amount',
            'value' => 'required|numeric|min:0',
            'description' => 'required',
            'image' => 'nullable|mimes:jpg,png,jpeg|max:10240',
            'date_range' => 'required',
            'date_range.start' => 'required|date',
            'date_range.end' => 'required|date|after:date_range.start',
            'is_active' => 'boolean',
        ];
    }

    public function save()
    {
        $this->validate();
        // dd($this->date_range);

        $promotion = \App\Models\Promotion::updateOrCreate([
            'id' => $this->promotion?->id,
        ], [
            'title' => $this->title,
            'category_id' => $this->category_id,
            'promo_type' => $this->promo_type,
            'value' => $this->value,
            'description' => $this->description,
            'start_date' => $this->date_range['start'],
            'end_date' => $this->date_range['end'],
            'is_active' => $this->is_active,
        ]);

        if ($this->imageDelete) {
            $promotion->clearMediaCollection('image');
        }

        if ($this->image && ! is_string($this->image)) {
            $promotion->clearMediaCollection('image');
            $promotion->addMedia($this->image)->toMediaCollection('image');
        }

        if ($this->tenant) {
            // $promotion->tenants()->attach($this->tenant->id);
            $promotion->save();

            $tenant = \App\Models\PromotionMenu::updateOrCreate([
                'promotion_id' => $promotion->id,
                'promoable_type' => 'promo_toko',
                'promoable_id' => $this->tenant->id,
            ]);

            $targetTenant = $this->tenant;

            $this->reset();

            return $this->redirect(route('tenant.detail', $targetTenant), navigate: true);
        }

        $this->reset();

        return $this->redirect(route('promotion.detail', $promotion), navigate: true);
    }

    public function deleteImage()
    {
        if ($this->image) {
            $this->image = null;
        }

        $this->imageDelete = true;
        $this->currentImage = null;
    }

    public function render()
    {
        return view('livewire.promotion.form', [
            'page_heading' => 'Create or update promo',
        ]);
    }
}
