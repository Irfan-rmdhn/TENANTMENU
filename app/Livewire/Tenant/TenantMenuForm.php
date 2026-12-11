<?php

namespace App\Livewire\Tenant;

use App\Models\Tag;
use App\Models\Tenant;
use App\Models\TenantMenu;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class TenantMenuForm extends Component
{
    use WithFileUploads;

    public ?Tenant $tenant = null;

    public ?TenantMenu $menu = null;

    public $is_edit = false;

    public $tenant_id;

    public $name;

    public $category_id;

    public $description;

    public $media_type = 'image';

    public $price = 0;

    // public $tags = [];

    public $images;

    // public $media_path = [];

    public $video;

    public $is_available = true;

    public $is_video_enabled = true;

    public $video_to_delete = null;

    public $is_images_enabled = [];

    public $new_images_enabled = [];

    public function mount($tenant = null, $menu = null)
    {
        // dd($tenant->id);
        if ($tenant && $tenant->exists) {
            $this->tenant = $tenant;
        }

        if ($menu && $menu->exists) {
            $this->is_edit = true;
            $this->menu = $menu;
            $this->name = $this->menu->name;
            $this->category_id = $this->menu->category_id;
            $this->description = $this->menu->description;
            $this->price = $this->menu->price;

            $videoMedia = $menu->getFirstMedia('video');
            if ($videoMedia) {
                $this->video = $videoMedia->getUrl();
                $this->is_video_enabled = (bool) $videoMedia->getCustomProperty('is_enable', true);
            }

            foreach ($menu->getMedia('images') as $media) {
                $this->images[] = [
                    'id' => $media->id,
                    'url' => $media->getUrl(),
                    'thumbnails' => $media->getUrl('thumbnails-resized'),
                ];

                $this->is_images_enabled[$media->id] = (bool) $media->getCustomProperty('is_enable', true);
            }

            $this->selectedTags = $this->menu->tags->pluck('id')->map(fn($id) => (string)$id)->toArray();
            // $this->selectedTags = Tag::whereIn('id', $selectedTags)->get();
            // dd($this->selectedTags);

        } else {
            $this->menu = new \App\Models\TenantMenu;
            $this->is_edit = false;
            $this->images = [];
        }
    }

    #[On('edit-menu-form')]
    public function editMenu($id)
    {
        $menu = \App\Models\TenantMenu::where('id', $id)->first();
        // dd($menu);
    }

    #[Computed()]
    public function categories()
    {
        return \App\Models\Category::where('module', 'menu')->get();
    }

    public function clearForm()
    {
        $this->reset(['name', 'category_id', 'description', 'media_type', 'price', 'is_available', 'images', 'video', 'tenant_id']);
    }

    public function isGlobal()
    {
        return $this->tenant === null || ! $this->tenant->exists;
    }

    #[Computed()]
    public function tenants()
    {
        return \App\Models\Tenant::all();
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'is_available' => 'boolean',
            'video' => is_object($this->video) ? 'nullable|mimes:mp4|max:10000' : 'nullable',
            'images' => 'array',
            'images.*' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (is_object($value)) {
                        $extension = strtolower($value->getClientOriginalExtension());
                        $allowedExtensions = ['png', 'jpg', 'jpeg', 'gif'];

                        if (! in_array($extension, $allowedExtensions)) {
                            $fail("File {$attribute} harus berupa gambar (png, jpg, jpeg, gif).");
                        }

                        $sizeInKb = $value->getSize() / 1024;
                        if ($sizeInKb > 10240) {
                            $fail("Ukuran gambar {$attribute} tidak boleh lebih dari 10MB.");
                        }
                    }
                },
            ],
        ];
    }

    public function removeImage($index)
    {
        $imageData = $this->images[$index];

        if (is_array($imageData) && isset($imageData['id'])) {
            $media = Media::find($imageData['id']);

            if ($media) {
                $media->delete();

                unset($this->is_images_enabled[$imageData['id']]);
            }
        }

        array_splice($this->images, $index, 1);
    }

    public function removeVideo()
    {
        if (is_string($this->video) && $this->is_edit) {
            $media = $this->menu->getFirstMedia('video');

            if ($media) {
                $this->video_to_delete = $media->id;
            }
        }

        $this->reset(['video', 'is_video_enabled']);
    }

    public function updatedImages()
    {
        foreach ($this->images as $key => $image) {
            if (is_object($image) && ! isset($this->new_images_enabled[$key])) {
                $this->new_images_enabled[$key] = true;
            }
        }
    }

    public function save()
    {
        $input = $this->validate();

        if ($this->video_to_delete) {
            $media = Media::find($this->video_to_delete);
            if ($media) {
                $media->delete();
            }

            $this->reset('video_to_delete');
        }

        $tenantMenu = \App\Models\TenantMenu::updateOrCreate(
            ['id' => $this->menu?->id],
            [
                'tenant_id' => $this->isGlobal() ? $this->tenant_id : $this->tenant->id,
                'name' => $this->name,
                'category_id' => $this->category_id,
                'description' => $this->description,
                'price' => $this->price,
                'is_available' => true,
            ]
        );

        $tenantMenu->tags()->sync($this->selectedTags);

        if ($this->video) {
            if (is_object($this->video)) {
                $tenantMenu->clearMediaCollection('video');
                $tenantMenu->addMedia($this->video)->withCustomProperties(['is_enable' => (bool) $this->is_video_enabled])->toMediaCollection('video');
            } else {
                $media = $tenantMenu->getFirstMedia('video');
                if ($media) {
                    $media->setCustomProperty('is_enable', (bool) $this->is_video_enabled);
                    $media->save();
                }
            }
        }

        foreach ($this->images as $key => $image) {
            if (is_object($image)) {
                $status = $this->new_images_enabled[$key] ?? true;
                $tenantMenu->addMedia($image)->withCustomProperties(['is_enable' => $status])->toMediaCollection('images');
            } elseif (is_array($image)) {
                $media = Media::find($image['id']);
                if ($media) {
                    $media->setCustomProperty('is_enable', (bool) $this->is_images_enabled[$image['id']]);
                    $media->save();
                }
            }
        }

        $this->clearForm();
        $this->dispatch('refresh-table-tenant-menu', message: 'Menu Tenant Berhasil Disimpan.');
        $this->redirect('/backoffice/tenant/'.$this->tenant?->slug);

        // return back();
    }

    public function render()
    {
        return view('livewire.tenant.tenant-menu-form', [
            'title' => ($this->is_edit ? 'Update' : 'New').' Tenant Menu',
            'subheading' => 'Pembuatan/Update Menu Tenant '.$this->tenant?->name,
        ]);
    }

    public $search_tag = '';

    public $selectedTags = [];

    #[Computed]
    public function tags()
    {
        return \App\Models\Tag::query()
            ->where('name', 'like', '%'.trim($this->search_tag).'%')
            ->limit(20)->get()
            ->when(blank($this->search_tag) && $this->selectedTags, function ($results) {
                return \App\Models\Tag::query()
                    ->whereIn('id', $this->selectedTags)
                    ->whereNotIn('id', $results->pluck('id'))
                    ->get()->merge($results);
            })
            ->shuffle();
    }

    public function createTag()
    {
        $tag = Tag::updateOrCreate([
            'name' => $this->search_tag,
        ], [
            'name' => $this->search_tag,
        ]);

        $this->selectedTags[] = $tag->id;

        $this->search_tag = '';
    }
}
