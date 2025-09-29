# 🤖 AI Integration Setup Guide

This guide will help you set up OpenAI API integration for intelligent internship analysis.

## Prerequisites

1. **OpenAI API Key**: You need an OpenAI API account and API key
2. **Web Server**: PHP-enabled web server (XAMPP, WAMP, or similar)
3. **Internet Connection**: Required for API calls

## Step 1: Get OpenAI API Key

1. Go to [OpenAI Platform](https://platform.openai.com/)
2. Sign up or log in to your account
3. Navigate to API Keys section
4. Create a new API key
5. Copy the key (it starts with `sk-`)

## Step 2: Configure the API Key

1. Open `config.php` in your project
2. Replace `YOUR_OPENAI_API_KEY_HERE` with your actual API key:

```php
define('OPENAI_API_KEY', 'sk-your-actual-api-key-here');
```

## Step 3: Test the Integration

1. Open `index.html` in your browser
2. Click "📋 Load Sample Data" to test with sample data
3. Fill in your profile information
4. Click "🚀 Rank My Internships!"
5. You should see "🤖 AI is analyzing your internships..." message

## Step 4: Troubleshooting

### Common Issues:

**"OpenAI API key not configured"**
- Make sure you've updated `config.php` with your actual API key
- Check that the key starts with `sk-`

**"AI Analysis Failed"**
- Check your internet connection
- Verify your API key is valid and has credits
- Check browser console (F12) for error messages

**"CORS Error"**
- Make sure you're running the files through a web server (not opening HTML directly)
- Use `http://localhost/` instead of `file://`

### API Costs:

- **GPT-4**: More expensive but better analysis (~$0.03 per request)
- **GPT-3.5-turbo**: Cheaper and faster (~$0.002 per request)

To change the model, edit `config.php`:
```php
define('OPENAI_MODEL', 'gpt-3.5-turbo'); // Change from 'gpt-4'
```

## Step 5: Customization

### Adjust AI Behavior:

Edit `config.php` to customize:
```php
define('MAX_TOKENS', 4000);        // Response length
define('TEMPERATURE', 0.7);        // Creativity (0.0-1.0)
define('AI_ENABLED', true);        // Enable/disable AI
```

### Modify AI Prompts:

Edit `ai_processor.php` to customize the AI prompts:
- `createAnalysisPrompt()` - For general analysis
- `createRankingPrompt()` - For ranking logic
- `createInsightsPrompt()` - For career insights

## Features

### AI-Powered Analysis:
- **Intelligent Matching**: AI analyzes your profile and preferences
- **Personalized Rankings**: Each internship gets a detailed AI analysis
- **Career Insights**: AI provides strategic career advice
- **Market Analysis**: AI considers industry trends and market conditions

### Fallback System:
- If AI fails, the system automatically falls back to standard analysis
- You can toggle AI on/off with the checkbox
- Standard analysis still provides good results

## Security Notes

- **Never commit your API key to version control**
- **Add `config.php` to `.gitignore` if using Git**
- **Consider using environment variables for production**

## Support

If you encounter issues:
1. Check the browser console (F12) for error messages
2. Verify your API key is correct
3. Ensure you have OpenAI API credits
4. Try the fallback standard analysis

---

**Happy AI-powered internship hunting! 🚀🤖**
