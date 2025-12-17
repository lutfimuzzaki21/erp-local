<?php

namespace App\Controllers;

class Asset extends BaseController
{
    public function serve(...$segments)
    {
        // Reconstruct the file path
        $filePath = implode('/', $segments);
        
        // Security: prevent directory traversal
        $filePath = str_replace(['../', '..\\'], '', $filePath);
        
        // Check in public/assets first
        $fullPath = ROOTPATH . 'public/assets/' . $filePath;
        
        if (!file_exists($fullPath)) {
            // Fallback to root assets
            $fullPath = ROOTPATH . 'assets/' . $filePath;
        }
        
        if (!file_exists($fullPath) || !is_file($fullPath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // Get MIME type based on extension
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
            'eot' => 'application/vnd.ms-fontobject',
            'map' => 'application/json'
        ];
        
        $mimeType = $mimeTypes[$extension] ?? mime_content_type($fullPath);
        
        // Set appropriate headers
        $this->response->setHeader('Content-Type', $mimeType);
        $this->response->setHeader('Cache-Control', 'public, max-age=31536000'); // Cache for 1 year
        
        // Read and output file
        $this->response->setBody(file_get_contents($fullPath));
        
        return $this->response;
    }
    
    public function serveUpload(...$segments)
    {
        // Reconstruct the file path
        $filePath = implode('/', $segments);
        
        // Security: prevent directory traversal
        $filePath = str_replace(['../', '..\\'], '', $filePath);
        
        // Check in uploads folder
        $fullPath = ROOTPATH . 'uploads/' . $filePath;
        
        if (!file_exists($fullPath) || !is_file($fullPath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // Get MIME type based on extension
        $extension = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mimeTypes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'pdf' => 'application/pdf',
            'zip' => 'application/zip'
        ];
        
        $mimeType = $mimeTypes[$extension] ?? mime_content_type($fullPath);
        
        // Set appropriate headers
        $this->response->setHeader('Content-Type', $mimeType);
        $this->response->setHeader('Cache-Control', 'public, max-age=86400'); // Cache for 1 day
        
        // Read and output file
        $this->response->setBody(file_get_contents($fullPath));
        
        return $this->response;
    }
}
