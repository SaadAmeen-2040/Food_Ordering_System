<?php
// includes/config.php

// Define your Gemini API Key here
// Replace 'YOUR_GEMINI_API_KEY_HERE' with your actual key
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: 'YOUR_GEMINI_API_KEY_HERE');

// Define your n8n Webhook URL here
// Once you set this, chatbot requests will be routed to n8n instead of Gemini directly
define('N8N_WEBHOOK_URL', getenv('N8N_WEBHOOK_URL') ?: 'https://automation550.app.n8n.cloud/webhook-test/foodies-chatbot');

