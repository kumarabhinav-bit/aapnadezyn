<?php

class ImgBBUploader {
    private $apiKey;
    private $apiUrl = 'https://api.imgbb.com/1/upload';

    public function __construct($apiKey = 'f40e6e5d753aa5bc317d15bc76f89009') {
        $this->apiKey = $apiKey;
    }

    /**
     * Uploads an image to ImgBB
     *
     * @param string $filePath The absolute path to the local image file
     * @return string|false The URL of the uploaded image on success, or false on failure
     */
    public function upload($filePath) {
        if (!file_exists($filePath)) {
            return false;
        }

        // Get file contents and base64 encode it
        $imageData = file_get_contents($filePath);
        $base64Image = base64_encode($imageData);

        // Prepare POST data
        $postData = [
            'key' => $this->apiKey,
            'image' => $base64Image,
        ];

        // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // Disable SSL verification for local dev environments if needed, but better left enabled for prod
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 

        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Process response
        if ($httpCode === 200 && $response) {
            $responseData = json_decode($response, true);
            if (isset($responseData['success']) && $responseData['success'] === true) {
                // Return the direct image URL
                return $responseData['data']['url'];
            }
        }

        return false;
    }
}
