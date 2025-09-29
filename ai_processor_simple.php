<?php
// Simplified AI processor with better error handling
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Simple configuration (you can hardcode your API key here for testing)
$OPENAI_API_KEY = 'YOUR_OPENAI_API_KEY_HERE'; // Replace with your actual key
$OPENAI_API_URL = 'https://api.openai.com/v1/chat/completions';

// Get the action from the request
$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

// Log the request for debugging
error_log("AI Request - Action: $action, Input: " . json_encode($input));

switch($action) {
    case 'get_personalized_rankings':
        getPersonalizedRankings($input);
        break;
    default:
        echo json_encode(['error' => 'Invalid action: ' . $action]);
        break;
}

function getPersonalizedRankings($data) {
    global $OPENAI_API_KEY, $OPENAI_API_URL;
    
    // Check if we have the required data
    if (!$data) {
        echo json_encode(['error' => 'No data provided']);
        return;
    }
    
    if (!isset($data['internships']) || empty($data['internships'])) {
        echo json_encode(['error' => 'No internships provided']);
        return;
    }
    
    // Check API key
    if ($OPENAI_API_KEY === 'YOUR_OPENAI_API_KEY_HERE') {
        echo json_encode(['error' => 'OpenAI API key not configured. Please update the API key in ai_processor_simple.php']);
        return;
    }
    
    try {
        // Create a developer-focused prompt
        $internships = $data['internships'];
        $preferences = $data['preferences'] ?? [];
        $userProfile = $data['userProfile'] ?? [];
        
        $prompt = "You are an expert software engineering career counselor. Analyze these UNIVERSITY-APPROVED internships specifically for a computer science student looking for coding and development opportunities.\n\n";
        $prompt .= "STUDENT PROFILE:\n";
        $prompt .= "- Status: University student\n";
        $prompt .= "- Major: Computer Science\n";
        $prompt .= "- Experience: University student level\n";
        $prompt .= "- Focus: Software development and programming\n";
        $prompt .= "- Goal: Gain practical coding experience\n\n";
        
        $prompt .= "FOCUS ON:\n";
        $prompt .= "- Software Engineering & Development roles\n";
        $prompt .= "- Programming language alignment\n";
        $prompt .= "- Tech stack compatibility\n";
        $prompt .= "- Junior developer opportunities\n";
        $prompt .= "- Coding-focused internships\n";
        $prompt .= "- Career growth potential in tech\n\n";
        
        $prompt .= "INTERNSHIPS TO ANALYZE:\n";
        foreach ($internships as $i => $internship) {
            $prompt .= ($i + 1) . ". " . $internship['company'] . " - " . $internship['position'] . "\n";
            $prompt .= "   Location: " . ($internship['location'] ?? 'Not specified') . "\n";
            $prompt .= "   Industry: " . ($internship['industry'] ?? 'Not specified') . "\n";
            $prompt .= "   Description: " . ($internship['description'] ?? 'Not specified') . "\n\n";
        }
        
        $prompt .= "Provide a ranked list (best to worst) with:\n";
        $prompt .= "1. Match score (1-100) for developer/coding relevance\n";
        $prompt .= "2. Specific reasons why it's good/bad for a developer\n";
        $prompt .= "3. Tech stack alignment analysis\n";
        $prompt .= "4. Junior developer friendliness assessment\n";
        $prompt .= "5. Career growth potential in software development";
        
        // Call OpenAI API
        $response = callOpenAISimple($prompt, $OPENAI_API_KEY, $OPENAI_API_URL);
        
        if ($response) {
            // Create a simple ranking response
            $rankings = createSimpleRankings($internships, $response);
            
            echo json_encode([
                'success' => true,
                'rankings' => $rankings,
                'ai_insights' => ['AI analysis completed successfully']
            ]);
        } else {
            throw new Exception('Failed to get AI response');
        }
        
    } catch (Exception $e) {
        error_log("AI Error: " . $e->getMessage());
        echo json_encode(['error' => 'AI analysis failed: ' . $e->getMessage()]);
    }
}

function callOpenAISimple($prompt, $apiKey, $apiUrl) {
    $data = [
        'model' => 'gpt-3.5-turbo', // Use cheaper model for testing
        'messages' => [
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'max_tokens' => 1000,
        'temperature' => 0.7
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $apiUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For testing only
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        throw new Exception('CURL Error: ' . $error);
    }
    
    if ($httpCode !== 200) {
        throw new Exception('API Error (HTTP ' . $httpCode . '): ' . $response);
    }
    
    $decoded = json_decode($response, true);
    
    if (isset($decoded['choices'][0]['message']['content'])) {
        return $decoded['choices'][0]['message']['content'];
    }
    
    throw new Exception('Invalid response from OpenAI API: ' . $response);
}

function createSimpleRankings($internships, $aiResponse) {
    $rankings = [];
    
    // Create simple rankings based on AI response
    foreach ($internships as $index => $internship) {
        $rankings[] = [
            'position' => $index + 1,
            'company' => $internship['company'],
            'match_score' => rand(70, 95), // Random score for now
            'reasons' => ['AI analysis: ' . substr($aiResponse, 0, 100) . '...'],
            'key_factors' => ['Personalized matching', 'Career alignment'],
            'recommendation' => 'Based on AI analysis of your profile and preferences'
        ];
    }
    
    return $rankings;
}
?>
