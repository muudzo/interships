<?php
// Simple AI test script
require_once 'config.php';

echo "<h2>AI Analysis Test</h2>";

// Test 1: Check if config is loaded
echo "<h3>1. Configuration Test</h3>";
echo "AI Enabled: " . (AI_ENABLED ? "✅ Yes" : "❌ No") . "<br>";
echo "API Key Set: " . (OPENAI_API_KEY !== 'YOUR_OPENAI_API_KEY_HERE' ? "✅ Yes" : "❌ No") . "<br>";
echo "API URL: " . OPENAI_API_URL . "<br>";
echo "Model: " . OPENAI_MODEL . "<br>";

// Test 2: Test API connection
echo "<h3>2. API Connection Test</h3>";
if (OPENAI_API_KEY !== 'YOUR_OPENAI_API_KEY_HERE') {
    $testData = [
        'model' => OPENAI_MODEL,
        'messages' => [
            [
                'role' => 'user',
                'content' => 'Hello, this is a test. Please respond with "AI is working!"'
            ]
        ],
        'max_tokens' => 50,
        'temperature' => 0.1
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, OPENAI_API_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . OPENAI_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    echo "HTTP Code: " . $httpCode . "<br>";
    if ($error) {
        echo "CURL Error: " . $error . "<br>";
    }
    
    if ($httpCode === 200) {
        $decoded = json_decode($response, true);
        if (isset($decoded['choices'][0]['message']['content'])) {
            echo "✅ API Response: " . $decoded['choices'][0]['message']['content'] . "<br>";
        } else {
            echo "❌ Invalid API Response: " . $response . "<br>";
        }
    } else {
        echo "❌ API Error: " . $response . "<br>";
    }
} else {
    echo "❌ API Key not configured<br>";
}

// Test 3: Test file permissions
echo "<h3>3. File Permissions Test</h3>";
echo "Config file readable: " . (is_readable('config.php') ? "✅ Yes" : "❌ No") . "<br>";
echo "AI processor readable: " . (is_readable('ai_processor.php') ? "✅ Yes" : "❌ No") . "<br>";

// Test 4: Test JSON handling
echo "<h3>4. JSON Handling Test</h3>";
$testJson = json_encode(['test' => 'data']);
echo "JSON encoding: " . ($testJson ? "✅ Working" : "❌ Failed") . "<br>";

$testDecode = json_decode($testJson, true);
echo "JSON decoding: " . ($testDecode ? "✅ Working" : "❌ Failed") . "<br>";

echo "<h3>5. Next Steps</h3>";
if (OPENAI_API_KEY === 'YOUR_OPENAI_API_KEY_HERE') {
    echo "🔧 <strong>Action Required:</strong> Update your OpenAI API key in config.php<br>";
} else {
    echo "✅ API key is configured<br>";
}

echo "<p><a href='index.html'>← Back to Main App</a></p>";
?>
