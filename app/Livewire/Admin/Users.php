<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class Users extends Component
{
    use WithPagination, AuthorizesRequests;

    // Properti pencarian dan modal
    public $search = '';
    public $showModal = false;
    public $isEditMode = false;
    public $userIdBeingEdited = null;

    // Field Form untuk User
    public $name = '';
    public $email = '';
    public $password = ''; // Opsional saat edit
    public $nik = '';
    public $role = User::ROLE_USER;
    public $is_active = true;

    /**
     * Inisialisasi komponen, pastikan hanya admin yang bisa akses.
     */
    public function mount()
    {
        $this->authorize('view-admin');
    }

    /**
     * Reset pagination saat pencarian diperbarui.
     */
    public function updatedSearch()
    {
        $this->resetPage();
    }

    /**
     * Buka modal untuk tambah user baru.
     */
    public function openCreateModal()
    {
        $this->authorize('view-admin');
        $this->resetForm();
        $this->isEditMode = false;
        $this->showModal = true;
    }

    /**
     * Buka modal untuk edit user yang sudah ada.
     */
    public function openEditModal($id)
    {
        $this->authorize('view-admin');
        $user = User::findOrFail($id);

        $this->authorize('update', $user);

        $this->userIdBeingEdited = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->nik = $user->nik;
        $this->role = $user->role;
        $this->is_active = $user->is_active;
        $this->password = ''; // Kosongkan password saat baru buka modal edit

        $this->isEditMode = true;
        $this->showModal = true;
    }

    /**
     * Simpan data user (Tambah atau Update).
     */
    public function save()
    {
        $this->authorize('view-admin');

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . ($this->userIdBeingEdited ?? 'NULL'),
            'nik' => 'nullable|string|size:16|unique:users,nik,' . ($this->userIdBeingEdited ?? 'NULL'),
            'role' => 'required|in:superuser,admin,user',
        ];

        if (!$this->isEditMode) {
            $rules['password'] = 'required|min:6';
        } else {
            $rules['password'] = 'nullable|min:6';
        }

        $this->validate($rules);

        // Validasi tambahan untuk role: Admin hanya bisa membuat user dengan role 'user'.
        if (!auth()->user()->isSuperuser()) {
            if ($this->role !== User::ROLE_USER) {
                $this->dispatch('error', 'Anda hanya dapat membuat/mengubah role User.');
                return;
            }
        }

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

    /**
     * Hapus user dari sistem.
     */
    public function delete($id)
    {
        $this->authorize('view-admin');

        if ($id === auth()->id()) {
            $this->dispatch('error', 'Tidak dapat menghapus akun sendiri.');
            return;
        }

        $user = User::findOrFail($id);
        $this->authorize('delete', $user);

        // Keamanan: Jangan hapus Super Admin terakhir.
        if ($user->isSuperuser() && User::where('role', User::ROLE_SUPERUSER)->count() <= 1) {
            $this->dispatch('error', 'Tidak dapat menghapus Super Admin terakhir.');
            return;
        }

        $user->delete();
        session()->flash('success', 'User berhasil dihapus.');
    }

    /**
     * Aktifkan atau nonaktifkan status user.
     */
    public function toggleStatus($id)
    {
        $this->authorize('view-admin');

        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        if ($user->id === auth()->id()) {
            $this->dispatch('error', 'Tidak dapat menonaktifkan diri sendiri.');
            return;
        }

        $user->is_active = !$user->is_active;
        $user->save();
    }

    /**
     * Reset field form ke kondisi awal.
     */
    private function resetForm()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->nik = '';
        $this->role = User::ROLE_USER;
        $this->is_active = true;
        $this->userIdBeingEdited = null;
        $this->resetErrorBag();
    }

    /**
     * Sinkronisasi status TTE user dari BSrE berdasarkan NIK.
     */
    public function syncTteStatus(\App\Services\BsreService $bsreService)
    {
        $this->authorize('view-admin');

        $users = User::whereNotNull('nik')->where('nik', '!=', '')->get();
        $updatedCount = 0;
        $failedCount = 0;

        foreach ($users as $user) {
            if (strlen($user->nik) < 16)
                continue;

            $result = $bsreService->checkUserStatus($user->nik);

            if ($result['success'] && isset($result['data'])) {
                $status = $result['data']['status'] ?? $result['data']['status_user'] ?? 'UNKNOWN';
                $user->update(['tte_status' => $status]);
                $updatedCount++;
            } else {
                $failedCount++;
            }
        }

        $message = "Sinkronisasi selesai. {$updatedCount} user diperbarui.";
        if ($failedCount > 0) {
            $message .= " {$failedCount} gagal dicek (mungkin NIK tidak terdaftar di BSrE).";
        }

        session()->flash('success', $message);
    }

    /**
     * Render view kelola user dengan pencarian dan total penyimpanan.
     */
    public function render()
    {
        $users = User::withSum('documents', 'file_size')
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.users', [
            'users' => $users
        ])->title('Kelola User - E-Signature BSRE');
    }
}
