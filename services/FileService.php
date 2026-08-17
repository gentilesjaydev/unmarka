<?php

class FileService {
    
    public static function base64ToImage(string $base64String, string $outputDir, string $prefix = 'img_') {
        $parts = explode(',', $base64String);
        if (count($parts) != 2) return false;
        
        $data = base64_decode($parts[1]);
        if ($data === false) return false;
        
        $mime = self::getMimeType($parts[0]);
        $ext = self::getExtensionFromMime($mime);
        if (!$ext) return false;
        
        $filename = uniqid($prefix) . '.' . $ext;
        $path = $outputDir . $filename;
        
        if (file_put_contents($path, $data)) {
            return $path;
        }
        return false;
    }
    
    private static function getMimeType(string $dataString) {
        preg_match('/data:image\/(.*?);/', $dataString, $matches);
        if (isset($matches[1])) {
            return 'image/' . $matches[1];
        }
        return null;
    }
    
    private static function getExtensionFromMime(string $mime) {
        $map = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];
        return $map[$mime] ?? false;
    }
    
    public static function validateImageSizeAndResolution(string $filepath, int $maxBytes, int $maxWidth, int $maxHeight) {
        $size = filesize($filepath);
        if ($size > $maxBytes) return false;
        
        $info = getimagesize($filepath);
        if (!$info) return false;
        
        $width = $info[0];
        $height = $info[1];
        
        if ($width > $maxWidth || $height > $maxHeight) {
            return false;
        }
        
        return true;
    }
}
