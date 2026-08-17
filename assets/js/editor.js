document.addEventListener('DOMContentLoaded', () => {
    // UI Elements
    const imageInput = document.getElementById('imageInput');
    const canvasWrapper = document.getElementById('canvasWrapper');
    const imageCanvas = document.getElementById('imageCanvas');
    const maskCanvas = document.getElementById('maskCanvas');
    const brushSizeInput = document.getElementById('brushSize');
    const btnClearMask = document.getElementById('btnClearMask');
    const placeholderMsg = document.getElementById('placeholderMsg');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const btnAutoRemove = document.getElementById('btnAutoRemove');
    const resultArea = document.getElementById('resultArea');
    const resultImage = document.getElementById('resultImage');
    const btnDownload = document.getElementById('btnDownload');
    const btnEditAgain = document.getElementById('btnEditAgain');

    let isDrawing = false;
    let hasDrawn = false;

    // Removed duplicate declarations
    const btnAutoDetect = document.getElementById('btnAutoDetect'); // Not used anymore but kept if referenced
    const sensitivitySlider = document.getElementById('sensitivity');
    const sensitivityVal = document.getElementById('sensitivityVal');

    // Canvas Contexts
    const ctxImage = imageCanvas.getContext('2d');
    const ctxMask = maskCanvas.getContext('2d', { willReadFrequently: true });

    // State
    let originalImage = null;
    let maskHistory = [];
    let scale = 1;
    let imgDisplayWidth = 0;
    let imgDisplayHeight = 0;

    // Check processing allowance
    if (!ALLOWED_TO_PROCESS) {
        Swal.fire({
            icon: 'info',
            title: USAGE_TYPE === 'guest' ? 'You\'ve used your 3 free removals' : 'Monthly Limit Reached',
            text: USAGE_TYPE === 'guest' ? 'Create a free account to continue using UNMARKA.' : 'Upgrade your plan for more removals.',
            showCancelButton: true,
            confirmButtonText: USAGE_TYPE === 'guest' ? 'Create Free Account' : 'View Plans',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = USAGE_TYPE === 'guest' ? `${APP_URL}/public/register.php` : `${APP_URL}/pricing.php`;
            }
        });
    }

    // Resize canvases to fit container
    function fitCanvasesToImage() {
        if (!originalImage) return;

        const maxWidth = canvasWrapper.clientWidth - 40;
        const maxHeight = 600;

        const imgRatio = originalImage.width / originalImage.height;
        const containerRatio = maxWidth / maxHeight;

        if (imgRatio > containerRatio) {
            imgDisplayWidth = maxWidth;
            imgDisplayHeight = maxWidth / imgRatio;
        } else {
            imgDisplayHeight = maxHeight;
            imgDisplayWidth = maxHeight * imgRatio;
        }

        // Set actual canvas size to match image for exact coordinates
        imageCanvas.width = originalImage.width;
        imageCanvas.height = originalImage.height;
        maskCanvas.width = originalImage.width;
        maskCanvas.height = originalImage.height;

        // Force inline styles to bypass any cached CSS causing offsets
        [imageCanvas, maskCanvas].forEach(canvas => {
            canvas.style.position = 'absolute';
            canvas.style.top = '50%';
            canvas.style.left = '50%';
            canvas.style.transform = 'translate(-50%, -50%)';
            canvas.style.objectFit = 'fill';
            canvas.style.maxWidth = 'none';
            canvas.style.maxHeight = 'none';
            canvas.style.width = `${imgDisplayWidth}px`;
            canvas.style.height = `${imgDisplayHeight}px`;
        });

        // Crucial fix: The wrapper collapses because canvases are absolute. 
        // We must set the wrapper's height explicitly so it doesn't crop the image.
        canvasWrapper.style.height = `${imgDisplayHeight + 40}px`;

        scale = originalImage.width / imgDisplayWidth;

        ctxImage.drawImage(originalImage, 0, 0);

        // Restore mask if any
        if (maskHistory.length > 0) {
            ctxMask.putImageData(maskHistory[maskHistory.length - 1], 0, 0);
        }
    }

    // Handle Window Resize
    window.addEventListener('resize', () => {
        if (originalImage) {
            fitCanvasesToImage();
        }
    });

    function setupDrawing() {
        ctxMask.lineJoin = 'round';
        ctxMask.lineCap = 'round';
        ctxMask.strokeStyle = 'rgba(255, 0, 0, 153)';

        const getMousePos = (canvas, evt) => {
            const rect = canvas.getBoundingClientRect();
            const scaleX = canvas.width / rect.width;
            const scaleY = canvas.height / rect.height;
            return {
                x: (evt.clientX - rect.left) * scaleX,
                y: (evt.clientY - rect.top) * scaleY
            };
        };

        maskCanvas.onmousedown = (e) => {
            isDrawing = true;
            hasDrawn = true;
            if (btnClearMask) btnClearMask.disabled = false;
            const pos = getMousePos(maskCanvas, e);
            ctxMask.lineWidth = brushSizeInput ? brushSizeInput.value : 30;
            ctxMask.beginPath();
            ctxMask.moveTo(pos.x, pos.y);
        };

        maskCanvas.onmousemove = (e) => {
            if (!isDrawing) return;
            const pos = getMousePos(maskCanvas, e);
            ctxMask.lineTo(pos.x, pos.y);
            ctxMask.stroke();
        };

        maskCanvas.onmouseup = () => isDrawing = false;
        maskCanvas.onmouseout = () => isDrawing = false;

        // Touch support
        maskCanvas.addEventListener('touchstart', (e) => {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent("mousedown", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            maskCanvas.dispatchEvent(mouseEvent);
        }, { passive: false });

        maskCanvas.addEventListener('touchmove', (e) => {
            e.preventDefault();
            const touch = e.touches[0];
            const mouseEvent = new MouseEvent("mousemove", {
                clientX: touch.clientX,
                clientY: touch.clientY
            });
            maskCanvas.dispatchEvent(mouseEvent);
        }, { passive: false });

        maskCanvas.addEventListener('touchend', (e) => {
            e.preventDefault();
            const mouseEvent = new MouseEvent("mouseup", {});
            maskCanvas.dispatchEvent(mouseEvent);
        }, { passive: false });
    }

    // Call it once to initialize events
    setupDrawing();

    if (btnClearMask) {
        btnClearMask.addEventListener('click', () => {
            if (!maskCanvas) return;
            ctxMask.clearRect(0, 0, maskCanvas.width, maskCanvas.height);
            hasDrawn = false;
            btnClearMask.disabled = true;
        });
    }

    // Handle Image Upload
    imageInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (event) => {
            const img = new Image();
            img.onload = () => {
                originalImage = img;
                placeholderMsg.style.display = 'none';
                imageCanvas.style.display = 'block';
                maskCanvas.style.display = 'block';

                // Clear mask
                ctxMask.clearRect(0, 0, maskCanvas.width, maskCanvas.height);
                maskHistory = [];

                fitCanvasesToImage();

                if (ALLOWED_TO_PROCESS) {
                    btnAutoRemove.disabled = false;
                }
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    });

    // Sensitivity Slider
    if (sensitivitySlider) {
        sensitivitySlider.addEventListener('input', (e) => {
            sensitivityVal.textContent = e.target.value + '%';
        });
    }

    // Auto Remove Process (1-Click)
    if (btnAutoRemove) {
        btnAutoRemove.addEventListener('click', async () => {
            if (!originalImage) return;

            btnAutoRemove.disabled = true;
            loadingOverlay.style.setProperty('display', 'flex', 'important');

            // Allow UI to update
            await new Promise(r => setTimeout(r, 100));

            // 2. Magic Auto-Detect (Generate mask in background)
            // Defaulting sensitivity to 65 since the slider is removed
            const sensitivity = 65;

            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = imageCanvas.width;
            tempCanvas.height = imageCanvas.height;
            const tCtx = tempCanvas.getContext('2d', { willReadFrequently: true });
            tCtx.drawImage(originalImage, 0, 0);

            // Prepare image base64 for Tesseract
            const imageForOCR = originalImage.src;
            let hasMaskPixels = false;

            try {
                // Initialize Tesseract worker
                const worker = await Tesseract.createWorker('eng');

                // Recognize text
                const ret = await worker.recognize(imageForOCR);

                if (ret.data.words && ret.data.words.length > 0) {
                    hasMaskPixels = true;
                    // Draw bounding boxes on the mask canvas
                    ctxMask.fillStyle = 'rgba(255, 0, 0, 153)'; // Red mask for visualization

                    ret.data.words.forEach(word => {
                        // Filter out low-confidence hallucinations (faces), but allow translucent watermarks
                        // Also require the word to be at least 4 characters to ignore random noise
                        const text = word.text.trim().replace(/[^a-zA-Z0-9]/g, '');
                        if (word.confidence > 40 && text.length >= 4) {
                            const bbox = word.bbox;
                            // Add padding to ensure the text is fully covered
                            const padding = 10;
                            const x = Math.max(0, bbox.x0 - padding);
                            const y = Math.max(0, bbox.y0 - padding);
                            const w = Math.min(maskCanvas.width - x, (bbox.x1 - bbox.x0) + (padding * 2));
                            const h = Math.min(maskCanvas.height - y, (bbox.y1 - bbox.y0) + (padding * 2));

                            ctxMask.fillRect(x, y, w, h);
                        }
                    });
                }

                await worker.terminate();

            } catch (err) {
                console.error("OCR Error:", err);
            }

            if (!hasMaskPixels && !hasDrawn) {
                loadingOverlay.style.setProperty('display', 'none', 'important');
                btnAutoRemove.disabled = false;
                Swal.fire({
                    icon: 'warning',
                    title: 'No Text Found',
                    text: 'The AI could not read any watermark text in this image. You can use the Magic Brush to remove it manually.'
                });
                return;
            }

            // Prepare Image & Mask Base64 for submission
            const imageDataB64 = originalImage.src;

            const sendMaskCanvas = document.createElement('canvas');
            sendMaskCanvas.width = maskCanvas.width;
            sendMaskCanvas.height = maskCanvas.height;
            const sCtx = sendMaskCanvas.getContext('2d');

            sCtx.fillStyle = 'white';
            sCtx.fillRect(0, 0, sendMaskCanvas.width, sendMaskCanvas.height);
            sCtx.drawImage(maskCanvas, 0, 0);

            const smData = sCtx.getImageData(0, 0, sendMaskCanvas.width, sendMaskCanvas.height);
            const sData = smData.data;

            // Fetch the mask data from the actual canvas
            const origMaskData = ctxMask.getImageData(0, 0, maskCanvas.width, maskCanvas.height).data;

            for (let i = 0; i < origMaskData.length; i += 4) {
                if (origMaskData[i + 3] > 10) {
                    sData[i] = 0; sData[i + 1] = 0; sData[i + 2] = 0; sData[i + 3] = 255;
                } else {
                    sData[i] = 255; sData[i + 1] = 255; sData[i + 2] = 255; sData[i + 3] = 255;
                }
            }

            sCtx.putImageData(smData, 0, 0);
            const maskDataB64 = sendMaskCanvas.toDataURL('image/png');

            // 4. Submit to AI backend
            try {
                const formData = new FormData();
                formData.append('image_b64', imageDataB64);
                formData.append('mask_b64', maskDataB64);
                formData.append('filename', imageInput.files[0].name);

                const response = await fetch(`${APP_URL}/actions/process.php`, {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                loadingOverlay.style.setProperty('display', 'none', 'important');

                if (result.success) {

                    resultImage.src = result.result_url;
                    btnDownload.href = result.result_url;

                    loadingOverlay.style.setProperty('display', 'none', 'important');
                    btnAutoRemove.disabled = false;

                    resultArea.style.display = 'block';
                    resultArea.scrollIntoView({ behavior: 'smooth' });

                } else {
                    Swal.fire('Processing Failed', result.error || 'Unknown error occurred.', 'error');
                    btnAutoRemove.disabled = false;
                }

            } catch (error) {
                console.error(error);
                loadingOverlay.style.setProperty('display', 'none', 'important');
                Swal.fire('Network Error', 'Could not reach the processing server.', 'error');
                btnAutoRemove.disabled = false;
            }
        });
    }

    btnEditAgain.addEventListener('click', () => {
        resultArea.style.display = 'none';
        imageInput.value = '';
        originalImage = null;
        hasDrawn = false;
        if (btnClearMask) btnClearMask.disabled = true;
        placeholderMsg.style.display = 'block';
        imageCanvas.style.display = 'none';
        maskCanvas.style.display = 'none';
        if (btnAutoRemove) btnAutoRemove.disabled = true;
        canvasWrapper.scrollIntoView({ behavior: 'smooth' });
    });
});
