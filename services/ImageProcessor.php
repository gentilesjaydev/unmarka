<?php

abstract class ImageProcessor {
    
    /**
     * Reconstruct an area defined by the mask within the given image.
     * 
     * @param string $sourceImagePath Absolute path to source image
     * @param string $maskImagePath Absolute path to black/white mask image (black = to process)
     * @param string $outputPath Absolute path to save the result
     * @return bool True on success
     */
    abstract public function process($sourceImagePath, $maskImagePath, $outputPath);

}
