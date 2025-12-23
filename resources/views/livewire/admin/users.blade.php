<div>
    <!-- Bagian Header: Judul dan Tombol Aksi Utama -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-bold">Kelola User</h2>
            <p class="text-sm text-gray-500">Manajemen pengguna dan hak akses</p>
        </div>
        <div class="flex gap-2">
            <button wire:click="syncTteStatus" wire:loading.attr="disabled"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2">
                <svg wire:loading.remove wire:target="syncTteStatus" class="w-5 h-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                    </path>
                </svg>
                <svg wire:loading wire:target="syncTteStatus" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                Sync TTE
            </button>
            <button wire:click="openCreateModal"
                class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Tambah User
            </button>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-lg flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Input Pencarian: Mencari berdasarkan nama atau email -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-gray-100 mb-6 transition-all hover:shadow-md">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400 group-focus-within:text-primary-500 transition-colors" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="text"
                class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white text-sm transition-all placeholder-gray-400"
                placeholder="Cari user berdasarkan nama, email, atau NIK...">
        </div>
    </div>

    <!-- Tampilan Kartu untuk Mobile -->
    <div class="grid grid-cols-1 gap-4 mb-6 md:hidden">
        @forelse($users as $user)
            <div wire:key="user-mobile-{{ $user->id }}"
                class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:border-primary-200 transition-all active:scale-[0.98]">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-12 h-12 bg-gradient-to-br from-primary-500 to-primary-600 text-white rounded-2xl flex items-center justify-center font-bold text-lg shadow-lg shadow-primary-100 uppercase">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="font-bold text-gray-900 truncate">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ $user->email }}</div>
                        </div>
                    </div>
                    @if($user->role === 'superuser')
                        <span
                            class="bg-purple-100 text-purple-700 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider">Superadmin</span>
                    @elseif($user->role === 'admin')
                        <span
                            class="bg-blue-100 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider">Admin</span>
                    @else
                        <span
                            class="bg-gray-100 text-gray-700 text-[10px] font-bold px-2 py-1 rounded-lg uppercase tracking-wider">User</span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 py-4 border-y border-gray-50 mb-4">
                    <div>
                        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">NIK</div>
                        <div class="text-sm font-mono text-gray-700">{{ $user->nik ?: '-' }}</div>
                    </div>
                    <div>
                        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">TTE Status</div>
                        @if($user->tte_status === 'ACTIVE' || $user->tte_status === 'Active')
                            <span class="text-green-600 text-sm font-bold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> ACTIVE
                            </span>
                        @elseif($user->tte_status === 'EXPIRED')
                            <span class="text-red-500 text-sm font-bold flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span> EXPIRED
                            </span>
                        @elseif($user->tte_status)
                            <span class="text-gray-600 text-sm font-bold">{{ $user->tte_status }}</span>
                        @else
                            <span class="text-gray-300 text-sm italic">-</span>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-between mt-2">
                    <div class="flex items-center gap-3">
                        @if($user->role !== 'superuser')
                            <button wire:click="toggleStatus({{ $user->id }})"
                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $user->is_active ? 'bg-green-500' : 'bg-gray-200' }}">
                                <span
                                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $user->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                            </button>
                            <span class="text-xs font-medium text-gray-500">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        @else
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></div>
                                <span class="text-[10px] font-bold text-blue-600 uppercase">Sistem Locked</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex gap-1">
                        <button wire:click="openEditModal({{ $user->id }})"
                            class="p-2.5 bg-gray-50 text-primary-600 hover:bg-primary-50 rounded-xl transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                </path>
                            </svg>
                        </button>
                        @if($user->id !== auth()->id())
                            <button wire:click="delete({{ $user->id }})" wire:confirm="Yakin ingin menghapus user ini?"
                                class="p-2.5 bg-gray-50 text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        @endif
                                @if(auth()->user()->isSuperuser())
                                    <a href="{{ route('admin.impersonate', $user->id) }}"
                                        onclick="return confirm('Apakah Anda yakin ingin login sebagai {{ $user->name }}?')"
                                        class="p-2.5 bg-gray-50 text-purple-500 hover:bg-purple-50 rounded-xl transition-all"
                                        title="Login Sebagai">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013-3h7v1">
                                            </path>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
            <div class="bg-white p-12 rounded-2xl border border-dashed border-gray-200 text-center">
                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <p class="text-gray-500 font-medium">Tidak ada user ditemukan.</p>
            </div>
        @endforelse
    </div>

    <!-- Tabel Daftar User (Desktop) -->
    <div
        class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all hover:shadow-md">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead
                    class="text-[10px] text-gray-400 font-bold uppercase tracking-widest bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5">User</th>
                        <th class="px-6 py-5">Role</th>
                        <th class="px-6 py-5">NIK</th>
                        <th class="px-6 py-5">TTE Status</th>
                        @if(auth()->user()->isSuperuser())
                            <th class="px-6 py-5">Sisa Kuota</th>
                        @endif
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="px-8 py-4">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-10 h-10 bg-gray-50 text-gray-600 rounded-xl flex items-center justify-center font-bold text-sm border border-gray-100">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900">
                                            {{ $user->name }}</div>
                                        <div class="text-[11px] text-gray-400 font-medium tracking-tight uppercase">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($user->role === 'superuser')
                                    <span
                                        class="bg-purple-50 text-purple-700 text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider border border-purple-100">Superadmin</span>
                                @elseif($user->role === 'admin')
                                    <span
                                        class="bg-blue-50 text-blue-700 text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider border border-blue-100">Admin</span>
                                @else
                                    <span
                                        class="bg-gray-100 text-gray-600 text-[10px] font-bold px-3 py-1.5 rounded-full uppercase tracking-wider border border-gray-200">User</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600 font-mono text-xs">
                                {{ $user->nik ?: '-' }}
                            </td>
                            <td class="px-6 py-4">
                                @if($user->tte_status === 'ACTIVE' || $user->tte_status === 'Active')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-[10px] font-bold border border-green-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> ACTIVE
                                    </span>
                                @elseif($user->tte_status === 'EXPIRED')
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-50 text-red-700 text-[10px] font-bold border border-red-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> EXPIRED
                                    </span>
                                @elseif($user->tte_status)
                                    <span class="text-gray-600 text-[11px] font-medium">{{ $user->tte_status }}</span>
                                @else
                                    <span class="text-gray-300 italic">-</span>
                                @endif
                            </td>
                            @if(auth()->user()->isSuperuser())
                                <td class="px-6 py-4">
                                    <div class="text-gray-900 font-bold text-xs">
                                        {{ \Illuminate\Support\Number::fileSize($user->documents_sum_file_size ?? 0) }}</div>
                                    <div class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Total Kuota
                                    </div>
                                </td>
                            @endif
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="flex items-center mr-2">
                                        @if($user->role !== 'superuser')
                                            <button wire:click="toggleStatus({{ $user->id }})"
                                                class="relative inline-flex h-4 w-8 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none {{ $user->is_active ? 'bg-green-500' : 'bg-gray-200' }}"
                                                title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <span
                                                    class="pointer-events-none inline-block h-3 w-3 transform rounded-full bg-white shadow-sm ring-0 transition duration-200 ease-in-out {{ $user->is_active ? 'translate-x-4' : 'translate-x-0' }}"></span>
                                            </button>
                                        @else
                                            <div
                                                class="px-2 py-1 bg-gray-50 text-gray-400 rounded-md text-[9px] font-bold uppercase border border-gray-100">
                                                System</div>
                                        @endif
                                    </div>
                                    <button wire:click="openEditModal({{ $user->id }})"
                                        class="p-2 text-gray-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition-all"
                                        title="Edit User">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </button>
                                    @if($user->id !== auth()->id())
                                        <button wire:click="delete({{ $user->id }})"
                                            wire:confirm="Yakin ingin menghapus user ini?"
                                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all"
                                            title="Hapus User">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    @endif
                                    @if(auth()->user()->isSuperuser())
                                        <a href="{{ route('admin.impersonate', $user->id) }}"
                                            onclick="return confirm('Apakah Anda yakin ingin login sebagai {{ $user->name }}?')"
                                            class="p-2 text-gray-400 hover:text-purple-600 hover:bg-purple-50 rounded-lg transition-all"
                                            title="Login Sebagai">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013-3h7v1">
                                                </path>
                                            </svg>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-8 py-20 text-center">
                                <div
                                    class="w-20 h-20 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">Tidak ada user ditemukan</h3>
                                <p class="text-sm text-gray-500">Coba kata kunci pencarian yang lain.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-100 bg-gray-50/30">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Modal Form: Digunakan untuk Tambah atau Edit User -->
    @if($showModal)
        <div x-data="{ open: false }" x-init="$nextTick(() => open = true)" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <!-- Overlay Backdrop -->
            <div x-show="open" 
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="$wire.set('showModal', false)"
                 class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-all"></div>
            
            <!-- Modal Content -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden z-10 transition-all">
                <!-- Header Modal -->
                <div class="px-8 py-6 bg-gradient-to-r from-primary-600 to-primary-700 text-white flex justify-between items-center">
                    <div>
                        <h3 class="text-xl font-bold">{{ $isEditMode ? 'Edit User' : 'Tambah User Baru' }}</h3>
                        <p class="text-xs text-primary-100 mt-1 opacity-80">{{ $isEditMode ? 'Perbarui informasi akun user' : 'Daftarkan user baru ke sistem' }}</p>
                    </div>
                    <button wire:click="$set('showModal', false)" class="p-2 hover:bg-white/10 rounded-xl transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-8">
                    <div class="space-y-5">
                        <!-- Input Nama Lengkap -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Nama Lengkap</label>
                            <input type="text" wire:model="name"
                                class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white text-sm transition-all placeholder-gray-400">
                            @error('name') <span class="text-red-500 text-[10px] font-bold mt-1 block px-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Input Email -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Alamat Email</label>
                            <input type="email" wire:model="email"
                                class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white text-sm transition-all placeholder-gray-400">
                            @error('email') <span class="text-red-500 text-[10px] font-bold mt-1 block px-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Input NIK -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">NIK (16 Digit)</label>
                            <input type="text" wire:model="nik" maxlength="16"
                                class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white text-sm transition-all placeholder-gray-400 font-mono tracking-widest"
                                placeholder="0000 0000 0000 0000">
                            @error('nik') <span class="text-red-500 text-[10px] font-bold mt-1 block px-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Input Password -->
                        <div>
                            <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">
                                Password {{ $isEditMode ? '(Opsional)' : '' }}
                            </label>
                            <input type="password" wire:model="password"
                                class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white text-sm transition-all placeholder-gray-400"
                                placeholder="{{ $isEditMode ? 'Kosongkan jika tidak diubah' : '••••••••' }}">
                            @error('password') <span class="text-red-500 text-[10px] font-bold mt-1 block px-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Pilihan Role dan Status Aktif -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-2 px-1">Role</label>
                                <select wire:model="role"
                                    class="w-full px-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white text-sm transition-all cursor-pointer">
                                    <option value="user">User</option>
                                    @if(auth()->user()->role === 'superuser')
                                        <option value="admin">Admin</option>
                                        <option value="superuser">Super Admin</option>
                                    @endif
                                </select>
                            </div>
                            <div class="flex flex-col justify-end">
                                <label class="p-3 bg-gray-50 rounded-xl flex items-center gap-3 cursor-pointer hover:bg-gray-100 transition-colors group">
                                    <div class="relative inline-flex items-center">
                                        <input type="checkbox" wire:model="is_active" class="sr-only peer">
                                        <div class="w-10 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500 transition-all"></div>
                                    </div>
                                    <span class="text-sm font-bold text-gray-600 group-hover:text-gray-900 transition-colors">Status Aktif</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Modal -->
                    <div class="mt-10 flex gap-3">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="flex-1 px-6 py-3.5 text-sm font-bold text-gray-500 bg-gray-50 hover:bg-gray-100 rounded-2xl transition-all active:scale-95">
                            BATAL
                        </button>
                        <button type="submit"
                            class="flex-[2] px-6 py-3.5 text-sm font-bold text-white bg-primary-600 hover:bg-primary-700 shadow-lg shadow-primary-200 rounded-2xl transition-all active:scale-95 flex items-center justify-center gap-2">
                            <span wire:loading.remove wire:target="save">SIMPAN PERUBAHAN</span>
                            <span wire:loading wire:target="save" class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                MEMPROSES...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif


</div>