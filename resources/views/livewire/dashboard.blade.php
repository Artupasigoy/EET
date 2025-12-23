<div>
    <h2 class="text-2xl font-bold mb-6">Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Documents -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div>
                    <div class="text-sm text-gray-500">Total Dokumen</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-yellow-50 text-yellow-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <div class="text-sm text-gray-500">Menunggu TTE</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>

        <!-- Signed -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-green-50 text-green-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <div class="text-sm text-gray-500">Sudah Ditandatangani</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['signed'] }}</div>
                </div>
            </div>
        </div>

        <!-- Failed -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-red-50 text-red-600 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <div>
                    <div class="text-sm text-gray-500">Gagal</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $stats['failed'] }}</div>
                </div>
            </div>
        </div>
    </div>

    @can('superuser')
        <div class="mb-8 p-4 bg-primary-50 rounded-lg border border-primary-100">
            <h3 class="font-semibold text-primary-800 mb-2">Statistik Sistem (Admin)</h3>
            <p class="text-sm text-primary-600">Total dokumen di seluruh sistem:
                <strong>{{ $stats['total_all'] ?? 0 }}</strong></p>
        </div>
    @endcan

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Documents -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <h3 class="font-bold text-gray-900">Dokumen Terbaru</h3>
                <a href="{{ route('documents.index') }}" class="text-sm text-primary-600 hover:text-primary-700">Lihat
                    Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 uppercase bg-gray-50">
                        <tr>
                            <th class="px-6 py-3">Nama File</th>
                            <th class="px-6 py-3">Ukuran</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentDocuments as $doc)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $doc->original_filename }}
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $doc->file_size_formatted }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($doc->status == 'signed')
                                        <span
                                            class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Sudah
                                            TTE</span>
                                    @elseif($doc->status == 'pending')
                                        <span
                                            class="px-2 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">Menunggu</span>
                                    @else
                                        <span
                                            class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Gagal</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500">
                                    {{ $doc->created_at->format('d M Y H:i') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada dokumen.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Actions -->
        <div>
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                <h3 class="font-bold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('documents.upload') }}"
                        class="block p-4 border border-primary-200 bg-primary-50 rounded-lg hover:bg-primary-100 transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-primary-100 rounded-md group-hover:bg-white text-primary-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-primary-900">Upload & Tanda Tangan</h4>
                                <p class="text-xs text-primary-600">Mulai proses TTE dokumen baru</p>
                            </div>
                        </div>
                    </a>

                    <a href="{{ route('documents.verify') }}"
                        class="block p-4 border border-gray-200 hover:bg-gray-50 rounded-lg transition-colors group">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-gray-100 rounded-md group-hover:bg-white text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">Verifikasi Dokumen</h4>
                                <p class="text-xs text-gray-500">Cek keaslian dokumen PDF</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>