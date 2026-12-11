<?php

use App\Models\TenantMenu;
use App\Services\QrCodeService;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public TenantMenu $menu;

    public int $size = 200;

    public string $style = 'dot';

    public string $eye = 'rounded';

    public $footer;

    public $text;

    public function mount(TenantMenu $menu)
    {
        $this->text = "https://wa.me/{$menu->tenant->whatsapp_number}?text=";
        $this->text .= urlencode("Halo {$menu->tenant->name}, saya ingin memesan menu {$menu->name}");
    }

    #[Computed]
    public function qrCode()
    {
        $qr = QrCodeService::generateQr($this->text, $this->style, $this->eye, $this->size, $this->footer);

        return base64_encode($qr);
    }
};
?>

<div class="p-2 bg-white rounded-lg shadow">
    <img src="data:image/png;base64,{{ $this->qrCode }}" alt="QR Code" class="object-cover w-full h-full">
</div>
