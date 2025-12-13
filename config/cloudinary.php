<?php
require_once __DIR__ . '/../vendor/autoload.php'; 

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

// Load .env file
if (file_exists(__DIR__ . '/../.env')) {
    $env = parse_ini_file(__DIR__ . '/../.env');
    if (isset($env['CLOUDINARY_URL'])) {
        Configuration::instance($env['CLOUDINARY_URL']);
    }
}

function uploadToCloudinary($fileTempPath, $folder = 'marvel_characters') {
    try {
        $upload = new UploadApi();
        $result = $upload->upload($fileTempPath, [
            'folder' => $folder,
            'resource_type' => 'image'
        ]);
        return $result['secure_url'];
    } catch (Exception $e) {
        error_log("Cloudinary upload error: " . $e->getMessage());
        return false;
    }
}