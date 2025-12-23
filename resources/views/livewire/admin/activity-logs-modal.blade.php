<!-- Modal Detail Log -->
<div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
    <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @click="open = false"
        class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-all"></div>

    <div x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden z-10 border border-gray-100">
        <div
            class="px-8 py-6 bg-gradient-to-r from-primary-600 to-primary-700 text-white flex justify-between items-center">
            <h3 class="text-xl font-bold">Detail Aktivitas</h3>
            <button @click="open = false" class="p-2 hover:bg-white/10 rounded-xl transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>
        <div class="p-8 space-y-6">
            <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-100">
                <div
                    class="w-12 h-12 bg-white rounded-xl shadow-sm flex items-center justify-center text-primary-600 border border-gray-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div>
                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">User</div>
                    <div class="font-bold text-gray-900">{{ optional($log->user)->name ?? 'User Terhapus' }}</div>
                    <div class="text-xs text-gray-500">{{ optional($log->user)->email ?? '-' }}</div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Aktivitas</div>
                    <div class="text-sm font-bold text-primary-600">Menandatangani</div>
                </div>
                <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                    <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Waktu</div>
                    <div class="text-sm font-bold text-gray-900">{{ $log->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>

            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                <div class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-2">Dokumen Terkait</div>
                @if($log->document)
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-white rounded-lg shadow-sm border border-gray-100 flex items-center justify-center text-red-500">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-bold text-gray-900 truncate">
                                {{ optional($log->document)->original_filename }}
                            </div>
                            <div class="text-[10px] text-gray-400">Status: {{ strtoupper($log->document->status) }}</div>
                        </div>
                    </div>
                @else
                    <div class="text-sm text-gray-400 italic">Dokumen ini telah dihapus dari sistem.</div>
                @endif
            </div>

            <!-- Tambahan Info Teknis -->
            <div class="pt-4 border-t border-gray-100">
                <div class="flex justify-between items-center text-[10px] font-mono">
                    <span class="text-gray-400">IP ADDRESS:</span>
                    <span class="text-primary-600 font-bold">{{ $log->ip_address }}</span>
                </div>
            </div>
        </div>
    </div>
</div>