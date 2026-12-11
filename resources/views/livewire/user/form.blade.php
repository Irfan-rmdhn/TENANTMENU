<flux:modal x-on:close="$wire.clearForm()" name="create-user" class="md:w-96">
    <form wire:submit.live="save" class="space-y-6">
        <div>
            <flux:heading size="lg">Simpan User</flux:heading>
        </div>

        <flux:separator />

        <flux:input label="Name" wire:model="name" />

        <flux:input type="email" wire:model="email" label="Email" />

        {{-- @if (!$is_edit)
                <flux:input type="password" wire:model="password" label="Password" />
                <flux:input type="password" wire:model="password_confirmation" label="Konfirmasi password" />
        @endif --}}

        <flux:input type="password" wire:model="password" label="Password" />
        <flux:input type="password" wire:model="password_confirmation" label="Konfirmasi password" />

        <flux:select label="Role" wire:model="role" placeholder="Choose role">
            @foreach ($this->roles as $role)
                <flux:select.option value="{{ $role->name }}">{{ str($role->name)->headline() }}</flux:select.option>
            @endforeach
        </flux:select>
        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">Simpan</flux:button>
        </div>
    </form>
</flux:modal>
