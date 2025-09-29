<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Database configuration
$host = 'localhost';
$dbname = 'internship_ranking';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If database doesn't exist, create it
    try {
        $pdo = new PDO("mysql:host=$host", $username, $password);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
        $pdo->exec("USE $dbname");
        
        // Create tables
        createTables($pdo);
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
        exit;
    }
}

function createTables($pdo) {
    // Create internships table
    $sql = "CREATE TABLE IF NOT EXISTS internships (
        id INT AUTO_INCREMENT PRIMARY KEY,
        company VARCHAR(255) NOT NULL,
        position VARCHAR(255) NOT NULL,
        location VARCHAR(255),
        salary DECIMAL(10,2),
        duration VARCHAR(100),
        remote VARCHAR(100),
        industry VARCHAR(255),
        company_size VARCHAR(100),
        description TEXT,
        requirements TEXT,
        benefits TEXT,
        application_deadline DATE,
        start_date DATE,
        website VARCHAR(500),
        contact VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    
    // Create user preferences table
    $sql = "CREATE TABLE IF NOT EXISTS user_preferences (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id VARCHAR(255) NOT NULL,
        company_size_weight INT DEFAULT 5,
        salary_weight INT DEFAULT 5,
        location_weight INT DEFAULT 5,
        remote_weight INT DEFAULT 5,
        duration_weight INT DEFAULT 5,
        industry_weight INT DEFAULT 5,
        preferred_industries TEXT,
        preferred_locations TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql);
    
    // Create rankings table
    $sql = "CREATE TABLE IF NOT EXISTS rankings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id VARCHAR(255) NOT NULL,
        internship_id INT,
        match_percentage INT,
        total_score DECIMAL(10,2),
        max_possible_score DECIMAL(10,2),
        ranking_position INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (internship_id) REFERENCES internships(id)
    )";
    $pdo->exec($sql);
}

// Handle different API endpoints
$action = $_GET['action'] ?? '';

switch($action) {
    case 'save_internships':
        saveInternships($pdo);
        break;
    case 'save_preferences':
        savePreferences($pdo);
        break;
    case 'save_rankings':
        saveRankings($pdo);
        break;
    case 'get_rankings':
        getRankings($pdo);
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

function saveInternships($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data || !isset($data['internships'])) {
        echo json_encode(['error' => 'No internship data provided']);
        return;
    }
    
    try {
        // Clear existing data for this session
        $sessionId = $data['session_id'] ?? uniqid();
        
        // Insert new internships
        $stmt = $pdo->prepare("INSERT INTO internships 
            (company, position, location, salary, duration, remote, industry, company_size, 
             description, requirements, benefits, application_deadline, start_date, website, contact) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $inserted = 0;
        foreach ($data['internships'] as $internship) {
            $stmt->execute([
                $internship['company'] ?? '',
                $internship['position'] ?? '',
                $internship['location'] ?? '',
                $internship['salary'] ?? 0,
                $internship['duration'] ?? '',
                $internship['remote'] ?? '',
                $internship['industry'] ?? '',
                $internship['companySize'] ?? '',
                $internship['description'] ?? '',
                $internship['requirements'] ?? '',
                $internship['benefits'] ?? '',
                $internship['applicationDeadline'] ?? null,
                $internship['startDate'] ?? null,
                $internship['website'] ?? '',
                $internship['contact'] ?? ''
            ]);
            $inserted++;
        }
        
        echo json_encode([
            'success' => true,
            'message' => "Successfully saved $inserted internships",
            'session_id' => $sessionId
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function savePreferences($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        echo json_encode(['error' => 'No preferences data provided']);
        return;
    }
    
    try {
        $sessionId = $data['session_id'] ?? uniqid();
        
        // Delete existing preferences for this session
        $stmt = $pdo->prepare("DELETE FROM user_preferences WHERE session_id = ?");
        $stmt->execute([$sessionId]);
        
        // Insert new preferences
        $stmt = $pdo->prepare("INSERT INTO user_preferences 
            (session_id, company_size_weight, salary_weight, location_weight, remote_weight, 
             duration_weight, industry_weight, preferred_industries, preferred_locations) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->execute([
            $sessionId,
            $data['companySize'] ?? 5,
            $data['salary'] ?? 5,
            $data['location'] ?? 5,
            $data['remote'] ?? 5,
            $data['duration'] ?? 5,
            $data['industry'] ?? 5,
            json_encode($data['preferredIndustries'] ?? []),
            json_encode($data['preferredLocations'] ?? [])
        ]);
        
        echo json_encode([
            'success' => true,
            'message' => 'Preferences saved successfully',
            'session_id' => $sessionId
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function saveRankings($pdo) {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data || !isset($data['rankings'])) {
        echo json_encode(['error' => 'No rankings data provided']);
        return;
    }
    
    try {
        $sessionId = $data['session_id'] ?? uniqid();
        
        // Delete existing rankings for this session
        $stmt = $pdo->prepare("DELETE FROM rankings WHERE session_id = ?");
        $stmt->execute([$sessionId]);
        
        // Insert new rankings
        $stmt = $pdo->prepare("INSERT INTO rankings 
            (session_id, internship_id, match_percentage, total_score, max_possible_score, ranking_position) 
            VALUES (?, ?, ?, ?, ?, ?)");
        
        $position = 1;
        foreach ($data['rankings'] as $ranking) {
            $stmt->execute([
                $sessionId,
                $ranking['id'],
                $ranking['matchPercentage'],
                $ranking['totalScore'],
                $ranking['maxPossibleScore'],
                $position++
            ]);
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Rankings saved successfully',
            'session_id' => $sessionId
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}

function getRankings($pdo) {
    $sessionId = $_GET['session_id'] ?? '';
    
    if (!$sessionId) {
        echo json_encode(['error' => 'Session ID required']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT i.*, r.match_percentage, r.ranking_position 
            FROM internships i 
            JOIN rankings r ON i.id = r.internship_id 
            WHERE r.session_id = ? 
            ORDER BY r.ranking_position
        ");
        $stmt->execute([$sessionId]);
        $rankings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'rankings' => $rankings
        ]);
        
    } catch(PDOException $e) {
        echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
    }
}
?>
