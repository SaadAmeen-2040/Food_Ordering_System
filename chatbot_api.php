<?php
// chatbot_api.php
require_once 'includes/config.php';

header('Content-Type: application/json');

// 1. Handle GET actions (used by n8n tools to retrieve menu or order details)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    require_once 'includes/db_connect.php';
    
    $action = $_GET['action'];
    
    if ($action === 'get_menu') {
        // Query active foods with their category titles
        $query = "SELECT f.title, f.description, f.price, c.title AS category 
                  FROM foods f 
                  JOIN categories c ON f.category_id = c.id 
                  WHERE f.active = 'Yes' AND c.active = 'Yes'";
        $result = $conn->query($query);
        
        $menu = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $menu[] = [
                    'title' => $row['title'],
                    'description' => $row['description'],
                    'price' => (float)$row['price'],
                    'category' => $row['category']
                ];
            }
        }
        echo json_encode($menu);
        exit;
    }
    
    if ($action === 'check_order') {
        if (!isset($_GET['id'])) {
            echo json_encode(['error' => 'Order ID is required.']);
            exit;
        }
        
        $order_id = intval($_GET['id']);
        
        // Fetch order details
        $order_query = "SELECT o.id AS order_id, o.total_amount, o.order_date, o.status, u.full_name, u.phone 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        WHERE o.id = $order_id";
        $order_result = $conn->query($order_query);
        
        if ($order_result && $order_result->num_rows > 0) {
            $order = $order_result->fetch_assoc();
            
            // Fetch items in the order
            $items_query = "SELECT oi.quantity, oi.price, f.title 
                            FROM order_items oi 
                            JOIN foods f ON oi.food_id = f.id 
                            WHERE oi.order_id = $order_id";
            $items_result = $conn->query($items_query);
            
            $items = [];
            if ($items_result && $items_result->num_rows > 0) {
                while ($item_row = $items_result->fetch_assoc()) {
                    $items[] = [
                        'item' => $item_row['title'],
                        'quantity' => intval($item_row['quantity']),
                        'price' => (float)$item_row['price']
                    ];
                }
            }
            
            $response = [
                'order_id' => intval($order['order_id']),
                'customer' => $order['full_name'],
                'phone' => $order['phone'],
                'total_amount' => (float)$order['total_amount'],
                'order_date' => $order['order_date'],
                'status' => $order['status'],
                'items' => $items
            ];
            echo json_encode($response);
        } else {
            echo json_encode(['error' => "Order #$order_id not found."]);
        }
        exit;
    }
    
    echo json_encode(['error' => 'Invalid action.']);
    exit;
}

// 2. Handle POST request (used by front-end client chat box)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid request method.']);
    exit;
}

// Get the raw POST data
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

if (!isset($input['message'])) {
    echo json_encode(['error' => 'Message is required.']);
    exit;
}

$userMessage = $input['message'];
$history = isset($input['history']) ? $input['history'] : [];

// Route to n8n Workflow if configured
if (defined('N8N_WEBHOOK_URL') && N8N_WEBHOOK_URL !== '') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $n8nData = [
        "message" => $userMessage,
        "history" => $history,
        "session_id" => session_id()
    ];
    
    $ch = curl_init(N8N_WEBHOOK_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($n8nData));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if (curl_errno($ch)) {
        echo json_encode(['error' => 'n8n Proxy cURL error: ' . curl_error($ch)]);
        curl_close($ch);
        exit;
    }
    
    curl_close($ch);
    
    if ($httpCode !== 200) {
        echo json_encode(['error' => 'n8n Webhook returned error code ' . $httpCode, 'details' => json_decode($response)]);
        exit;
    }
    
    echo $response;
    exit;
}

// Fallback to direct Gemini API integration (if n8n is not configured)
$contents = [];
foreach ($history as $msg) {
    $contents[] = [
        "role" => $msg['role'] === 'bot' ? 'model' : 'user',
        "parts" => [["text" => $msg['content']]]
    ];
}

$contents[] = [
    "role" => "user",
    "parts" => [["text" => $userMessage]]
];

$data = [
    "contents" => $contents,
    "systemInstruction" => [
        "role" => "user",
        "parts" => [
            [
                "text" => "You are a helpful, friendly customer support assistant for 'Foodies', an online food ordering system. Answer questions about the menu, delivery, and orders. Be concise and polite."
            ]
        ]
    ]
];

$apiKey = GEMINI_API_KEY;
if ($apiKey === 'YOUR_GEMINI_API_KEY_HERE') {
    echo json_encode(['error' => 'Gemini API key is not configured.']);
    exit;
}

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . $apiKey;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    echo json_encode(['error' => 'cURL error: ' . curl_error($ch)]);
    curl_close($ch);
    exit;
}

curl_close($ch);

if ($httpCode !== 200) {
    echo json_encode(['error' => 'Gemini API error', 'details' => json_decode($response)]);
    exit;
}

$responseData = json_decode($response, true);

if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
    $botReply = $responseData['candidates'][0]['content']['parts'][0]['text'];
    echo json_encode(['reply' => $botReply]);
} else {
    echo json_encode(['error' => 'Invalid response from Gemini API.', 'details' => $responseData]);
}

