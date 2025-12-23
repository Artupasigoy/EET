<div class="max-w-4xl mx-auto">
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-bold text-gray-900">Verifikasi Dokumen</h2>
        <p class="text-gray-500 mt-2">Upload dokumen PDF untuk memeriksa keaslian tanda tangan elektronik.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 mb-8">
        <form wire:submit="verify">
            <div 
                x-data="{ isDropping: false }"
                x-on:dragover.prevent="isDropping = true"
                x-on:dragleave.prevent="isDropping = false"
                x-on:drop.prevent="isDropping = false"
                class="relative border-2 border-dashed rounded-xl p-10 text-center transition-colors mb-6"
                :class="isDropping ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50'"
            >
                <input type="file" wire:model="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="application/pdf">
                
                <div class="flex flex-col items-center pointer-events-none">
                    <div class="w-12 h-12 bg-gray-100 text-gray-500 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    
                    @if($file)
                        <h3 class="text-lg font-semibold text-primary-700">{{ $file->getClientOriginalName() }}</h3>
                        <p class="text-sm text-gray-500 mt-1">{{ number_format($file->getSize() / 1024, 2) }} KB</p>
                    @else
                        <h3 class="text-lg font-semibold text-gray-900">Pilih Dokumen PDF</h3>
                        <p class="text-gray-500 mt-1">atau drag & drop file di sini</p>
                    @endif
                </div>

                <!-- Loading Overlay -->
                <div wire:loading wire:target="file" class="absolute inset-0 bg-white bg-opacity-90 flex flex-col items-center justify-center rounded-xl">
                    <svg class="animate-spin w-8 h-8 text-primary-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
            </div>

            @error('file')
                <div class="mb-4 text-red-600 text-sm text-center">{{ $message }}</div>
            @enderror

            <div class="text-center">
                <button type="submit" wire:loading.attr="disabled" class="bg-primary-600 hover:bg-primary-700 text-white px-8 py-3 rounded-lg font-medium shadow-lg shadow-primary-500/30 transition-all transform hover:-translate-y-0.5 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="verify">Verifikasi Sekarang</span>
                    <span wire:loading wire:target="verify" class="flex items-center gap-2">
                        <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Memeriksa...
                    </span>
                </button>
            </div>
        </form>
    </div>

    <!-- Error Result -->
    @if($errorMessage)
    <div class="bg-red-50 border border-red-100 rounded-xl p-6 text-center animate-in fade-in slide-in-from-bottom-4">
        <div class="w-16 h-16 bg-red-100 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-red-800 mb-2">Verifikasi Gagal</h3>
        <p class="text-red-600">{{ $errorMessage }}</p>
    </div>
    @endif

    <!-- Success Result -->
    @if($verificationResult)
    <div class="bg-green-50 border border-green-100 rounded-xl overflow-hidden animate-in fade-in slide-in-from-bottom-4">
        <div class="p-6 border-b border-green-100 bg-green-100/50 flex items-center gap-4">
            <div class="p-3 bg-green-100 text-green-600 rounded-lg">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-green-800">Dokumen Valid</h3>
                <p class="text-green-700 text-sm">Tanda tangan elektronik terverifikasi sah.</p>
            </div>
        </div>
        
        <div class="p-6">
            <div class="prose prose-sm max-w-none">
                <pre class="bg-white p-4 rounded-lg border border-gray-200 overflow-auto text-xs text-gray-700">{{ json_encode($verificationResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
            </div>
        </div>
    </div>
    @endif
</div>
