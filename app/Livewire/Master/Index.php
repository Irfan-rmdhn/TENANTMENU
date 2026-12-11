<?php

namespace App\Livewire\Master;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Flux\Flux;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public ?\App\Models\Category $category;

    public $module;

    public $heading;

    public $subheading;

    public $name;

    public $description;

    public $image;

    public $video;

    public $is_active = true;

    public $is_delete_image = false;

    public $is_delete_video = false;

    public function mount($module)
    {
        $this->module = $module;
        $this->heading = ucfirst($module);
        $this->subheading = $module;
        // dd($this->module);
    }

    public function refreshPage()
    {
        $this->reset(['name', 'description', 'image', 'is_active', 'category', 'video', 'is_delete_video', 'is_delete_image']);
        $this->resetPage();
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'description' => 'required',
            'image' => 'nullable|mimes:png,jpg,gif|max:10240',
            'video' => 'nullable|mimes:mp4|max:10240',
            'is_active' => 'boolean'
        ];
    }

    public function save()
    {
        $this->validate();

        $category = \App\Models\Category::updateOrCreate(
            [
                'id' => $this->category->id ?? null
            ],
            [
                'name' => $this->name,
                'description' => $this->description,
                'is_active' => $this->is_active,
                'module' => $this->module
            ]
        );

        if ($this->is_delete_image && !$this->image) {
            $category->clearMediaCollection('image');
        }

        if ($this->is_delete_video && !$this->video) {
            $category->clearMediaCollection('video');
        }

        if ($this->image) {
            $category->clearMediaCollection('image');
            $category->addMedia($this->image)->toMediaCollection('image');
        }

        if ($this->video) {
            $category->clearMediaCollection('video');
            $category->addMedia($this->video)->toMediaCollection('video');
        }

        $this->refreshPage();
        Flux::modal('simpan-category')->close();
        Flux::toast(
            heading: 'Success.',
            text: 'Kategori berhasil disimpan.',
            variant: 'success'
        );
    }

    public function edit($id)
    {
        $this->category = \App\Models\Category::findOrFail($id);
        // dd($this->category->getFirstMediaUrl('video'));

        $this->name = $this->category->name;
        $this->description = $this->category->description;
        $this->is_active = $this->category->is_active;

        $this->image = null;
        $this->video = null;
        $this->is_delete_image = false;
        $this->is_delete_video = false;

        Flux::modal('simpan-category')->show();
    }

    public function deleteImage()
    {
        $this->image = null;
        $this->is_delete_image = true;
    }

    public function deleteVideo()
    {
        $this->video = null;
        $this->is_delete_video = true;
    }

    public function deleteCategory($id)
    {
        $cat = \App\Models\Category::findOrFail($id);

        $cat->clearMediaCollection('image');
        $cat->clearMediaCollection('video');

        $cat->qrCodes()->delete();
        $cat->hits()->delete();
        $cat->dailyHits()->delete();

        $cat->delete();

        Flux::toast(
            heading: 'Succcess',
            text: 'Kategori Berhasil Dihapus.',
            variant: 'success'
        );
    }

    public function render()
    {

        return view('livewire.master.index', [
            'items' => \App\Models\Category::where('module', $this->module)->latest()->paginate(6),
        ]);
    }
}
