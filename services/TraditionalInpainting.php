<?php
require_once __DIR__ . '/ImageProcessor.php';

class TraditionalInpainting extends ImageProcessor {
    
    /**
     * A traditional naive inpainting approach using PHP GD.
     * Finds mask boundary pixels, looks at unmasked neighbors, 
     * and averages colors to progressively fill the hole.
     */
    public function process($sourceImagePath, $maskImagePath, $outputPath) {
        if (!function_exists('imagecreatefromjpeg')) {
            throw new Exception("PHP GD extension is required for processing.");
        }

        // Load images
        $srcExt = strtolower(pathinfo($sourceImagePath, PATHINFO_EXTENSION));
        if ($srcExt == 'jpg' || $srcExt == 'jpeg') {
            $img = imagecreatefromjpeg($sourceImagePath);
        } elseif ($srcExt == 'png') {
            $img = imagecreatefrompng($sourceImagePath);
        } else {
            return false;
        }

        $maskImg = imagecreatefrompng($maskImagePath);
        if (!$img || !$maskImg) return false;

        $width = imagesx($img);
        $height = imagesy($img);

        // Ensure mask dimensions match
        if (imagesx($maskImg) != $width || imagesy($maskImg) != $height) {
            imagedestroy($img);
            imagedestroy($maskImg);
            return false;
        }

        // Build a 2D map: 1 = mask (needs processing), 0 = original image
        $maskMap = [];
        $unprocessedCount = 0;
        
        for ($y = 0; $y < $height; $y++) {
            $maskMap[$y] = [];
            for ($x = 0; $x < $width; $x++) {
                $rgba = imagecolorat($maskImg, $x, $y);
                $r = ($rgba >> 16) & 0xFF;
                // If red channel is 0 (it's black), we process it
                if ($r < 128) {
                    $maskMap[$y][$x] = 1; 
                    $unprocessedCount++;
                } else {
                    $maskMap[$y][$x] = 0;
                }
            }
        }
        
        imagedestroy($maskImg);

        // Fast Bidirectional Scanline Interpolation
        $horizImg = imagecreatetruecolor($width, $height);
        imagecopy($horizImg, $img, 0,0,0,0, $width, $height);
        
        // Horizontal pass
        for ($y = 0; $y < $height; $y++) {
            $inMask = false;
            $startX = -1;
            for ($x = 0; $x <= $width; $x++) {
                $isMask = ($x < $width) && ($maskMap[$y][$x] === 1);
                if ($isMask && !$inMask) { $inMask = true; $startX = $x; } 
                else if (!$isMask && $inMask) {
                    $inMask = false; $endX = $x - 1;
                    $colorL = ($startX > 0) ? imagecolorat($img, $startX - 1, $y) : -1;
                    $colorR = ($endX < $width - 1) ? imagecolorat($img, $endX + 1, $y) : -1;
                    if ($colorL == -1) $colorL = $colorR; if ($colorR == -1) $colorR = $colorL;
                    if ($colorL == -1) continue;
                    
                    $rL = ($colorL >> 16) & 0xFF; $gL = ($colorL >> 8) & 0xFF; $bL = $colorL & 0xFF;
                    $rR = ($colorR >> 16) & 0xFF; $gR = ($colorR >> 8) & 0xFF; $bR = $colorR & 0xFF;
                    $dist = $endX - $startX + 2;
                    for ($fillX = $startX; $fillX <= $endX; $fillX++) {
                        $ratio = ($fillX - $startX + 1) / $dist;
                        $r = (int)($rL + ($rR - $rL) * $ratio);
                        $g = (int)($gL + ($gR - $gL) * $ratio);
                        $b = (int)($bL + ($bR - $bL) * $ratio);
                        imagesetpixel($horizImg, $fillX, $y, imagecolorallocate($horizImg, $r, $g, $b));
                    }
                }
            }
        }

        // Vertical pass
        $vertImg = imagecreatetruecolor($width, $height);
        imagecopy($vertImg, $img, 0,0,0,0, $width, $height);
        
        for ($x = 0; $x < $width; $x++) {
            $inMask = false;
            $startY = -1;
            for ($y = 0; $y <= $height; $y++) {
                $isMask = ($y < $height) && ($maskMap[$y][$x] === 1);
                if ($isMask && !$inMask) { $inMask = true; $startY = $y; } 
                else if (!$isMask && $inMask) {
                    $inMask = false; $endY = $y - 1;
                    $colorT = ($startY > 0) ? imagecolorat($img, $x, $startY - 1) : -1;
                    $colorB = ($endY < $height - 1) ? imagecolorat($img, $x, $endY + 1) : -1;
                    if ($colorT == -1) $colorT = $colorB; if ($colorB == -1) $colorB = $colorT;
                    if ($colorT == -1) continue;
                    
                    $rT = ($colorT >> 16) & 0xFF; $gT = ($colorT >> 8) & 0xFF; $bT = $colorT & 0xFF;
                    $rB = ($colorB >> 16) & 0xFF; $gB = ($colorB >> 8) & 0xFF; $bB = $colorB & 0xFF;
                    $dist = $endY - $startY + 2;
                    for ($fillY = $startY; $fillY <= $endY; $fillY++) {
                        $ratio = ($fillY - $startY + 1) / $dist;
                        $r = (int)($rT + ($rB - $rT) * $ratio);
                        $g = (int)($gT + ($gB - $gT) * $ratio);
                        $b = (int)($bT + ($bB - $bT) * $ratio);
                        imagesetpixel($vertImg, $x, $fillY, imagecolorallocate($vertImg, $r, $g, $b));
                    }
                }
            }
        }

        // Average the two passes only inside the mask, write to a new blur layer
        $blurImg = imagecreatetruecolor($width, $height);
        imagecopy($blurImg, $img, 0,0,0,0, $width, $height);
        
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                if ($maskMap[$y][$x] === 1) {
                    $cH = imagecolorat($horizImg, $x, $y);
                    $cV = imagecolorat($vertImg, $x, $y);
                    
                    $r = (int)(((($cH >> 16) & 0xFF) + (($cV >> 16) & 0xFF)) / 2);
                    $g = (int)(((($cH >> 8) & 0xFF) + (($cV >> 8) & 0xFF)) / 2);
                    $b = (int)((($cH & 0xFF) + ($cV & 0xFF)) / 2);
                    
                    imagesetpixel($blurImg, $x, $y, imagecolorallocate($blurImg, $r, $g, $b));
                }
            }
        }
        
        imagedestroy($horizImg);
        imagedestroy($vertImg);
        
        // Heavily blur the entire layer to destroy the plaid lines and blend edges
        for ($i = 0; $i < 15; $i++) {
            imagefilter($blurImg, IMG_FILTER_GAUSSIAN_BLUR);
        }
        
        // Copy ONLY the blurred mask area back to the original pristine image
        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                if ($maskMap[$y][$x] === 1) {
                    $color = imagecolorat($blurImg, $x, $y);
                    imagesetpixel($img, $x, $y, $color);
                }
            }
        }
        
        imagedestroy($blurImg);
        
        // Save (removed the global imagefilter that ruined the entire photo)
        $result = imagejpeg($img, $outputPath, 100);
        imagedestroy($img);
        
        return $result;
    }
}
