<?php
// includes/config.php

// Load local .env file if it exists (for local development)
if (file_exists(__DIR__ . '/../.env')) {
    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) continue;
        
        if (strpos($line, '=') !== false) {
            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            
            // Remove optional quotes surrounding the value
            $value = trim($value, "\"'");
            
            if (getenv($name) === false) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }
}

// Define your Gemini API Key here
// Replace 'YOUR_GEMINI_API_KEY_HERE' with your actual key
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: 'YOUR_GEMINI_API_KEY_HERE');

// Define your n8n Webhook URL here
// Once you set this, chatbot requests will be routed to n8n instead of Gemini directly
define('N8N_WEBHOOK_URL', getenv('N8N_WEBHOOK_URL') ?: 'https://automation550.app.n8n.cloud/webhook-test/foodies-chatbot');

