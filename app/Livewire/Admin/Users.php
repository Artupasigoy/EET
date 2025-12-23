<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $isEditMode = false;
    public $userIdBeingEdited = null;

    // Form Fields
    public $name = '';
    public $email = '';
    public $password = ''; // Optional on edit
    public $nik = '';
    public $role = 'user';
    public $is_active = true;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $user = User::findOrFail($id);
        $this->userIdBeingEdited = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->nik = $user->nik;
        $this->role = $user->role;
        $this->is_active = $user->is_active;
        $this->password = ''; // Reset password field
        
        $this->isEditMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . ($this->userIdBeingEdited ?? 'NULL'),
            'nik' => 'nullable|string|size:16|unique:users,nik,' . ($this->userIdBeingEdited ?? 'NULL'),
            'role' => 'required|in:superuser,user',
        ];

        if (!$this->isEditMode) {
            $rules['password'] = 'required|min:6';
        } else {
            $rules['password'] = 'nullable|min:6';
        }

        $this->validate($rules);

        if ($this->isEditMode) {
            $user = User::findOrFail($this->userIdBeingEdited);
            $data = [
                'name' => $this->name,
                'email' => $this->email,
                'nik' => $this->nik ?: null,
                'role' => $this->role,
                'is_active' => $this->is_active ? true : false,
            ];
            
            if (!empty($this->password)) {
                $data['password'] = Hash::make($this->password);
            }

            $user->update($data);
            session()->flash('success', 'User berhasil diperbarui.');
        } else {
            User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'nik' => $this->nik ?: null,
                'role' => $this->role,
                'is_active' => $this->is_active ? true : false,
            ]);
            session()->flash('success', 'User baru berhasil dibuat.');
        }

        $this->showModal = false;
        $this->resetForm();
    }

    public function delete($id)
    {
        if ($id === auth()->id()) {
            $this->dispatch('error', 'Tidak dapat menghapus akun sendiri.');
            return;
        }

        User::findOrFail($id)->delete();
        session()->flash('success', 'User berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        if ($id === auth()->id()) return;
        
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();
    }

    private function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->nik = '';
        $this->role = 'user';
        $this->is_active = true;
        $this->userIdBeingEdited = null;
        $this->resetErrorBag();
    }

    public function render()
    {
        $users = User::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.users', [
            'users' => $users
        ])->title('Kelola User - E-Signature BSRE');
    }
}
