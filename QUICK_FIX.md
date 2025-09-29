# 🔧 Quick Fix for AI Analysis Issues

## Common Problems and Solutions

### 1. **"OpenAI API key not configured" Error**

**Solution:**
1. Open `ai_processor_simple.php`
2. Find this line: `$OPENAI_API_KEY = 'YOUR_OPENAI_API_KEY_HERE';`
3. Replace with your actual API key: `$OPENAI_API_KEY = 'sk-your-actual-key-here';`

### 2. **"AI Analysis Failed" Error**

**Quick Test:**
1. Open `test_ai.php` in your browser
2. Check the test results
3. Look for specific error messages

**Common Fixes:**
- **No API Key**: Get one from [OpenAI Platform](https://platform.openai.com/)
- **Invalid Key**: Make sure it starts with `sk-`
- **No Credits**: Add credits to your OpenAI account
- **Network Issues**: Check your internet connection

### 3. **"CORS Error" or "Failed to fetch"**

**Solution:**
- Make sure you're running through a web server (not opening HTML directly)
- Use `http://localhost/` instead of `file://`
- Try XAMPP, WAMP, or similar local server

### 4. **"HTTP 401" or "Unauthorized"**

**Solution:**
- Your API key is invalid or expired
- Get a new API key from OpenAI
- Make sure you have credits in your account

## Quick Setup Steps

### Step 1: Get API Key
1. Go to [OpenAI Platform](https://platform.openai.com/)
2. Sign up/login
3. Go to API Keys section
4. Create new key
5. Copy the key (starts with `sk-`)

### Step 2: Configure
1. Open `ai_processor_simple.php`
2. Replace `YOUR_OPENAI_API_KEY_HERE` with your key
3. Save the file

### Step 3: Test
1. Open `test_ai.php` in browser
2. Check if all tests pass
3. If tests pass, try the main app

## Alternative: Use Standard Analysis

If AI keeps failing, you can:
1. Uncheck "🤖 Use AI Analysis" checkbox
2. Use the standard hard-coded analysis
3. Still get good results without AI

## Emergency Fallback

If nothing works:
1. Click "Use Standard Analysis" button
2. The system will use the hard-coded algorithm
3. You'll still get ranked internships

## Cost Considerations

- **GPT-3.5-turbo**: ~$0.002 per request (cheap)
- **GPT-4**: ~$0.03 per request (more expensive)
- **Standard Analysis**: Free (no API needed)

## Still Having Issues?

1. Check browser console (F12) for error messages
2. Try the test script: `test_ai.php`
3. Use standard analysis as fallback
4. Make sure you're using a web server (not file://)

---

**The system will always work with standard analysis, even if AI fails!**
