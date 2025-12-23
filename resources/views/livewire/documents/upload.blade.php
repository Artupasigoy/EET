<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('documents.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Kembali ke Daftar Dokumen
        </a>
        <h2 class="text-2xl font-bold mt-2">Upload Dokumen</h2>
        <p class="text-gray-500">Upload file PDF yang ingin Anda tandatangani.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8">
        <form wire:submit="save">
            <div 
                x-data="{ isDropping: false }"
                x-on:dragover.prevent="isDropping = true"
                x-on:dragleave.prevent="isDropping = false"
                x-on:drop.prevent="isDropping = false"
                class="relative border-2 border-dashed rounded-xl p-12 text-center transition-colors"
                :class="isDropping ? 'border-primary-500 bg-primary-50' : 'border-gray-200 hover:border-primary-300 hover:bg-gray-50'"
            >
                <input type="file" wire:model="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="application/pdf">
                
                <div class="flex flex-col items-center pointer-events-none">
                    <div class="w-16 h-16 bg-primary-50 text-primary-500 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-gray-900">Drag & Drop file PDF di sini</h3>
                    <p class="text-gray-500 mt-2 mb-6">atau klik untuk memilih file</p>
                    
                    <div class="text-xs text-gray-400">
                        Format yang didukung: PDF<br>
                        Maksimal ukuran: 10MB
                    </div>
                </div>

                <!-- Loading State -->
                <div wire:loading wire:target="file" class="absolute inset-0 bg-white bg-opacity-90 flex flex-col items-center justify-center rounded-xl z-10">
                    <svg class="animate-spin w-10 h-10 text-primary-600 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="text-sm font-medium text-gray-900">Mengupload file...</p>
                </div>
            </div>

            @error('file') 
            <div class="mt-4 p-4 bg-red-50 text-red-700 rounded-lg flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-sm font-medium">{{ $message }}</span>
            </div>
            @enderror

            @if($file)
            <div class="mt-6 p-4 bg-blue-50 border border-blue-100 rounded-lg flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-blue-100 text-blue-600 rounded">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <div class="text-sm font-semibold text-gray-900">{{ $file->getClientOriginalName() }}</div>
                        <div class="text-xs text-gray-500">{{ number_format($file->getSize() / 1024, 2) }} KB</div>
                    </div>
                </div>
                <button type="button" wire:click="$set('file', null)" class="text-gray-400 hover:text-red-500">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save" class="bg-primary-600 text-white px-6 py-2.5 rounded-lg hover:bg-primary-700 font-medium shadow-sm transition-colors flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    <span wire:loading.remove wire:target="save" class="flex items-center gap-2">
                        Lanjut ke Tanda Tangan
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </span>
                    <span wire:loading wire:target="save" class="flex items-center gap-2">
                        <svg class="animate-spin w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    </span>
                </button>
            </div>
            @endif
        </form>
    </div>
</div>
