// Global variables
let internshipData = [];
let userPreferences = {};
let userProfile = {};
let aiEnabled = true; // Toggle for AI vs hard-coded analysis

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    setupFileUpload();
});

// Setup file upload functionality
function setupFileUpload() {
    const fileInput = document.getElementById('excelFile');
    const fileStatus = document.getElementById('file-status');
    
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            console.log('File selected:', file.name);
            
            // Show loading status
            showFileStatus('Processing file...', 'loading');
            
            processExcelFile(file);
        }
    });
}

// Show file processing status
function showFileStatus(message, type) {
    const fileStatus = document.getElementById('file-status');
    fileStatus.style.display = 'block';
    fileStatus.textContent = message;
    
    // Set colors based on type
    if (type === 'loading') {
        fileStatus.style.backgroundColor = '#e3f2fd';
        fileStatus.style.color = '#1976d2';
        fileStatus.style.border = '1px solid #bbdefb';
    } else if (type === 'success') {
        fileStatus.style.backgroundColor = '#e8f5e8';
        fileStatus.style.color = '#2e7d32';
        fileStatus.style.border = '1px solid #c8e6c9';
    } else if (type === 'error') {
        fileStatus.style.backgroundColor = '#ffebee';
        fileStatus.style.color = '#c62828';
        fileStatus.style.border = '1px solid #ffcdd2';
    }
}

// Process uploaded Excel/CSV file
function processExcelFile(file) {
    const reader = new FileReader();
    
    reader.onload = function(e) {
        try {
            const data = e.target.result;
            let workbook;
            
            // Check file extension to determine processing method
            const fileName = file.name.toLowerCase();
            
            if (fileName.endsWith('.csv')) {
                // Handle CSV files
                const csvText = e.target.result;
                const jsonData = parseCSV(csvText);
                internshipData = processInternshipData(jsonData);
            } else {
                // Handle Excel files
                workbook = XLSX.read(data, { type: 'binary' });
                
                // Get the first worksheet
                const firstSheetName = workbook.SheetNames[0];
                const worksheet = workbook.Sheets[firstSheetName];
                
                // Convert to JSON
                const jsonData = XLSX.utils.sheet_to_json(worksheet);
                internshipData = processInternshipData(jsonData);
            }
            
            console.log('Processed internships:', internshipData.length);
            
            // Show success message
            showFileStatus(`✅ Successfully loaded ${internshipData.length} internships!`, 'success');
            
            // Automatically start AI analysis
            setTimeout(() => {
                processRankings();
            }, 1500);
            
        } catch (error) {
            console.error('Error processing file:', error);
            showFileStatus(`❌ Error processing file: ${error.message}`, 'error');
        }
    };
    
    // Use appropriate reading method based on file type
    const fileName = file.name.toLowerCase();
    if (fileName.endsWith('.csv')) {
        reader.readAsText(file);
    } else {
        reader.readAsBinaryString(file);
    }
}

