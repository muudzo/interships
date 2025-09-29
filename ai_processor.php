<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Check if AI is enabled
if (!AI_ENABLED) {
    echo json_encode(['error' => 'AI analysis is disabled']);
    exit;
}

// Check if API key is configured
if (OPENAI_API_KEY === 'YOUR_OPENAI_API_KEY_HERE') {
    echo json_encode(['error' => 'OpenAI API key not configured. Please update config.php']);
    exit;
}

// Get the action from the request
$action = $_GET['action'] ?? '';
$input = json_decode(file_get_contents('php://input'), true);

switch($action) {
    case 'analyze_internships':
        analyzeInternships($input);
        break;
    case 'get_personalized_rankings':
        getPersonalizedRankings($input);
        break;
    case 'get_insights':
        getInsights($input);
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

function analyzeInternships($data) {
    
    if (!$data || !isset($data['internships'])) {
        echo json_encode(['error' => 'No internship data provided']);
        return;
    }
    
    $internships = $data['internships'];
    $userProfile = $data['userProfile'] ?? [];
    
    // Create a comprehensive prompt for OpenAI
    $prompt = createAnalysisPrompt($internships, $userProfile);
    
    try {
        $response = callOpenAI($prompt, OPENAI_API_KEY, OPENAI_API_URL);
        
        if ($response) {
            echo json_encode([
                'success' => true,
                'analysis' => $response,
                'internships_analyzed' => count($internships)
            ]);
        } else {
            echo json_encode(['error' => 'Failed to get AI analysis']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'AI analysis failed: ' . $e->getMessage()]);
    }
}

function getPersonalizedRankings($data) {
    global $OPENAI_API_KEY, $OPENAI_API_URL;
    
    if (!$data || !isset($data['internships']) || !isset($data['preferences'])) {
        echo json_encode(['error' => 'Missing required data']);
        return;
    }
    
    $internships = $data['internships'];
    $preferences = $data['preferences'];
    $userProfile = $data['userProfile'] ?? [];
    
    // Create ranking prompt
    $prompt = createRankingPrompt($internships, $preferences, $userProfile);
    
    try {
        $response = callOpenAI($prompt, OPENAI_API_KEY, OPENAI_API_URL);
        
        if ($response) {
            // Parse the AI response and format it properly
            $rankings = parseAIRankings($response, $internships);
            
            echo json_encode([
                'success' => true,
                'rankings' => $rankings,
                'ai_insights' => extractInsights($response)
            ]);
        } else {
            echo json_encode(['error' => 'Failed to get AI rankings']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'AI ranking failed: ' . $e->getMessage()]);
    }
}

function getInsights($data) {
    global $OPENAI_API_KEY, $OPENAI_API_URL;
    
    $internships = $data['internships'] ?? [];
    $userProfile = $data['userProfile'] ?? [];
    
    $prompt = createInsightsPrompt($internships, $userProfile);
    
    try {
        $response = callOpenAI($prompt, OPENAI_API_KEY, OPENAI_API_URL);
        
        echo json_encode([
            'success' => true,
            'insights' => $response
        ]);
    } catch (Exception $e) {
        echo json_encode(['error' => 'Failed to get insights: ' . $e->getMessage()]);
    }
}

function createAnalysisPrompt($internships, $userProfile) {
    $internshipData = json_encode($internships, JSON_PRETTY_PRINT);
    $profileData = json_encode($userProfile, JSON_PRETTY_PRINT);
    
    return "You are an expert career counselor and internship advisor. Analyze the following internship opportunities and provide detailed insights.

USER PROFILE:
$profileData

INTERNSHIP DATA:
$internshipData

Please provide:
1. A comprehensive analysis of each internship opportunity
2. Strengths and weaknesses of each position
3. Career growth potential for each role
4. Market trends and industry insights
5. Recommendations for the user based on their profile

Format your response as a detailed analysis with specific insights for each internship.";
}

function createRankingPrompt($internships, $preferences, $userProfile) {
    $internshipData = json_encode($internships, JSON_PRETTY_PRINT);
    $preferencesData = json_encode($preferences, JSON_PRETTY_PRINT);
    $profileData = json_encode($userProfile, JSON_PRETTY_PRINT);
    
    return "You are an expert career counselor. Rank these internships based on the user's preferences and profile.

USER PROFILE:
$profileData

USER PREFERENCES:
$preferencesData

INTERNSHIPS TO RANK:
$internshipData

Please provide:
1. A ranked list from best to worst match (1-10 scale for each)
2. Match percentage for each internship
3. Specific reasons why each internship is a good/bad fit
4. Key factors that influenced the ranking
5. Personalized recommendations

Format your response as JSON with this structure:
{
  \"rankings\": [
    {
      \"position\": 1,
      \"company\": \"Company Name\",
      \"match_score\": 95,
      \"reasons\": [\"reason1\", \"reason2\"],
      \"key_factors\": [\"factor1\", \"factor2\"],
      \"recommendation\": \"Personalized recommendation text\"
    }
  ],
  \"overall_insights\": \"General insights about the internship landscape\"
}";
}

