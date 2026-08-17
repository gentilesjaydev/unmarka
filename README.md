# UNMARKA

**Image Cleanup, Simplified.**

UNMARKA is a web application designed to remove unwanted marks, objects, and blemishes from your images. Simply upload an image, brush over the area you want to clean, and let UNMARKA reconstruct it seamlessly using intelligent image-processing techniques.

## Features

- **Simple Editing**: Paint exactly where you want UNMARKA to work, giving you complete control over the removal area.
- **No Account Required**: Try the service immediately. Guests receive 3 free removals without signing up.
- **Intelligent Processing**: Powered by advanced AI (via Replicate API) and traditional image inpainting algorithms to analyze surrounding pixels and rebuild the masked area.
- **Premium Plans**: Stripe integration for premium subscriptions, unlocking higher limits and advanced AI processing.
- **Responsive Design**: Works flawlessly on desktop, tablet, and mobile devices with full touch support.
- **Secure Handling**: Your files are temporarily processed and securely handled during reconstruction.

## How It Works

1. **Upload** – Choose an image from your device that you want to clean.
2. **Mark** – Paint exactly over the unwanted area.
3. **Reconstruct** – UNMARKA analyzes surrounding pixels to rebuild the area.
4. **Download** – Preview the reconstructed image and download the final result.

## Tech Stack

- **Frontend**: HTML, CSS, JavaScript (Bootstrap)
- **Backend**: PHP 
- **Image Processing**: Python (`opencv-python`), Replicate API for AI-based inpainting
- **Database**: MySQL / MariaDB
- **Payments**: Stripe API

## Setup & Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/gentilesjaydev/unmarka.git
   cd unmarka
   ```

2. **Database Configuration:**
   - Create a database for the application.
   - Import the schema from `database/schema.sql`.

3. **Environment Variables:**
   - Create a `.env` file in the root directory.
   - Add your necessary configuration keys (Database credentials, Stripe Keys, Replicate API Token). Example:
     ```env
     REPLICATE_API_TOKEN=your_token_here
     ```

4. **Python Dependencies:**
   - The application relies on a Python script (`services/ai_masker.py`) for processing.
   - Ensure Python 3 is installed along with OpenCV and the `requests` library:
     ```bash
     pip install opencv-python requests
     ```

5. **Permissions:**
   - Ensure that the directories handling file uploads and results (e.g., `storage/results`) have appropriate read and write permissions for the web server.

6. **Web Server:**
   - Point your local web server (Apache/Nginx/XAMPP) to the project folder.

## License

All rights reserved.
