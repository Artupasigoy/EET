<div class="h-[calc(100vh-6rem)] flex flex-col">
    <!-- Header Controls -->
    <div class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between shadow-sm z-10">
        <div class="flex items-center gap-4">
            <a href="{{ route('documents.index') }}" class="p-2 hover:bg-gray-100 rounded-lg text-gray-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <div>
                <h1 class="font-bold text-gray-900 line-clamp-1">{{ $document->original_filename }}</h1>
                <p class="text-xs text-gray-500">Halaman <span id="page-num">0</span> dari <span id="page-count">0</span></p>
            </div>
        </div>

        <div class="flex items-center gap-3">
             <button id="prev-page" class="p-2 hover:bg-gray-100 rounded-lg disabled:opacity-50 text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button id="next-page" class="p-2 hover:bg-gray-100 rounded-lg disabled:opacity-50 text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            <div class="h-8 w-px bg-gray-300 mx-2"></div>
            <button onclick="finishSigning()" id="btn-finish" class="bg-primary-600 hover:bg-primary-700 text-white px-6 py-2 rounded-lg font-medium transition-colors shadow-sm flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                <span>Lanjutkan Tanda Tangan</span>
                <div class="hidden animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent" id="spinner-finish"></div>
                <svg id="icon-finish" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
            </button>
        </div>
    </div>

    <!-- Canvas Container -->
    <div class="flex-1 bg-gray-100 overflow-auto relative p-8 flex justify-center" id="canvas-container">
        
        <!-- Loading Indicator for PDF Render -->
        <div id="pdf-loading" class="absolute inset-0 flex flex-col items-center justify-center bg-gray-100 z-50">
            <svg class="animate-spin w-10 h-10 text-primary-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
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
            <p class="text-gray-500 text-sm mb-6">Masukkan passphrase BSRE Anda untuk menyelesaikan proses penandatanganan.</p>
            
            @if($errorMessage)
            <div class="mb-4 p-3 bg-red-50 text-red-700 rounded-lg text-sm flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ $errorMessage }}
            </div>
            @endif

            <form wire:submit="sign">
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Passphrase</label>
                    <input type="password" wire:model="passphrase" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors" placeholder="Masukkan passphrase..." required autofocus>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" wire:click="$set('showPassphraseModal', false)" class="px-4 py-2 text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">Batal</button>
                    <button type="submit" disabled wire:loading.attr="disabled" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors disabled:opacity-50 flex items-center gap-2">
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
        pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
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

            pdfDoc.getPage(num).then(function(page) {
                var viewport = page.getViewport({scale: scale});
                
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
                renderTask.promise.then(function() {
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
            document.getElementById('prev-page').disabled = num <= 1;
            document.getElementById('next-page').disabled = num >= pdfDoc.numPages;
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

            // Add Signature Box Placeholder
            // Check if we have saved position for this page? (advanced)
            // For now, default center
            
            // Add QR Placeholder Image or Rect
            // Using a Group with Rect and Text
            
            // Add QR Placeholder Image
            // We use a base64 QR Code placeholder
            const qrBase64 = "data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAGQAAABkCAYAAABw4pVUAAAACXBIWXMAAAsTAAALEwEAmpwYAAABsklEQVR4nO3dQU7DQAwF0M+gNw/ABbB2wQWwdoE1C8AGsHABWLAALFkALFkALFkALFkAFiwwR+mlQy0j/yy/p/TzJ04080w0n89F9d0u+2O/32/3+3273+22+91uu9/ttvvdbrvf7bb73W673+22+91uu9/ttvvdbrvf7bb73W673+22+91uu9/t/t/t/t39+f54+3y93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93h+f1+v98Xm93t/d/3y93d8/b/f3r+v1+vl1vV4/v67X6+fX9Xr9/Lper59f1+v1+vl1vV4/v67X6+fX9Xr9/Lper59f1+v1+vl1vV4/v67X6+fX9Xr9/Lper59f1+v18+t6vX5+Xa/Xz6/r9fr59f1ev38ul6v393/fP/5/fH2/n57f7+9v9/e32/v77f399v7++39/fb+fnt/v72/399v7++39/fbb+/vt/f32/n57f7+9v9/e32/v77f399v7++39/fb+fnt/v73fn/wD3Z+j9l5D88AAAAAASUVORK5CYII=";

            fabric.Image.fromURL(qrBase64, function(img) {
                img.set({
                    width: 100, // Original size of base64
                    height: 100,
                    scaleX: SIGN_WIDTH / 100,
                    scaleY: SIGN_HEIGHT / 100,
                    originX: 'center',
                    originY: 'center',
                    opacity: 0.8
                });

                const text = new fabric.Text('QR SIGN', {
                    fontSize: 16,
                    fill: '#1e40af',
                    originX: 'center',
                    originY: 'center',
                    fontFamily: 'Inter',
                    fontWeight: 'bold',
                    top: 0
                });

                signBox = new fabric.Group([img, text], {
                    left: width / 2,
                    top: height / 3, // Changed from /2 to /3 to appear higher up initially
                    width: SIGN_WIDTH,
                    height: SIGN_HEIGHT,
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
            });
        }

        // Button Events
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

        // Finish Signing Function
        window.finishSigning = function() {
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
    </script>
</div>