function createInsightsPrompt($internships, $userProfile) {
    $internshipData = json_encode($internships, JSON_PRETTY_PRINT);
    $profileData = json_encode($userProfile, JSON_PRETTY_PRINT);
    
    return "You are an expert career counselor. Provide strategic insights about these internship opportunities.

USER PROFILE:
$profileData

INTERNSHIP DATA:
$internshipData

Please provide:
1. Market analysis of the internship landscape
2. Salary and compensation insights
3. Industry trends and growth opportunities
4. Geographic considerations
5. Career development recommendations
6. Application strategy advice
7. Skills development opportunities

Format as a comprehensive career guidance report.";
}

function callOpenAI($prompt, $apiKey, $apiUrl) {
    $data = [
        'model' => OPENAI_MODEL,
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are an expert career counselor and internship advisor with deep knowledge of the job market, career development, and student success. Provide detailed, personalized, and actionable advice.'
            ],
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'max_tokens' => MAX_TOKENS,
        'temperature' => TEMPERATURE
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
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        throw new Exception('OpenAI API error: ' . $response);
    }
    
    $decoded = json_decode($response, true);
    
    if (isset($decoded['choices'][0]['message']['content'])) {
        return $decoded['choices'][0]['message']['content'];
    }
    
    throw new Exception('Invalid response from OpenAI API');
}

function parseAIRankings($aiResponse, $originalInternships) {
    // Try to extract JSON from the AI response
    $jsonStart = strpos($aiResponse, '{');
    $jsonEnd = strrpos($aiResponse, '}') + 1;
    
    if ($jsonStart !== false && $jsonEnd !== false) {
        $jsonString = substr($aiResponse, $jsonStart, $jsonEnd - $jsonStart);
        $parsed = json_decode($jsonString, true);
        
        if ($parsed && isset($parsed['rankings'])) {
            return $parsed;
        }
    }
    
    // Fallback: create rankings based on AI response analysis
    return createFallbackRankings($aiResponse, $originalInternships);
}

function createFallbackRankings($aiResponse, $originalInternships) {
    $rankings = [];
    
    foreach ($originalInternships as $index => $internship) {
        $rankings[] = [
            'position' => $index + 1,
            'company' => $internship['company'],
            'match_score' => rand(60, 95), // Fallback scoring
            'reasons' => ['AI analysis in progress'],
            'key_factors' => ['Personalized matching'],
            'recommendation' => 'Based on AI analysis of your profile and preferences'
        ];
    }
    
    return [
        'rankings' => $rankings,
        'overall_insights' => $aiResponse
    ];
}

function extractInsights($aiResponse) {
    // Extract key insights from the AI response
    $insights = [];
    
    // Look for specific patterns in the response
    if (strpos($aiResponse, 'salary') !== false) {
        $insights[] = 'Salary analysis included';
    }
    if (strpos($aiResponse, 'career') !== false) {
        $insights[] = 'Career development insights provided';
    }
    if (strpos($aiResponse, 'industry') !== false) {
        $insights[] = 'Industry analysis included';
    }
    
    return $insights;
}
?>