// Parse CSV text into JSON format
function parseCSV(csvText) {
    const lines = csvText.split('\n');
    const headers = lines[0].split(',').map(header => header.trim().replace(/"/g, ''));
    const data = [];
    
    for (let i = 1; i < lines.length; i++) {
        if (lines[i].trim()) {
            const values = lines[i].split(',').map(value => value.trim().replace(/"/g, ''));
            const row = {};
            
            headers.forEach((header, index) => {
                row[header] = values[index] || '';
            });
            
            data.push(row);
        }
    }
    
    return data;
}

// Process raw internship data into standardized format
function processInternshipData(rawData) {
    return rawData.map((row, index) => {
        // Map common column names to standardized format
        const internship = {
            id: index + 1,
            company: row.Company || row.company || row.Company_Name || '',
            position: row.Position || row.position || row.Job_Title || row.Title || '',
            location: row.Location || row.location || row.City || '',
            salary: parseFloat(row.Salary || row.salary || row.Stipend || row.Pay || 0) || 0,
            duration: row.Duration || row.duration || row.Length || '',
            remote: row.Remote || row.remote || row.Work_Type || '',
            industry: row.Industry || row.industry || row.Sector || '',
            companySize: row.Company_Size || row.company_size || row.Size || '',
            description: row.Description || row.description || row.Notes || '',
            requirements: row.Requirements || row.requirements || row.Qualifications || '',
            benefits: row.Benefits || row.benefits || row.Perks || '',
            applicationDeadline: row.Deadline || row.deadline || row.Application_Deadline || '',
            startDate: row.Start_Date || row.start_date || row.Start || '',
            website: row.Website || row.website || row.URL || '',
            contact: row.Contact || row.contact || row.Email || ''
        };
        
        return internship;
    });
}

// Process rankings automatically for developer internships
function processRankings() {
    // Set default profile for university-approved internships
    userProfile = {
        major: 'Computer Science',
        experience: 'University student',
        skills: 'Programming and software development',
        careerGoals: 'Software development career',
        graduationYear: 'Current student',
        gpa: 'University student',
        preferredTechStack: 'General development'
    };
    
    // Set preferences for developer-focused analysis
    userPreferences = {
        focusOnDevelopment: true,
        prioritizeCodingRoles: true,
        techStackAlignment: true,
        juniorDeveloperFriendly: true,
        universityApproved: true
    };
    
    // Show results section
    document.getElementById('results-section').classList.remove('hidden');
    
    // Start AI analysis immediately
    processWithAI();
}

// Process rankings using AI
async function processWithAI() {
    const resultsContainer = document.getElementById('results-container');
    resultsContainer.innerHTML = `
        <div class="loading">
            <div class="spinner"></div>
            <p>🤖 AI is analyzing your internships...</p>
            <p style="font-size: 14px; color: #666;">This may take a few moments</p>
        </div>
    `;
    
    try {
        // Try the simplified AI processor first
        const response = await fetch('ai_processor_simple.php?action=get_personalized_rankings', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                internships: internshipData,
                preferences: userPreferences,
                userProfile: userProfile
            })
        });
        
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        
        const data = await response.json();
        console.log('AI Response:', data);
        
        if (data.success) {
            displayAIResults(data.rankings, data.ai_insights);
        } else {
            throw new Error(data.error || 'AI analysis failed');
        }
        
    } catch (error) {
        console.error('AI processing error:', error);
        resultsContainer.innerHTML = `
            <div style="text-align: center; padding: 40px; color: #c62828;">
                <h3>❌ AI Analysis Failed</h3>
                <p><strong>Error:</strong> ${error.message}</p>
                <p>This could be due to:</p>
                <ul style="text-align: left; display: inline-block; margin: 10px 0;">
                    <li>OpenAI API key not configured</li>
                    <li>No internet connection</li>
                    <li>API rate limits exceeded</li>
                    <li>Invalid API key</li>
                </ul>
                <div style="margin-top: 20px;">
                    <button class="btn" onclick="fallbackToStandard()" style="margin-right: 10px;">Use Standard Analysis</button>
                    <button class="btn" onclick="testAIConnection()" style="background: #17a2b8;">Test AI Connection</button>
                </div>
            </div>
        `;
    }
}

// Fallback to standard analysis
function fallbackToStandard() {
    const rankedInternships = calculateRankings(internshipData, userPreferences);
    displayResults(rankedInternships);
}

// Test AI connection
async function testAIConnection() {
    const resultsContainer = document.getElementById('results-container');
    resultsContainer.innerHTML = `
        <div class="loading">
            <div class="spinner"></div>
            <p>🔧 Testing AI connection...</p>
        </div>
    `;
    
    try {
        const response = await fetch('test_ai.php');
        const html = await response.text();
        
        resultsContainer.innerHTML = `
            <div style="background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: left;">
                <h3>🔧 AI Connection Test Results</h3>
                <div style="background: white; padding: 15px; border-radius: 8px; margin-top: 10px; font-family: monospace; font-size: 14px; white-space: pre-wrap;">${html}</div>
                <div style="margin-top: 15px;">
                    <button class="btn" onclick="fallbackToStandard()">Use Standard Analysis</button>
                    <button class="btn" onclick="processWithAI()" style="background: #28a745; margin-left: 10px;">Try AI Again</button>
                </div>
            </div>
        `;
    } catch (error) {
        resultsContainer.innerHTML = `
            <div style="text-align: center; padding: 40px; color: #c62828;">
                <h3>❌ Test Failed</h3>
                <p>Could not run AI connection test: ${error.message}</p>
                <button class="btn" onclick="fallbackToStandard()">Use Standard Analysis</button>
            </div>
        `;
    }
}

// Display AI-powered results
function displayAIResults(rankings, insights) {
    const container = document.getElementById('results-container');
    
    if (!rankings || rankings.length === 0) {
        container.innerHTML = '<p>No rankings available from AI analysis.</p>';
        return;
    }
    
    let html = '';
    
    // Add AI insights section
    if (insights && insights.length > 0) {
        html += `
            <div class="ai-insights" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px;">
                <h3>🤖 AI Insights</h3>
                <ul style="margin: 10px 0; padding-left: 20px;">
                    ${insights.map(insight => `<li>${insight}</li>`).join('')}
                </ul>
            </div>
        `;
    }
    
    // Add rankings
    rankings.forEach((ranking, index) => {
        const matchClass = ranking.match_score >= 80 ? 'top-match' : 
                          ranking.match_score >= 60 ? 'good-match' : '';
        
        html += `
            <div class="internship-card ${matchClass}">
                <div class="match-score">${ranking.match_score}% AI Match</div>
                <h3>${ranking.company} - ${ranking.position || 'Position'}</h3>
                <div class="internship-details">
                    <div class="ai-reasons" style="margin-bottom: 15px;">
                        <strong>🤖 AI Analysis:</strong>
                        <ul style="margin: 5px 0; padding-left: 20px;">
                            ${ranking.reasons ? ranking.reasons.map(reason => `<li>${reason}</li>`).join('') : ''}
                        </ul>
                    </div>
                    <div class="key-factors" style="margin-bottom: 15px;">
                        <strong>🎯 Key Factors:</strong>
                        <ul style="margin: 5px 0; padding-left: 20px;">
                            ${ranking.key_factors ? ranking.key_factors.map(factor => `<li>${factor}</li>`).join('') : ''}
                        </ul>
                    </div>
                    <div class="ai-recommendation" style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-top: 10px;">
                        <strong>💡 AI Recommendation:</strong>
                        <p style="margin: 5px 0;">${ranking.recommendation || 'Based on AI analysis of your profile and preferences.'}</p>
                    </div>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// Calculate ranking scores for internships
function calculateRankings(internships, preferences) {
    return internships.map(internship => {
        let totalScore = 0;
        let maxPossibleScore = 0;
        const factors = [];
        
        // Company Size Score
        const companySizeScore = calculateCompanySizeScore(internship.companySize, preferences.companySize);
        totalScore += companySizeScore * preferences.companySize;
        maxPossibleScore += 10 * preferences.companySize;
        factors.push({ name: 'Company Size', score: companySizeScore, weight: preferences.companySize });
        
        // Salary Score
        const salaryScore = calculateSalaryScore(internship.salary, preferences.salary);
        totalScore += salaryScore * preferences.salary;
        maxPossibleScore += 10 * preferences.salary;
        factors.push({ name: 'Salary', score: salaryScore, weight: preferences.salary });
        
        // Location Score
        const locationScore = calculateLocationScore(internship.location, preferences.preferredLocations, preferences.location);
        totalScore += locationScore * preferences.location;
        maxPossibleScore += 10 * preferences.location;
        factors.push({ name: 'Location', score: locationScore, weight: preferences.location });
        
        // Remote Work Score
        const remoteScore = calculateRemoteScore(internship.remote, preferences.remote);
        totalScore += remoteScore * preferences.remote;
        maxPossibleScore += 10 * preferences.remote;
        factors.push({ name: 'Remote Work', score: remoteScore, weight: preferences.remote });
        
        // Duration Score
        const durationScore = calculateDurationScore(internship.duration, preferences.duration);
        totalScore += durationScore * preferences.duration;
        maxPossibleScore += 10 * preferences.duration;
        factors.push({ name: 'Duration', score: durationScore, weight: preferences.duration });
        
        // Industry Score
        const industryScore = calculateIndustryScore(internship.industry, preferences.preferredIndustries, preferences.industry);
        totalScore += industryScore * preferences.industry;
        maxPossibleScore += 10 * preferences.industry;
        factors.push({ name: 'Industry', score: industryScore, weight: preferences.industry });
        
        // Calculate final match percentage
        const matchPercentage = maxPossibleScore > 0 ? Math.round((totalScore / maxPossibleScore) * 100) : 0;
        
        return {
            ...internship,
            matchPercentage,
            factors,
            totalScore,
            maxPossibleScore
        };
    }).sort((a, b) => b.matchPercentage - a.matchPercentage);
}

// Scoring functions for different factors
function calculateCompanySizeScore(companySize, weight) {
    if (!companySize || weight === 1) return 5; // Neutral score if not important
    
    const size = companySize.toString().toLowerCase();
    if (size.includes('startup') || size.includes('small')) return 3;
    if (size.includes('medium')) return 6;
    if (size.includes('large') || size.includes('enterprise')) return 8;
    if (size.includes('fortune') || size.includes('500')) return 10;
    
    return 5; // Default neutral score
}

function calculateSalaryScore(salary, weight) {
    if (!salary || weight === 1) return 5;
    
    // Normalize salary to 1-10 scale (assuming range of 0-10000)
    const normalizedScore = Math.min(10, Math.max(1, (salary / 1000) * 2));
    return normalizedScore;
}

function calculateLocationScore(location, preferredLocations, weight) {
    if (!location || weight === 1) return 5;
    
    const loc = location.toLowerCase();
    
    // Check for exact matches
    for (let preferred of preferredLocations) {
        if (loc.includes(preferred.toLowerCase())) {
            return 10;
        }
    }
    
    // Check for remote work
    if (loc.includes('remote') || loc.includes('virtual')) {
        return 8;
    }
    
    return 5; // Default score
}

function calculateRemoteScore(remote, weight) {
    if (!remote || weight === 1) return 5;
    
    const remoteStr = remote.toLowerCase();
    if (remoteStr.includes('remote') || remoteStr.includes('virtual')) return 10;
    if (remoteStr.includes('hybrid')) return 7;
    if (remoteStr.includes('on-site') || remoteStr.includes('office')) return 3;
    
    return 5;
}

function calculateDurationScore(duration, weight) {
    if (!duration || weight === 1) return 5;
    
    const dur = duration.toLowerCase();
    if (dur.includes('3 months') || dur.includes('12 weeks')) return 8;
    if (dur.includes('6 months') || dur.includes('24 weeks')) return 6;
    if (dur.includes('1 year') || dur.includes('12 months')) return 4;
    
    return 5;
}

function calculateIndustryScore(industry, preferredIndustries, weight) {
    if (!industry || weight === 1) return 5;
    
    const ind = industry.toLowerCase();
    
    // Check for exact matches
    for (let preferred of preferredIndustries) {
        if (ind.includes(preferred.toLowerCase())) {
            return 10;
        }
    }
    
    return 5; // Default score
}

// Display ranked results
function displayResults(rankedInternships) {
    const container = document.getElementById('results-container');
    
    if (rankedInternships.length === 0) {
        container.innerHTML = '<p>No internships found. Please check your data file.</p>';
        return;
    }
    
    let html = '';
    
    rankedInternships.forEach((internship, index) => {
        const matchClass = internship.matchPercentage >= 80 ? 'top-match' : 
                          internship.matchPercentage >= 60 ? 'good-match' : '';
        
        html += `
            <div class="internship-card ${matchClass}">
                <div class="match-score">${internship.matchPercentage}% Match</div>
                <h3>${internship.position} at ${internship.company}</h3>
                <div class="internship-details">
                    <p><strong>Location:</strong> ${internship.location}</p>
                    <p><strong>Salary:</strong> $${internship.salary.toLocaleString()}</p>
                    <p><strong>Duration:</strong> ${internship.duration}</p>
                    <p><strong>Industry:</strong> ${internship.industry}</p>
                    <p><strong>Company Size:</strong> ${internship.companySize}</p>
                    <p><strong>Work Type:</strong> ${internship.remote}</p>
                    ${internship.description ? `<p><strong>Description:</strong> ${internship.description}</p>` : ''}
                    ${internship.requirements ? `<p><strong>Requirements:</strong> ${internship.requirements}</p>` : ''}
                    ${internship.benefits ? `<p><strong>Benefits:</strong> ${internship.benefits}</p>` : ''}
                    ${internship.applicationDeadline ? `<p><strong>Application Deadline:</strong> ${internship.applicationDeadline}</p>` : ''}
                    ${internship.website ? `<p><strong>Website:</strong> <a href="${internship.website}" target="_blank">${internship.website}</a></p>` : ''}
                    ${internship.contact ? `<p><strong>Contact:</strong> ${internship.contact}</p>` : ''}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// Load sample data for testing
function loadSampleData() {
    showFileStatus('Loading sample data...', 'loading');
    
    // Simulate loading sample data
    setTimeout(() => {
        // Create sample data focused on development roles
        const sampleData = [
            {
                Company: 'Google',
                Position: 'Software Engineering Intern',
                Location: 'Mountain View CA',
                Salary: 8000,
                Duration: '12 weeks',
                Remote: 'Hybrid',
                Industry: 'Technology',
                Company_Size: 'Large',
                Description: 'Work on cutting-edge projects with world-class engineers. Build scalable systems using Python, Java, and Go.',
                Requirements: 'Computer Science major, Python/Java experience',
                Benefits: 'Free meals and transportation',
                Deadline: 'March 15',
                Start_Date: 'June 1',
                Website: 'https://careers.google.com',
                Contact: 'interns@google.com'
            },
            {
                Company: 'Microsoft',
                Position: 'Software Development Intern',
                Location: 'Seattle WA',
                Salary: 7500,
                Duration: '12 weeks',
                Remote: 'Hybrid',
                Industry: 'Technology',
                Company_Size: 'Large',
                Description: 'Develop software solutions using C#, .NET, and Azure. Work on cloud-based applications.',
                Requirements: 'Computer Science major, C#/.NET experience preferred',
                Benefits: 'Health insurance and gym access',
                Deadline: 'March 20',
                Start_Date: 'June 1',
                Website: 'https://careers.microsoft.com',
                Contact: 'dev-interns@microsoft.com'
            },
            {
                Company: 'Meta',
                Position: 'Frontend Development Intern',
                Location: 'Menlo Park CA',
                Salary: 8000,
                Duration: '12 weeks',
                Remote: 'Hybrid',
                Industry: 'Technology',
                Company_Size: 'Large',
                Description: 'Build user interfaces using React, JavaScript, and modern web technologies.',
                Requirements: 'Computer Science major, React/JavaScript experience',
                Benefits: 'Free food and transportation',
                Deadline: 'March 12',
                Start_Date: 'June 1',
                Website: 'https://www.meta.com/careers',
                Contact: 'frontend-interns@meta.com'
            },
            {
                Company: 'Amazon',
                Position: 'Software Development Engineer Intern',
                Location: 'Seattle WA',
                Salary: 7000,
                Duration: '12 weeks',
                Remote: 'Hybrid',
                Industry: 'Technology',
                Company_Size: 'Large',
                Description: 'Build scalable cloud infrastructure using Java, Python, and AWS services.',
                Requirements: 'Computer Science major, Java/Python experience',
                Benefits: 'Amazon Prime and stock options',
                Deadline: 'March 8',
                Start_Date: 'June 1',
                Website: 'https://www.amazon.jobs',
                Contact: 'sde-interns@amazon.com'
            },
            {
                Company: 'Stripe',
                Position: 'Software Engineering Intern',
                Location: 'San Francisco CA',
                Salary: 8000,
                Duration: '12 weeks',
                Remote: 'Hybrid',
                Industry: 'Fintech',
                Company_Size: 'Large',
                Description: 'Develop payment processing infrastructure using Ruby, JavaScript, and modern frameworks.',
                Requirements: 'Computer Science major, web development experience',
                Benefits: 'Stock options and learning budget',
                Deadline: 'March 30',
                Start_Date: 'June 1',
                Website: 'https://stripe.com/jobs',
                Contact: 'eng-interns@stripe.com'
            }
        ];
        
        internshipData = processInternshipData(sampleData);
        document.getElementById('preferences-section').classList.remove('hidden');
        showFileStatus(`✅ Successfully loaded ${internshipData.length} sample internships!`, 'success');
    }, 1000);
}

// Test file processing functionality
function testFileProcessing() {
    showFileStatus('Testing file processing...', 'loading');
    
    // Create a test CSV content
    const testCSV = `Company,Position,Location,Salary,Duration,Remote,Industry,Company_Size,Description,Requirements,Benefits,Deadline,Start_Date,Website,Contact
Test Company,Test Position,Test Location,5000,12 weeks,Hybrid,Technology,Medium,Test description,Test requirements,Test benefits,Test deadline,Test start,Test website,Test contact`;
    
    try {
        const jsonData = parseCSV(testCSV);
        internshipData = processInternshipData(jsonData);
        document.getElementById('preferences-section').classList.remove('hidden');
        showFileStatus(`✅ Test successful! Processed ${internshipData.length} internships.`, 'success');
    } catch (error) {
        showFileStatus(`❌ Test failed: ${error.message}`, 'error');
    }
}

// Include XLSX library for Excel processing
const script = document.createElement('script');
script.src = 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js';
document.head.appendChild(script);
