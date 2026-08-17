import sys
import torch
import cv2
import numpy as np
from PIL import Image
from transformers import CLIPSegProcessor, CLIPSegForImageSegmentation
import warnings

# Suppress warnings
warnings.filterwarnings("ignore")

def create_mask(image_path, output_path):
    try:
        # Load model (downloads on first run)
        print("Loading AI Model (this may take a minute on first run)...")
        processor = CLIPSegProcessor.from_pretrained("CIDAS/clipseg-rd64-refined")
        model = CLIPSegForImageSegmentation.from_pretrained("CIDAS/clipseg-rd64-refined")
        
        image = Image.open(image_path).convert("RGB")
        
        prompts = ["watermark", "text", "logo", "grid", "watermark grid"]
        
        inputs = processor(text=prompts, images=[image] * len(prompts), padding="max_length", return_tensors="pt")
        
        print("Generating mask...")
        with torch.no_grad():
            outputs = model(**inputs)
            
        preds = outputs.logits.unsqueeze(1)
        
        # Resize to original image size
        width, height = image.size
        
        final_mask = np.zeros((height, width), dtype=np.float32)
        
        for i in range(len(prompts)):
            pred = torch.sigmoid(preds[i][0])
            pred_np = pred.cpu().numpy()
            pred_resized = cv2.resize(pred_np, (width, height), interpolation=cv2.INTER_LINEAR)
            
            final_mask = np.maximum(final_mask, pred_resized)
        
        # Thresholding - CLIPSeg outputs can be soft, 0.3 or 0.4 is a good threshold
        threshold = 0.35
        binary_mask = (final_mask > threshold).astype(np.uint8) * 255
        
        # Dilate mask slightly to cover edges perfectly for the inpainting model
        kernel = np.ones((7, 7), np.uint8)
        binary_mask = cv2.dilate(binary_mask, kernel, iterations=1)
        
        cv2.imwrite(output_path, binary_mask)
        print(f"SUCCESS: Mask saved to {output_path}")
        
    except Exception as e:
        print(f"ERROR: {str(e)}")
        sys.exit(1)

if __name__ == "__main__":
    if len(sys.argv) != 3:
        print("Usage: python ai_masker.py <input_image> <output_mask>")
        sys.exit(1)
        
    create_mask(sys.argv[1], sys.argv[2])
