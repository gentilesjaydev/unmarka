<?php
require_once __DIR__ . '/../core/session.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/usage.php';

$allowance = checkUserProcessingAllowance();

require_once __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid py-4 animated-gradient-bg min-vh-100">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0">Image Editor</h2>
                
                <?php if (!$allowance['allowed']): ?>
                    <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill">Usage Limit Reached</span>
                <?php elseif ($allowance['type'] === 'guest'): ?>
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2 rounded-pill">Free Trial: <?= $allowance['limit'] - $allowance['used'] ?> left</span>
                <?php elseif ($allowance['is_unlimited']): ?>
                    <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill"><i class="bi bi-infinity"></i> Unlimited</span>
                <?php else: ?>
                    <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill">Remaining: <?= $allowance['limit'] - $allowance['used'] ?></span>
                <?php endif; ?>
            </div>

            <div class="editor-container glass-panel p-4 p-xl-5">
                <div class="row g-4">
                    <!-- Controls Sidebar -->
                    <div class="col-lg-3">
                        <div class="h-100 d-flex flex-column">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-primary mb-3"><i class="bi bi-1-circle-fill me-2"></i>Choose Image</label>
                                <input class="form-control form-control-lg bg-white bg-opacity-75" style="border-radius: 0.75rem;" type="file" id="imageInput" accept="image/jpeg, image/png, image/webp" <?= !$allowance['allowed'] ? 'disabled' : '' ?>>
                                <div class="form-text small mt-2">Max size: <?= isLoggedIn() ? getUserEffectivePlan()['max_file_size']/1024/1024 : 5 ?>MB</div>
                            </div>
                            
                            <hr class="text-muted opacity-25 my-4">

                            <div class="mb-4">
                                <label class="form-label fw-bold text-primary d-block mb-3"><i class="bi bi-2-circle-fill me-2"></i>Automatic Processing</label>
                                
                                <div class="mb-4 bg-light rounded-3 p-3 border text-center">
                                    <p class="text-muted small mb-0">Our Deep Learning AI model will automatically scan for and perfectly remove watermarks, grids, logos, and text.</p>
                                </div>
                                
                                <button class="btn btn-gradient-glow w-100 btn-lg rounded-pill py-3 fw-bold fs-5 shadow" id="btnAutoRemove" disabled>
                                    <i class="bi bi-magic me-2 pulse-icon"></i> 1-Click AI Removal
                                </button>
                                
                                <div class="form-text small mt-3 text-center text-muted">
                                    Our AI automatically detects and removes watermarks instantly.
                                </div>
                            </div>
                            
                            <hr class="text-muted opacity-25 my-4">
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold text-primary d-block mb-3"><i class="bi bi-brush me-2"></i>Manual Touch-Up (Optional)</label>
                                <p class="text-muted small">Use the brush to highlight stubborn areas (like translucent grey boxes) for removal.</p>
                                <div class="d-flex align-items-center mb-3">
                                    <label class="form-label mb-0 me-3 small fw-bold text-dark">Brush Size</label>
                                    <input type="range" class="form-range flex-grow-1" id="brushSize" min="5" max="100" value="30">
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-danger flex-grow-1 btn-sm rounded-pill fw-bold" id="btnClearMask" disabled>
                                        <i class="bi bi-eraser me-1"></i> Clear Brush
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <div class="canvas-wrapper bg-dark text-white shadow-lg position-relative overflow-hidden" id="canvasWrapper" style="border-radius: 1.25rem; border: none; box-shadow: inset 0 2px 15px rgba(0,0,0,0.5);">
                            <div class="text-center p-5 position-absolute top-50 start-50 translate-middle w-100" id="placeholderMsg">
                                <i class="bi bi-image display-1 text-white opacity-25 mb-3 pulse-icon"></i>
                                <h4 class="text-white-50 fw-light">Upload an image to unleash the AI</h4>
                            </div>
                            
                            <!-- Loading Overlay -->
                            <div id="loadingOverlay" class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="display: none !important; z-index: 10; background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);">
                                <div class="spinner-grow text-primary mb-4" style="width: 4rem; height: 4rem;" role="status"></div>
                                <h3 class="text-white fw-bold mb-2 tracking-tight">Reconstructing Pixels</h3>
                                <p class="text-white-50 mb-0">The AI is performing magic...</p>
                            </div>
                            
                            <!-- The canvases will be created via JS to handle dynamic sizing -->
                            <canvas id="imageCanvas" style="display:none;"></canvas>
                            <canvas id="maskCanvas" style="display:none; opacity: 0.6; pointer-events: auto; cursor: crosshair;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Result Area (hidden initially) -->
            <div id="resultArea" class="mt-4" style="display: none;">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden border border-success">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-check-circle-fill me-2"></i> Reconstruction Complete</h5>
                    </div>
                    <div class="card-body p-4 text-center bg-white">
                        <img id="resultImage" class="img-fluid rounded shadow-sm mb-4" style="max-height: 500px;" alt="Result">
                        <div>
                    <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
                        <a href="#" class="btn btn-gradient-glow btn-lg px-5 rounded-pill fw-bold" id="btnDownload" download="unmarka_result.jpg">
                            <i class="bi bi-download me-2"></i> Download Result
                        </a>
                        <button class="btn btn-outline-secondary btn-lg px-4 rounded-pill fw-bold" id="btnEditAgain">
                            <i class="bi bi-arrow-counterclockwise me-2"></i> Edit Another
                        </button>
                    </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script>
    const APP_URL = "<?= APP_URL ?>";
    const ALLOWED_TO_PROCESS = <?= $allowance['allowed'] ? 'true' : 'false' ?>;
    const USAGE_TYPE = "<?= $allowance['type'] ?>";
</script>
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
<script src="<?= APP_URL ?>/assets/js/editor.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
