<div class="max-w-3xl mx-auto px-1 sm:px-0">
    <div class="mb-6">
        <a href="{{ route('documents.index') }}"
            class="text-xs sm:text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1 mb-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Daftar Dokumen
        </a>
        <h2 class="text-xl sm:text-2xl font-bold">Upload Dokumen</h2>
        <p class="text-xs sm:text-sm text-gray-500">Upload file PDF yang ingin Anda tandatangani.</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-8">
        <form wire:submit="save">
            <div x-data="{ isDropping: false }" x-on:dragover.prevent="isDropping = true"
                x-on:dragleave.prevent="isDropping = false" x-on:drop.prevent="isDropping = false"
                class="relative border-2 border-dashed rounded-2xl p-6 sm:p-12 text-center transition-all duration-300"
                :class="isDropping ? 'border-primary-500 bg-primary-50/50 scale-[1.01]' : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50'">

                <input type="file" wire:model="file"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="application/pdf">

                <div class="flex flex-col items-center pointer-events-none">
                    <div
                        class="w-12 h-12 sm:w-16 sm:h-16 bg-primary-50 text-primary-500 rounded-full flex items-center justify-center mb-4 ring-8 ring-primary-50/50">
                        <svg class="w-6 h-6 sm:w-8 sm:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                            </path>
                        </svg>
                    </div>

                    <h3 class="text-base sm:text-lg font-bold text-gray-900">Pilih file PDF</h3>
                    <p class="text-xs sm:text-sm text-gray-400 mt-2 mb-4">Klik area ini atau drag & drop file</p>

                    <div class="px-4 py-1.5 bg-gray-50 rounded-full text-[10px] sm:text-xs text-gray-400 font-medium">
                        PDF • Maks 10MB
                    </div>
                </div>

                <!-- Loading State Overlay -->
                <div wire:loading wire:target="file"
                    class="absolute inset-0 bg-white/95 backdrop-blur-sm flex flex-col items-center justify-center rounded-2xl z-20">
                    <div class="relative w-12 h-12">
                        <svg class="animate-spin w-12 h-12 text-primary-600" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                            </circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-gray-900 mt-4 tracking-wider uppercase">Mengupload...</p>
                </div>
            </div>

            @error('file')
                <div class="mt-4 p-4 bg-red-50 text-red-700 rounded-xl flex items-start gap-3 border border-red-100">
                    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-xs sm:text-sm font-medium">{{ $message }}</span>
                </div>
            @enderror

            @if($file)
                <div class="mt-6 p-4 bg-primary-50 border border-primary-100 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-white text-primary-600 rounded-lg flex items-center justify-center shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-sm font-bold text-gray-900 truncate max-w-[150px] sm:max-w-xs">
                                {{ $file->getClientOriginalName() }}</div>
                            <div class="text-[10px] text-gray-500 font-medium uppercase">
                                {{ number_format($file->getSize() / 1024, 2) }} KB</div>
                        </div>
                    </div>
                    <button type="button" wire:click="$set('file', null)"
                        class="p-2 text-gray-400 hover:text-red-500 hover:bg-white rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                </div>

                <div class="mt-8">
                    <button type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save"
                        class="w-full bg-primary-600 text-white px-6 py-3.5 rounded-xl hover:bg-primary-700 font-bold shadow-lg shadow-primary-200 transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed active:scale-95">
                        <span wire:loading.remove wire:target="save" class="flex items-center gap-2 tracking-wide">
                            LANJUT KE TANDA TANGAN
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </span>
                        <span wire:loading wire:target="save" class="flex items-center gap-2">
                            <svg class="animate-spin w-5 h-5 text-current" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                                </circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            MEMPROSES...
                        </span>
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>