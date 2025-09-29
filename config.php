<?php
// OpenAI API Configuration
// Replace 'YOUR_OPENAI_API_KEY_HERE' with your actual OpenAI API key
define('OPENAI_API_KEY', 'YOUR_OPENAI_API_KEY_HERE');

// API Configuration
define('OPENAI_API_URL', 'https://api.openai.com/v1/chat/completions');
define('OPENAI_MODEL', 'gpt-4'); // or 'gpt-3.5-turbo' for faster/cheaper responses
define('MAX_TOKENS', 4000);
define('TEMPERATURE', 0.7);

// Database Configuration (if using database features)
define('DB_HOST', 'localhost');
define('DB_NAME', 'internship_ranking');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Settings
define('AI_ENABLED', true);
define('FALLBACK_TO_STANDARD', true); // Fall back to standard analysis if AI fails
?>
