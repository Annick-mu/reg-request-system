<?php
/**
 * Application Configuration (Minimal for submit_request.php)
 * 
 * Contains only AI API settings and essential configuration.
 */

return [
    // AI API settings
    'ai' => [
        'api_url' => 'http://localhost:5000',  // Adjust your AI prediction API URL here
        'timeout' => 30,                       // Timeout in seconds for AI API calls
    ],

    // You can add other minimal config if needed, e.g., DB settings or app name/version
    'app_name' => 'REG Request System',
    'version' => '1.0.0',
];
