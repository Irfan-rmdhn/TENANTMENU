<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use App\Services\AppSettingService;
use Flux\Flux;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class App extends Component
{
    use WithFileUploads;

    public array $settings = [];

    public array $app = [];

    public function mount(): void
    {
        $this->settings = Setting::where('setting_key', 'like', 'app_%')
            ->orderBy('id')
            ->get()
            ->map(fn ($setting) => [
                'label' => str($setting->description)
                    ->after('Application ')
                    ->title()
                    ->toString(),
                'key' => str($setting->setting_key)
                    ->after('app_')
                    ->toString(),
                'value' => $setting->setting_value,
            ])
            ->toArray();

        $this->app = collect($this->settings)
            ->pluck('value', 'key')
            ->toArray();
    }

    protected function rules(): array
    {
        $rules = [];

        foreach ($this->settings as $item) {
            $key = $item['key'];

            if (in_array($key, ['logo', 'favicon'])) {

                // HANYA validasi jika upload baru
                if (
                    isset($this->app[$key]) &&
                    $this->app[$key] instanceof TemporaryUploadedFile
                ) {
                    $rules["app.{$key}"] = [
                        'image',
                        'max:2048',
                    ];
                }

            } else {
                $rules["app.{$key}"] = ['nullable', 'string'];
            }
        }

        return $rules;
    }

    public function save(): void
    {
        $this->validate();

        try {
            foreach ($this->settings as $item) {
                $key = $item['key'];
                $value = $this->app[$key] ?? null;
                // Jika upload file
                if (in_array($key, ['logo', 'favicon'])) {

                    // HANYA proses jika benar-benar upload baru
                    if ($value instanceof TemporaryUploadedFile) {

                        $extension = $value->getClientOriginalExtension();
                        $filename = "app_{$key}.{$extension}";
                        $path = "app/{$filename}";

                        // Hapus file lama jika ada (opsional tapi rapi)
                        if (Storage::disk('public')->exists($path)) {
                            Storage::disk('public')->delete($path);
                        }

                        // Simpan dengan nama tetap (overwrite)
                        $value->storeAs('app', $filename, 'public');

                        // Simpan PATH, bukan URL
                        $value = $path;
                        $this->app[$key] = $value;
                    }
                }

                if ($key === 'qr') {
                    $value = url($value);
                    $this->app[$key] = $value;
                }

                Setting::where('setting_key', "app_{$key}")
                    ->update([
                        'setting_value' => $value,
                    ]);

                app(AppSettingService::class)->clearCache();
            }

            Flux::toast(variant: 'success', text: 'Pengaturan aplikasi berhasil disimpan.');
        } catch (\Exception $e) {
            Flux::toast(variant: 'danger', heading: 'Gagal menyimpan pengaturan aplikasi.', text: $e->getMessage(), duration: 30000);
        }
    }

    public function render()
    {
        return view('livewire.settings.app');
    }
}
