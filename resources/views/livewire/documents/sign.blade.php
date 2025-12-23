<div class="h-[calc(100vh-6rem)] sm:h-[calc(100vh-6rem)] flex flex-col overflow-hidden">
    <!-- Header Controls -->
    <div
        class="bg-white border-b border-gray-200 px-3 sm:px-6 py-3 sm:py-4 flex flex-col sm:flex-row items-center sm:justify-between shadow-sm z-30 gap-3">
        <div class="flex items-center justify-between w-full sm:w-auto gap-4">
            <div class="flex items-center gap-2 sm:gap-4 overflow-hidden">
                <a href="{{ route('documents.index') }}"
                    class="p-2 hover:bg-gray-100 rounded-lg text-gray-500 flex-shrink-0">
                    <svg class="w-5 h-5 sm:w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div class="overflow-hidden">
                    <h1 class="font-bold text-gray-900 text-sm sm:text-base truncate">{{ $document->original_filename }}
                    </h1>
                    <p class="text-[10px] sm:text-xs text-gray-500 font-medium uppercase tracking-tight">Halaman <span
                            id="page-num">1</span> dari <span id="page-count">...</span></p>
                </div>
            </div>

            <!-- Mobile Pagination Controls -->
            <div class="flex items-center gap-1 sm:hidden">
                <button id="prev-page-mobile"
                    class="p-2 hover:bg-gray-100 rounded-lg disabled:opacity-30 text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </button>
                <button id="next-page-mobile"
                    class="p-2 hover:bg-gray-100 rounded-lg disabled:opacity-30 text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <div
            class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-3 border-t sm:border-t-0 pt-3 sm:pt-0 border-gray-100">
            <!-- Desktop Pagination Controls -->
            <div class="hidden sm:flex items-center gap-2">
                <button id="prev-page" class="p-2 hover:bg-gray-100 rounded-lg disabled:opacity-50 text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                </button>
                <button id="next-page" class="p-2 hover:bg-gray-100 rounded-lg disabled:opacity-50 text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>

            <button onclick="finishSigning()" id="btn-finish"
                class="w-full sm:w-auto bg-primary-600 hover:bg-primary-700 text-white px-5 sm:px-6 py-2.5 rounded-xl font-bold text-sm sm:text-base transition-all shadow-lg shadow-primary-200 flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed active:scale-95">
                <span class="tracking-wide">TANDA TANGANI</span>
                <div class="hidden animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"
                    id="spinner-finish"></div>
                <svg id="icon-finish" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                    </path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Canvas Container -->
    <div wire:ignore class="flex-1 bg-gray-100 overflow-auto relative p-4 sm:p-8 flex items-start sm:justify-center"
        id="canvas-container">

        <!-- Loading Indicator for PDF Render -->
        <div id="pdf-loading" class="absolute inset-0 flex flex-col items-center justify-center bg-gray-100 z-50">
            <svg class="animate-spin w-10 h-10 text-primary-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <p class="text-sm text-gray-500 font-medium">Memuat Dokumen PDF...</p>
        </div>

        <!-- Wrapper set to exact size of PDF Page in JS -->
        <div class="relative shadow-lg duration-300 opacity-0 transition-opacity bg-white" id="canvas-wrapper">
            <canvas id="pdf-render" class="absolute inset-0 z-10"></canvas>
            <canvas id="fabric-layer" class="absolute inset-0 z-20"></canvas>
        </div>
    </div>

    <!-- Passphrase Modal -->
    @if($showPassphraseModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-50">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-6 animate-in fade-in zoom-in duration-200">
                <h3 class="text-xl font-bold mb-2">Konfirmasi Tanda Tangan</h3>
                <p class="text-gray-500 text-sm mb-6">Masukkan passphrase BSRE Anda untuk menyelesaikan proses
                    penandatanganan.</p>

                @if($errorMessage)
                    <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg text-sm flex items-center gap-2">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ $errorMessage }}
                    </div>
                @endif

                <form wire:submit="sign">
                    <div class="mb-6" x-data="{ showPass: false }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Passphrase</label>
                        <div class="relative">
                            <input :type="showPass ? 'text' : 'password'" wire:model="passphrase"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors pr-10"
                                placeholder="Masukkan passphrase..." required autofocus>
                            <button type="button" @click="showPass = !showPass"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                <svg x-show="showPass" class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.05 10.05 0 011.574-2.59M5.275 5.275c-.178.176-.35.358-.517.545-1.274 4.057 5.064 7 9.542 7 1.18 0 2.296-.202 3.328-.574M9 9a3 3 0 00-1.898 5.163L9 12v.001a3 3 0 012.828-4.83M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" wire:click="$set('showPassphraseModal', false)" onclick="resetFinishButton()"
                            class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">Batal</button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors disabled:opacity-50 flex items-center gap-2">
                            <span wire:loading.remove>Tanda Tangani</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        const url = "{{ route('documents.show', $document->id) }}";
        let pdfDoc = null;
        let pageNum = 1;
        let pageRendering = false;
        let pageNumPending = null;
        let scale = 1.0;
        let canvas = document.getElementById('pdf-render');
        let ctx = canvas.getContext('2d');
        let fabricCanvas = null;
        let signBox = null;

        // Initial Signature Size (mm converted to pixels approx, assuming 72dpi for now, needs tuning)
        // BSRE common size: width ~ 150px, height ~ 60px
        const SIGN_WIDTH = 150;
        const SIGN_HEIGHT = 60;

        /**
         * Get PDF Document
         */
        pdfjsLib.getDocument(url).promise.then(function (pdfDoc_) {
            pdfDoc = pdfDoc_;
            document.getElementById('page-count').textContent = pdfDoc.numPages;
            renderPage(pageNum);
        });

        /**
         * Render Page
         */
        function renderPage(num) {
            pageRendering = true;

            // Adjust scale based on container width if needed, or fixed 1.5 
            // For better quality, use 1.5 or 2
            scale = 1.2;

            pdfDoc.getPage(num).then(function (page) {
                var viewport = page.getViewport({ scale: scale });

                // Set explicit dimensions for wrapper
                const wrapper = document.getElementById('canvas-wrapper');
                wrapper.style.width = viewport.width + 'px';
                wrapper.style.height = viewport.height + 'px';

                canvas.height = viewport.height;
                canvas.width = viewport.width;

                var renderContext = {
                    canvasContext: ctx,
                    viewport: viewport
                };
                var renderTask = page.render(renderContext);

                // Wait for render to finish
                renderTask.promise.then(function () {
                    pageRendering = false;

                    // Show canvas, Hide loader
                    document.getElementById('pdf-loading').classList.add('hidden');
                    document.getElementById('canvas-wrapper').classList.remove('opacity-0');

                    // Init Fabric Canvas Overlay
                    initFabricOverlay(viewport.width, viewport.height);

                    if (pageNumPending !== null) {
                        renderPage(pageNumPending);
                        pageNumPending = null;
                    }
                });
            });

            // Update page counters
            document.getElementById('page-num').textContent = num;

            // Update buttons
            updatePaginationButtons(num);
        }

        /**
         * Queue Render Page
         */
        function queueRenderPage(num) {
            if (pageRendering) {
                pageNumPending = num;
            } else {
                renderPage(num);
            }
        }

        /**
         * Init Fabric JS Overlay
         */
        function initFabricOverlay(width, height) {
            // Re-create fabric canvas wrapper if needed or just clear
            if (fabricCanvas) {
                fabricCanvas.dispose();
            }

            // Set size of fabric canvas container
            const fabricEl = document.getElementById('fabric-layer');
            fabricEl.width = width;
            fabricEl.height = height;

            fabricCanvas = new fabric.Canvas('fabric-layer', {
                width: width,
                height: height,
                selection: false
            });

            // Tampilan QR Sign Minimalis (Hanya QR Code)
            const boxWidth = 85;
            const boxHeight = 85;
            const qrSize = 85;

            // Container Utama (Transparan - hanya untuk helper/bounding box)
            const bgRect = new fabric.Rect({
                width: boxWidth,
                height: boxHeight,
                fill: 'transparent',
                rx: 0,
                ry: 0,
                originX: 'center',
                originY: 'center',
                strokeWidth: 0
            });

            // QR Code pattern
            const qrPattern = createQRPattern(qrSize);
            qrPattern.set({
                originX: 'center',
                originY: 'center',
                left: 0,
                top: 0
            });

            // Grup semua elemen (Hanya QR)
            signBox = new fabric.Group([bgRect, qrPattern], {
                left: width / 2,
                top: height / 3,
                hasRotatingPoint: false,
                lockRotation: true,
                transparentCorners: false,
                cornerColor: '#3b82f6',
                cornerSize: 8,
                padding: 5,
                borderColor: '#3b82f6',
                borderDashArray: [4, 4]
            });

            fabricCanvas.add(signBox);
            fabricCanvas.setActiveObject(signBox);
            fabricCanvas.requestRenderAll();
        }



        // Helper: Buat pattern QR Code Realistis dengan Finder Patterns
        function createQRPattern(size) {
            const moduleCount = 21; // Versi 1 (21x21 modules)
            const moduleSize = size / moduleCount;
            const group = [];

            // 1. Finder Patterns (3 Kotak Besar di sudut)
            // Fungsi helper gambar finder
            const addFinder = (r, c) => {
                // Outer Box (7x7)
                group.push(new fabric.Rect({
                    left: (c * moduleSize) - size / 2 + (3.5 * moduleSize),
                    top: (r * moduleSize) - size / 2 + (3.5 * moduleSize),
                    width: moduleSize * 7,
                    height: moduleSize * 7,
                    fill: 'transparent',
                    stroke: 'black',
                    strokeWidth: moduleSize,
                    originX: 'center',
                    originY: 'center'
                }));
                // Inner Box (3x3) filled
                group.push(new fabric.Rect({
                    left: (c * moduleSize) - size / 2 + (3.5 * moduleSize),
                    top: (r * moduleSize) - size / 2 + (3.5 * moduleSize),
                    width: moduleSize * 3,
                    height: moduleSize * 3,
                    fill: 'black',
                    originX: 'center',
                    originY: 'center'
                }));
            };

            // Top-Left
            addFinder(0, 0);
            // Top-Right
            addFinder(0, moduleCount - 7);
            // Bottom-Left
            addFinder(moduleCount - 7, 0);

            // 2. Data Bits (Random noise in the middle)
            // Hindari area finder patterns
            const isFinderArea = (r, c) => {
                // Top-Left 8x8 (7+1 separator)
                if (r < 8 && c < 8) return true;
                // Top-Right 8x8
                if (r < 8 && c >= moduleCount - 8) return true;
                // Bottom-Left 8x8
                if (r >= moduleCount - 8 && c < 8) return true;
                return false;
            };

            for (let r = 0; r < moduleCount; r++) {
                for (let c = 0; c < moduleCount; c++) {
                    if (!isFinderArea(r, c)) {
                        // Random black dots density ~50%
                        if (Math.random() > 0.5) {
                            group.push(new fabric.Rect({
                                left: c * moduleSize - size / 2 + moduleSize / 2,
                                top: r * moduleSize - size / 2 + moduleSize / 2,
                                width: moduleSize + 0.5,
                                height: moduleSize + 0.5,
                                fill: 'black',
                                originX: 'center',
                                originY: 'center'
                            }));
                        }
                    }
                }
            }

            return new fabric.Group(group, {
                originX: 'center',
                originY: 'center',
                width: size,
                height: size,
                left: 0,
                top: 0
            });
        }

        // Helper to update all pagination buttons
        function updatePaginationButtons(num) {
            const prevBtns = [document.getElementById('prev-page'), document.getElementById('prev-page-mobile')];
            const nextBtns = [document.getElementById('next-page'), document.getElementById('next-page-mobile')];

            prevBtns.forEach(btn => { if (btn) btn.disabled = num <= 1; });
            nextBtns.forEach(btn => { if (btn) btn.disabled = num >= pdfDoc.numPages; });
        }

        // Button Events Desktop
        document.getElementById('prev-page').addEventListener('click', () => {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
        });

        document.getElementById('next-page').addEventListener('click', () => {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
        });

        // Button Events Mobile
        const prevMobile = document.getElementById('prev-page-mobile');
        const nextMobile = document.getElementById('next-page-mobile');

        if (prevMobile) {
            prevMobile.addEventListener('click', () => {
                if (pageNum <= 1) return;
                pageNum--;
                queueRenderPage(pageNum);
            });
        }

        if (nextMobile) {
            nextMobile.addEventListener('click', () => {
                if (pageNum >= pdfDoc.numPages) return;
                pageNum++;
                queueRenderPage(pageNum);
            });
        }

        // Finish Signing Function
        window.finishSigning = function () {
            if (!signBox) return;

            // Show loading on button
            const btn = document.getElementById('btn-finish');
            const spinner = document.getElementById('spinner-finish');
            const icon = document.getElementById('icon-finish');

            btn.disabled = true;
            spinner.classList.remove('hidden');
            icon.classList.add('hidden');

            // Calculate coordinates
            // BSRE needs coordinates relative to the PDF Page size (usually Points)
            // PDF.js 'viewport.width' and 'height' are in pixels based on 'scale'

            // We need to normalize these to the Original PDF dimensions (Default UserUnit usually 72 DPI)
            // or just send what we have if the backend expects pixels

            // NOTE: For simplicity, sending raw canvas coordinates + canvas dimensions
            // The backend can normalize if needed, OR we trust the "visible" parameter to just work if we pass scaling.
            // But usually, BSRE expects X/Y in points where 0,0 is bottom-left (PDF spec) or top-left (visual).
            // Most PDF libraries use Bottom-Left 0,0. Web Canvas uses Top-Left 0,0.
            // Let's assume Top-Left 0,0 for now, and send the width/height of the PAGE so backend can invert Y if needed.

            const obj = signBox.getBoundingRect();

            // Canvas Dimensions
            const canvasW = fabricCanvas.width;
            const canvasH = fabricCanvas.height;

            const data = {
                page: pageNum,
                x: obj.left,
                y: obj.top + obj.height, // BSRE usually wants bottom-left Y? Or top-left?
                // Let's send Top-Left standard
                x: obj.left,
                y: obj.top,
                width: obj.width,
                height: obj.height,

                // Meta info for backend calculation
                canvasWidth: canvasW,
                canvasHeight: canvasH
            };

            // To be safe, usually we want to "Normalize" to unscaled PDF points
            // Unscaled Viewport
            // pdfDoc.getPage(pageNum).then(p => { const vp = p.getViewport({scale: 1.0}); ... })
            // For MVP, sending raw.

            @this.openSignModal(data);
        }

        window.resetFinishButton = function () {
            const btn = document.getElementById('btn-finish');
            const spinner = document.getElementById('spinner-finish');
            const icon = document.getElementById('icon-finish');

            btn.disabled = false;
            spinner.classList.add('hidden');
            icon.classList.remove('hidden');
        }
    </script>
</div>