<div>
    <!-- Header Halaman -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Log Aktivitas Sistem</h2>
        <p class="text-sm text-gray-500">Memantau seluruh aktivitas penandatanganan dokumen dalam sistem.</p>
    </div>

    <!-- Filter Pencarian dan Pengaturan Pagination -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 mb-6 transition-all hover:shadow-md">
        <div class="flex flex-col lg:flex-row gap-4 items-center">
            <div class="relative group flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="w-5 h-5 text-gray-400 group-focus-within:text-primary-500 transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    class="block w-full pl-11 pr-4 py-3 bg-gray-50 border-none rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:bg-white text-sm transition-all placeholder-gray-400"
                    placeholder="Cari berdasarkan user, email, atau nama file...">
            </div>

            <div class="flex items-center gap-3 w-full lg:w-auto">
                <span
                    class="text-[11px] font-bold text-gray-400 uppercase tracking-widest whitespace-nowrap">Tampilkan</span>
                <select wire:model.live="perPage"
                    class="flex-1 lg:flex-none bg-gray-50 border-none rounded-xl py-3 pl-4 pr-10 text-sm focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition-all cursor-pointer font-bold text-gray-700">
                    <option value="10">10</option>
                    <option value="25">25</option>
                    <option value="50">50</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Tampilan Kartu untuk Mobile -->
    <div class="grid grid-cols-1 gap-4 mb-6 md:hidden">
        @forelse($logs as $log)
            <div wire:key="log-mobile-{{ $log->id }}" x-data="{ showDetail: false }"
                 class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 active:scale-[0.98] transition-all">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-xl bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-sm uppercase shadow-sm">
                            {{ substr(optional($log->user)->name ?? '?', 0, 1) }}
                        </div>
                        <div>
                            <div class="text-sm font-bold text-gray-900 leading-tight">
                                {{ optional($log->user)->name ?? 'User Terhapus' }}</div>
                            <div class="text-[11px] text-gray-500 mt-0.5 tracking-tight uppercase">{{ optional($log->user)->email ?? '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] font-bold text-gray-900 tracking-tighter">
                            {{ $log->created_at->format('d M Y') }}</div>
                        <div class="text-[10px] text-gray-400 tracking-tighter">{{ $log->created_at->format('H:i:s') }}
                        </div>
                    </div>
                </div>

                <div
                    class="py-3 px-4 bg-blue-50/50 rounded-xl mb-4 flex items-center justify-between border border-blue-100/50">
                    <span
                        class="text-[10px] font-bold text-blue-600 uppercase tracking-widest leading-none">Aktivitas</span>
                    <span class="text-xs font-bold text-blue-800">Menandatangani</span>
                </div>

                <div class="space-y-3">
                    <div>
                        <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1.5 ml-1">Dokumen
                            Terkait</div>
                        @if($log->document)
                            <a href="{{ route('documents.show', $log->document_id) }}" target="_blank"
                               class="flex items-center gap-2 p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors group border border-gray-100">
                                <div
                                    class="w-8 h-8 rounded-lg bg-white flex items-center justify-center text-red-500 shadow-sm transition-transform group-hover:scale-110">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <span
                                    class="text-xs font-bold text-gray-700 truncate flex-1">{{ optional($log->document)->original_filename }}</span>
                                <svg class="w-4 h-4 text-gray-300 transition-transform group-hover:translate-x-1" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                    </path>
                                </svg>
                            </a>
                        @else
                            <div class="text-xs text-gray-400 italic px-1 flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                    </path>
                                </svg>
                                Dokumen terhapus
                            </div>
                        @endif
                    </div>

                    <div class="pt-2 border-t border-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="text-[9px] font-bold text-gray-400 uppercase tracking-widest ml-1">Informasi Teknis
                            </div>
                            <button @click="showDetail = !showDetail"
                                class="text-[10px] font-bold text-primary-500 uppercase tracking-tighter outline-none">
                                <span x-show="!showDetail">Detail</span>
                                <span x-show="showDetail">Tutup</span>
                            </button>
                        </div>
                        <div x-show="showDetail" x-cloak x-transition
                            class="mt-2 p-3 bg-gray-900 rounded-xl text-[10px] font-mono text-gray-300 leading-relaxed shadow-inner">
                            <div class="flex gap-2 mb-1">
                                <span class="text-white font-bold opacity-30 tracking-tight">IP:</span>
                                <span class="text-blue-300">{{ $log->ip_address }}</span>
                            </div>
                            <div class="flex gap-2">
                                <span class="text-white font-bold opacity-30 tracking-tight">UA:</span>
                                <span>{{ $log->user_agent }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 rounded-2xl border border-dashed border-gray-200 text-center">
                <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-gray-500 font-medium">Belum ada aktivitas tercatat.</p>
            </div>
        @endforelse
    </div>

    <!-- Tabel Log Aktivitas (Desktop) -->
    <div
        class="hidden md:block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all hover:shadow-md">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead
                    class="text-[10px] text-gray-400 font-bold uppercase tracking-widest bg-gray-50/50 border-b border-gray-100">
                    <tr>
                        <th class="px-8 py-5">Waktu</th>
                        <th class="px-6 py-5">User</th>
                        <th class="px-6 py-5">Aktivitas</th>
                        <th class="px-6 py-5">Dokumen</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <!-- Kolom Waktu -->
                            <td class="px-8 py-4 whitespace-nowrap">
                                <div class="font-bold text-gray-900 group-hover:text-primary-700 transition-colors">
                                    {{ $log->created_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-gray-400 font-bold tracking-tight mt-0.5 uppercase">
                                    {{ $log->created_at->format('H:i:s') }}</div>
                            </td>
                            <!-- Kolom User -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-9 h-9 rounded-xl bg-primary-100 text-primary-600 flex items-center justify-center font-bold text-xs shadow-sm group-hover:scale-105 transition-transform">
                                        {{ substr(optional($log->user)->name ?? '?', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900 leading-tight">
                                            {{ optional($log->user)->name ?? 'User Terhapus' }}</div>
                                        <div class="text-[11px] text-gray-500 mt-0.5 tracking-tight">
                                            {{ optional($log->user)->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <!-- Kolom Jenis Aktivitas -->
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold border border-blue-100 tracking-wider">
                                    MENANDATANGANI
                                </span>
                            </td>
                            <!-- Kolom Dokumen Terkait -->
                            <td class="px-6 py-4">
                                @if($log->document)
                                    <a href="{{ route('documents.show', $log->document_id) }}" target="_blank"
                                        class="flex items-center gap-2 group/doc w-fit bg-gray-50 px-3 py-2 rounded-xl border border-gray-100/50 transition-all hover:bg-white hover:shadow-sm">
                                        <div
                                            class="w-6 h-6 rounded flex items-center justify-center text-red-500 shadow-sm transition-transform">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <span
                                            class="text-xs font-bold text-gray-700 truncate max-w-[150px] group-hover/doc:text-primary-600"
                                            title="{{ optional($log->document)->original_filename }}">
                                            {{ optional($log->document)->original_filename }}
                                        </span>
                                    </a>
                                @else
                                    <span
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-gray-50 text-gray-400 text-[10px] italic">
                                        Dokumen terhapus
                                    </span>
                                @endif
                            </td>
                                        title="{{ $log->user_agent }}">{{ $log->user_agent }}</div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div
                                    class="w-20 h-20 bg-gray-50 text-gray-300 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">Belum ada aktivitas tercatat</h3>
                                <p class="text-sm text-gray-500">Log aktivitas penandatanganan akan muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Link Pagination -->
        <div class="p-6 border-t border-gray-100 bg-gray-50/30">
            {{ $logs->links() }}
        </div>
    </div>
</div>