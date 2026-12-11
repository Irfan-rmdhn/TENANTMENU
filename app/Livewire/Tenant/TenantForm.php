<?php

namespace App\Livewire\Tenant;

use App\Models\Category;
use App\Models\Tenant;
use Illuminate\Http\UploadedFile;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class TenantForm extends Component
{
    use WithFileUploads;

    public $name;

    public $slug;

    public $category_id;

    public $description;

    public $photo;

    public $whatsapp_number;

    public $tenant_id;

    public $is_active = true;

    public $is_edit = false;

    public function clearForm()
    {
        $this->reset();
    }

    #[Computed()]
    public function categories()
    {
        return Category::where('module', 'tenant')->get();
    }

    #[On('new-tenant')]
    public function showModal()
    {
        $this->modal('new-tenant')->show();
    }

    #[On('edit-tenant')]
    public function editTenant($slug)
    {
        $tenant = \App\Models\tenant::where('slug', $slug)->first();
        $this->tenant_id = $tenant->id;
        $this->name = $tenant->name;
        $this->slug = $tenant->slug;
        $this->category_id = $tenant->category_id;
        $this->description = $tenant->description;
        $this->photo = $tenant->photo;
        $this->whatsapp_number = str($tenant->whatsapp_number)->after('62')->toString();
        $this->is_active = (bool) $tenant->is_active;

        $this->is_edit = true;
        $this->modal('new-tenant')->show();
    }

    public function Rules(): array
    {
        return [
            'name' => 'required|string',
            // 'slug' => [
            //     'required',
            //     \Illuminate\Validation\Rule::unique('tenants', 'slug')->ignore($this->tenant_id),
            // ],
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable',
            'photo' => $this->photo instanceof TemporaryUploadedFile ? 'mimes:png,jpg,jpeg|image' : 'nullable',
            'whatsapp_number' => 'nullable|numeric|digits_between:9,15',
            'is_active' => 'nullable',
        ];
    }

    public function save()
    {
        $input = $this->validate();

        // photo url
        $photoUrl = null;

        if ($this->photo instanceof UploadedFile || $this->photo instanceof TemporaryUploadedFile) {
            $photoPath = $this->photo->store('tenants', 'public');
            $photoUrl = asset('storage/'.$photoPath);
        } elseif (is_string($this->photo)) {
            $photoUrl = $this->photo;
        }

        $whatsappNumber = $this->whatsapp_number;
        if (substr($whatsappNumber, 0, 2) !== '62') {
            $whatsappNumber = '62'.$whatsappNumber;
        }

        if ($this->tenant_id) {
            Tenant::updateOrCreate(
                [
                    'id' => $this->tenant_id,
                ],
                [
                    'whatsapp_number' => $whatsappNumber,
                    'category_id' => $this->category_id,
                    'description' => $this->description,
                    'is_active' => $this->is_active,
                    'photo' => $photoUrl,
                    // 'qr_code_path' => $qrUrl
                ]
            );
        } else {
            Tenant::create([
                'name' => $this->name,
                'whatsapp_number' => $whatsappNumber,
                'category_id' => $this->category_id,
                'description' => $this->description,
                'is_active' => $this->is_active,
                'photo' => $photoUrl,
            ]);
        }

        $this->reset();
        $this->modal('new-tenant')->close();
        $this->dispatch('refresh-table-tenant', message: 'Informasi Tenant Berhasil Disimpan.');
    }

    public function render()
    {
        return view('livewire.tenant.tenant-form');
    }
}
