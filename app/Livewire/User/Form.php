<?php

namespace App\Livewire\User;

use App\Actions\Fortify\PasswordValidationRules;
use Flux\Flux;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Form extends Component
{
    use PasswordValidationRules;

    public $name;

    public $email;

    public $password;

    public $password_confirmation;

    public $role = 'staff';

    public $is_edit = false;

    public $user_id;

    #[On('create-user')]
    public function showModalCreate()
    {
        Flux::modal('create-user')->show();
    }

    public function clearForm()
    {
        $this->reset();
    }

    #[Computed()]
    public function roles()
    {
        return Role::where('name', '!=', 'superadmin')->orderBy('name')->get();
    }

    #[On('edit-user')]
    public function edit($id)
    {
        if ($id == auth()->id()) {
            return $this->redirect(route('profile.edit'));
        }

        $user = \App\Models\User::find($id);
        $this->user_id = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->getRoleNames()->first();
        $this->password = '';
        $this->is_edit = true;

        Flux::modal('create-user')->show();
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'email' => [
                'required',
                'string',
                'email',
                Rule::unique('users', 'email')->ignore($this->user_id),
            ],
            // 'password' => $this->is_edit ? 'nullable' : $this->passwordRules(),
            'password' => $this->is_edit ? 'nullable|confirmed' : $this->passwordRules(),
            'role' => 'required',
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if (! empty($this->password)) {
            $data['password'] = Hash::make($this->password);
        }

        $user = \App\Models\User::updateOrCreate(
            [
                'id' => $this->user_id,
            ],
            $data
        );

        $user->syncRoles($this->role);
        $this->reset();
        $this->dispatch('reset-tabel-user');
        Flux::modal('create-user')->close();
    }

    public function render()
    {
        return view('livewire.user.form');
    }
}
