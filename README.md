# 🎯 Internship Ranking System

A powerful tool to help you find the best internship matches based on your personal preferences and requirements.

## Features

- **Excel/CSV Import**: Upload your internship data from Excel or CSV files
- **Smart Ranking**: Algorithm ranks internships based on your weighted preferences
- **Visual Results**: See your best matches highlighted with match percentages
- **Comprehensive Data**: Track salary, location, company size, industry, and more
- **Simple Interface**: Clean, intuitive design that's easy to use

## How to Use

### 1. Prepare Your Data
Your Excel/CSV file should include columns like:
- Company
- Position
- Location
- Salary
- Duration
- Remote (work type)
- Industry
- Company_Size
- Description
- Requirements
- Benefits
- Deadline
- Start_Date
- Website
- Contact

### 2. Set Your Preferences
Rate the importance of each factor (1-10):
- **Company Size**: How important is the company size to you?
- **Salary**: How important is compensation?
- **Location**: How important is the work location?
- **Remote Work**: How important is remote work flexibility?
- **Duration**: How important is the internship length?
- **Industry**: How important is industry alignment?

### 3. Get Your Rankings
The system will:
- Calculate match scores for each internship
- Rank them from best to worst fit
- Show match percentages
- Highlight your top matches

## Setup Instructions

### Option 1: Simple Setup (No Database)
1. Open `index.html` in your web browser
2. Upload your Excel/CSV file
3. Set your preferences
4. Get your rankings!

### Option 2: Full Setup with Database
1. Install XAMPP or similar local server
2. Start Apache and MySQL services
3. Place files in your web server directory
4. Open `http://localhost/interships/` in your browser

## File Structure

```
interships/
├── index.html          # Main interface
├── script.js           # Frontend logic and ranking algorithm
├── process.php         # Backend API for data storage
├── sample_internships.csv  # Example data file
└── README.md           # This file
```

## Sample Data

A sample CSV file (`sample_internships.csv`) is included with 20 example internships from top companies like Google, Microsoft, Tesla, and more.

## How the Ranking Works

The system uses a weighted scoring algorithm:

1. **Factor Scoring**: Each internship is scored on different factors (1-10 scale)
2. **Weight Application**: Your preference weights multiply the factor scores
3. **Total Calculation**: Final score = Σ(factor_score × weight)
4. **Percentage**: Match percentage = (total_score / max_possible_score) × 100

## Customization

You can modify the ranking algorithm in `script.js`:
- Adjust scoring functions for different factors
- Add new factors to consider
- Change the weighting system
- Modify the display format

## Tips for Best Results

1. **Be Honest**: Rate your preferences accurately
2. **Complete Data**: Include as much information as possible in your Excel file
3. **Regular Updates**: Re-rank as your preferences change
4. **Multiple Sessions**: Save different preference sets for different scenarios

## Troubleshooting

- **File Upload Issues**: Make sure your Excel/CSV file has the correct column headers
- **No Results**: Check that your file contains data in the expected format
- **Browser Issues**: Use a modern browser (Chrome, Firefox, Safari, Edge)

## Support

If you encounter any issues:
1. Check the browser console for error messages
2. Verify your Excel/CSV file format
3. Ensure all required columns are present
4. Try with the sample data first

---

**Happy internship hunting! 🚀**
