<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/ImageProcessor.php';

class AIInpainting extends ImageProcessor {
    
    private string $apiUrl;
    
    public function __construct() {
        $this->apiUrl = defined('IOPAINT_URL') ? IOPAINT_URL : 'http://127.0.0.1:8080';
    }
    
    /**
     * Send the image and mask to the local IOPaint API.
     * Returns true on success, throws exception on failure.
     */
    public function process($sourceImagePath, $maskImagePath, $outputPath) {
        
        if (!function_exists('curl_init')) {
            throw new Exception("PHP cURL extension is required to use AI Inpainting.");
        }
        
        // IOPaint expects the mask to be a black & white image where white is the area to remove.
        $this->invertMaskForIOPaint($maskImagePath);

        $curl = curl_init();
        
        $srcExt = strtolower(pathinfo($sourceImagePath, PATHINFO_EXTENSION));
        $srcMime = 'image/jpeg';
        if ($srcExt === 'png') $srcMime = 'image/png';
        elseif ($srcExt === 'webp') $srcMime = 'image/webp';
        
        $imageB64 = "data:" . $srcMime . ";base64," . base64_encode(file_get_contents($sourceImagePath));
        $maskB64 = "data:image/png;base64," . base64_encode(file_get_contents($maskImagePath));
        
        $postData = [
            'image' => $imageB64,
            'mask'  => $maskB64,
            'hd_strategy' => 'Crop',
            'hd_strategy_crop_margin' => 128,
            'hd_strategy_crop_trigger_size' => 800
        ];
        
        $jsonPayload = json_encode($postData);
        
        curl_setopt_array($curl, [
            CURLOPT_URL => rtrim($this->apiUrl, '/') . '/api/v1/inpaint',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 300,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $jsonPayload,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Content-Length: ' . strlen($jsonPayload)
            ],
        ]);
        
        $response = curl_exec($curl);
        $httpcode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
            throw new Exception("cURL Error: Make sure IOPaint is running on " . $this->apiUrl . ". Error details: " . $err);
        }
        
        if ($httpcode !== 200) {
            throw new Exception("IOPaint API Error (HTTP $httpcode): The local AI server encountered an issue.");
        }
        
        if (empty($response)) {
            throw new Exception("IOPaint returned an empty response.");
        }
        
        $success = file_put_contents($outputPath, $response);
        
        if ($success === false) {
            throw new Exception("Failed to save the AI processed image to storage.");
        }
        
        return true;
    }
    
    private function invertMaskForIOPaint(string $maskPath) {
        $ext = strtolower(pathinfo($maskPath, PATHINFO_EXTENSION));
        if ($ext === 'png') {
            $img = imagecreatefrompng($maskPath);
        } else {
            $img = imagecreatefromjpeg($maskPath);
        }
        
        if (!$img) return;
        
        imagefilter($img, IMG_FILTER_NEGATE);
        
        if ($ext === 'png') {
            imagepng($img, $maskPath);
        } else {
            imagejpeg($img, $maskPath, 100);
        }
        
        imagedestroy($img);
    }
}
