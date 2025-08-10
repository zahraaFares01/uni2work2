<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Details | Uni2Work+</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="logo">Uni2Work<span>+</span></a>
            <ul class="nav-links">
                <li><a href="student-dashboard.html"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="profile-builder.html"><i class="fas fa-user-edit"></i> Profile</a></li>
                <li><a href="job-listings.html"><i class="fas fa-briefcase"></i> Jobs</a></li>
                <li><a href="career-roadmap.html"><i class="fas fa-road"></i> Roadmap</a></li>
                <li class="dropdown">
                    <a href="#" class="user-menu">
                        <img src="{{ asset('myprojectPic/FatimaImage.jpg') }}" alt="User profile" class="profile-pic">
                        <span>Fatima Als.</span>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                        <li><a href="login.html"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Job Details Content -->
    <div class="job-details-container">
        <!-- Main Job Content -->
        <main class="job-details-main">
            <div class="job-details-header">
                <div class="job-back">
                    <a href="job-listings.html" class="btn btn-text">
                        <i class="fas fa-arrow-left"></i> Back to Jobs
                    </a>
                </div>
                
                <div class="job-title-section">
                    <div class="job-title-left">
                        <img src="{{ asset('myprojectPic/TechSolutions Inclogo.png') }}" alt="Company logo" class="company-logo-lg">
                        <div>
                            <h1>Frontend Developer (React)</h1>
                            <p>TechSolutions Inc. • Beirut • Posted 2 days ago</p>
                            <div class="job-meta-tags">
                                <span class="job-type fulltime">Full-time</span>
                                <span class="job-salary">$1,800 - $2,200/month</span>
                                <span class="job-deadline">Apply by: May 15, 2023</span>
                            </div>
                        </div>
                    </div>
                    <div class="job-title-right">
                        <div class="job-fit">
                            <div class="fit-badge high-fit">85% Fit</div>
                            <button class="btn-icon save-job active">
                                <i class="fas fa-bookmark"></i>
                            </button>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline">Save Job</button>
                            <button class="btn btn-primary" id="applyNowBtn">Apply Now</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="job-details-content">
                <!-- Job Overview -->
                <section class="job-section">
                    <h2>Job Overview</h2>
                    <p>We're looking for a junior frontend developer with React experience to join our growing team at TechSolutions. You'll work on building responsive user interfaces for our enterprise clients, collaborating with designers and backend developers to deliver high-quality web applications.</p>
                    
                    <div class="job-highlights">
                        <div class="highlight-item">
                            <i class="fas fa-briefcase"></i>
                            <div>
                                <h3>Experience Level</h3>
                                <p>Entry Level (0-2 years)</p>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <h3>Location</h3>
                                <p>Beirut (Hybrid: 3 days office/2 days remote)</p>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-graduation-cap"></i>
                            <div>
                                <h3>Education</h3>
                                <p>Bachelor's in Computer Science or related field</p>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-users"></i>
                            <div>
                                <h3>Team Size</h3>
                                <p>5 frontend developers, 2 UX designers</p>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Job Description -->
                <section class="job-section">
                    <h2>Job Description</h2>
                    <p>As a Frontend Developer at TechSolutions, you'll be responsible for developing and implementing user interface components using React.js concepts and workflows such as Redux, Flux, and Webpack. You'll also be responsible for profiling and improving frontend performance and documenting our frontend codebase.</p>
                    
                    <h3>Responsibilities:</h3>
                    <ul class="job-responsibilities">
                        <li>Develop new user-facing features using React.js</li>
                        <li>Build reusable components and front-end libraries for future use</li>
                        <li>Translate designs and wireframes into high-quality code</li>
                        <li>Optimize components for maximum performance across a vast array of web-capable devices and browsers</li>
                        <li>Collaborate with UX/UI designers to implement design systems</li>
                        <li>Work with backend developers to integrate API services</li>
                        <li>Participate in code reviews and team knowledge sharing</li>
                    </ul>
                </section>
                
                <!-- Requirements -->
                <section class="job-section">
                    <h2>Requirements</h2>
                    <h3>Required Skills:</h3>
                    <div class="job-skills">
                        <span class="skill-tag">React</span>
                        <span class="skill-tag">JavaScript</span>
                        <span class="skill-tag">HTML5</span>
                        <span class="skill-tag">CSS3</span>
                        <span class="skill-tag">Redux</span>
                        <span class="skill-tag">Git</span>
                    </div>
                    
                    <h3>Qualifications:</h3>
                    <ul class="job-requirements">
                        <li>Bachelor's degree in Computer Science, Engineering, or related field</li>
                        <li>1+ years of experience with React.js (including personal projects or internships)</li>
                        <li>Strong proficiency in JavaScript, including DOM manipulation and the JavaScript object model</li>
                        <li>Thorough understanding of React.js and its core principles</li>
                        <li>Familiarity with newer specifications of EcmaScript</li>
                        <li>Familiarity with RESTful APIs</li>
                        <li>Knowledge of modern authorization mechanisms, such as JSON Web Token</li>
                        <li>Familiarity with modern front-end build pipelines and tools</li>
                    </ul>
                    
                    <h3>Nice to Have:</h3>
                    <ul class="job-nice-to-have">
                        <li>Experience with TypeScript</li>
                        <li>Familiarity with testing frameworks like Jest or Mocha</li>
                        <li>Knowledge of server-side rendering</li>
                        <li>Experience with GraphQL</li>
                    </ul>
                </section>
                
                <!-- Benefits -->
                <section class="job-section">
                    <h2>Benefits</h2>
                    <div class="job-benefits">
                        <div class="benefit-item">
                            <i class="fas fa-medal"></i>
                            <h3>Competitive Salary</h3>
                            <p>$1,800 - $2,200/month based on experience</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-heartbeat"></i>
                            <h3>Health Insurance</h3>
                            <p>Comprehensive medical coverage</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-graduation-cap"></i>
                            <h3>Learning Budget</h3>
                            <p>$500/year for courses and conferences</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-calendar-alt"></i>
                            <h3>Flexible Hours</h3>
                            <p>Core hours 10am-3pm with flexibility</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-home"></i>
                            <h3>Remote Options</h3>
                            <p>2 days remote per week</p>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-utensils"></i>
                            <h3>Meal Allowance</h3>
                            <p>Daily lunch allowance</p>
                        </div>
                    </div>
                </section>
                
                <!-- Company Info -->
                <section class="job-section">
                    <h2>About TechSolutions Inc.</h2>
                    <div class="company-info">
                        <img src="{{ asset('myprojectPic/TechSolutionsInc..jpg') }}" alt="Company logo" class="company-logo-xl">
                        <div class="company-details">
                            <p>TechSolutions is a leading software development company specializing in enterprise solutions for the financial sector. Founded in 2010, we've grown to a team of 150+ developers, designers, and product specialists serving clients across the Middle East.</p>
                            <div class="company-stats">
                                <div class="stat">
                                    <i class="fas fa-users"></i>
                                    <span>150+ Employees</span>
                                </div>
                                <div class="stat">
                                    <i class="fas fa-globe"></i>
                                    <span>5 Countries</span>
                                </div>
                                <div class="stat">
                                    <i class="fas fa-project-diagram"></i>
                                    <span>20+ Enterprise Clients</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Your Fit -->
                <section class="job-section">
                    <h2>Your Fit for This Role</h2>
                    <div class="fit-analysis">
                        <div class="fit-summary">
                            <div class="fit-score">
                                <div class="circular-progress" data-progress="85">
                                    <span>85%</span>
                                </div>
                                <p>Overall Match</p>
                            </div>
                            <div class="fit-details">
                                <p>Your profile matches most of the requirements for this position. Here's how you compare:</p>
                                <div class="fit-metrics">
                                    <div class="metric">
                                        <div class="metric-label">
                                            <span>Skills Match</span>
                                            <span>90%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress" style="width: 90%"></div>
                                        </div>
                                    </div>
                                    <div class="metric">
                                        <div class="metric-label">
                                            <span>Experience Level</span>
                                            <span>80%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress" style="width: 80%"></div>
                                        </div>
                                    </div>
                                    <div class="metric">
                                        <div class="metric-label">
                                            <span>Education</span>
                                            <span>100%</span>
                                        </div>
                                        <div class="progress-bar">
                                            <div class="progress" style="width: 100%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="fit-recommendations">
                            <h3>Recommendations to Improve Your Fit</h3>
                            <div class="recommendation-item">
                                <div class="recommendation-header">
                                    <i class="fas fa-graduation-cap"></i>
                                    <h4>Complete TypeScript Course</h4>
                                    <span class="impact-badge">+5% Fit</span>
                                </div>
                                <p>This job prefers candidates with TypeScript experience. Completing our recommended course would increase your match.</p>
                                <button class="btn btn-outline btn-sm">View Course</button>
                            </div>
                            
                            <div class="recommendation-item">
                                <div class="recommendation-header">
                                    <i class="fas fa-project-diagram"></i>
                                    <h4>Add a React Project to Portfolio</h4>
                                    <span class="impact-badge">+3% Fit</span>
                                </div>
                                <p>Showcasing an additional React project would demonstrate your practical experience.</p>
                                <button class="btn btn-outline btn-sm">Update Portfolio</button>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Similar Jobs -->
                <section class="job-section">
                    <h2>Similar Jobs You Might Like</h2>
                    <div class="similar-jobs">
                        <div class="similar-job-card">
                            <h3>React Developer</h3>
                            <p>WebCraft • Beirut • 3 days ago</p>
                            <div class="job-meta">
                                <span class="job-type fulltime">Full-time</span>
                                <span class="job-salary">$2,000/month</span>
                            </div>
                            <div class="job-fit">
                                <div class="fit-badge high-fit">82% Fit</div>
                            </div>
                            <a href="#" class="btn btn-text">View Job <i class="fas fa-chevron-right"></i></a>
                        </div>
                        
                        <div class="similar-job-card">
                            <h3>Frontend Engineer</h3>
                            <p>DigitalSolutions • Remote • 1 week ago</p>
                            <div class="job-meta">
                                <span class="job-type contract">Contract</span>
                                <span class="job-salary">$30/hour</span>
                            </div>
                            <div class="job-fit">
                                <div class="fit-badge medium-fit">78% Fit</div>
                            </div>
                            <a href="#" class="btn btn-text">View Job <i class="fas fa-chevron-right"></i></a>
                        </div>
                        
                        <div class="similar-job-card">
                            <h3>Junior Web Developer</h3>
                            <p>TechStart • Beirut • 2 days ago</p>
                            <div class="job-meta">
                                <span class="job-type fulltime">Full-time</span>
                                <span class="job-salary">$1,600/month</span>
                            </div>
                            <div class="job-fit">
                                <div class="fit-badge high-fit">88% Fit</div>
                            </div>
                            <a href="#" class="btn btn-text">View Job <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </section>
            </div>
        </main>
        
        <!-- Apply Sidebar -->
        <aside class="job-apply-sidebar">
            <div class="apply-card">
                <h3>Apply for This Position</h3>
                <p>Complete your application for Frontend Developer at TechSolutions Inc.</p>
                
                <div class="application-steps">
                    <div class="step active">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Basic Information</h4>
                            <p>Confirm your contact details</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Resume & Documents</h4>
                            <p>Upload your resume and portfolio</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Questions</h4>
                            <p>Answer employer's questions</p>
                        </div>
                    </div>
                    
                    <div class="step">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <h4>Review & Submit</h4>
                            <p>Final check before applying</p>
                        </div>
                    </div>
                </div>
                
                <form class="application-form">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" value="Fatima Alsayed" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="Fatima.Alsayed@example.com" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="tel" value="+961 71 123 456">
                    </div>
                    
                    <div class="form-group">
                        <label>Location</label>
                        <select>
                            <option>Beirut, Lebanon</option>
                            <option>Other Location</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline">Cancel</button>
                        <button type="button" class="btn btn-primary">Next Step</button>
                    </div>
                </form>
            </div>
            
            <div class="application-tips">
                <h3>Application Tips</h3>
                <div class="tip">
                    <i class="fas fa-check-circle"></i>
                    <p>Highlight your React experience in your resume</p>
                </div>
                <div class="tip">
                    <i class="fas fa-check-circle"></i>
                    <p>Include links to GitHub or portfolio projects</p>
                </div>
                <div class="tip">
                    <i class="fas fa-check-circle"></i>
                    <p>Mention any relevant coursework or certifications</p>
                </div>
                <div class="tip">
                    <i class="fas fa-check-circle"></i>
                    <p>Customize your cover letter for this position</p>
                </div>
            </div>
        </aside>
    </div>

    <!-- Application Modal -->
    <div class="modal" id="applicationModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Apply for Frontend Developer</h2>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="application-progress">
                    <div class="progress-step active">1</div>
                    <div class="progress-step">2</div>
                    <div class="progress-step">3</div>
                    <div class="progress-step">4</div>
                </div>
                
                <form id="jobApplicationForm">
                    <!-- Step 1 -->
                    <div class="application-step active" data-step="1">
                        <h3>Contact Information</h3>
                        <div class="form-group">
                            <label for="applicantName">Full Name</label>
                            <input type="text" id="applicantName" name="applicantName" value="Fatima Alsayed" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="applicantEmail">Email</label>
                                <input type="email" id="applicantEmail" name="applicantEmail" value="Fatima.Alsayed@example.com" required>
                            </div>
                            <div class="form-group">
                                <label for="applicantPhone">Phone</label>
                                <input type="tel" id="applicantPhone" name="applicantPhone" value="+961 71 123 456" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="applicantLocation">Current Location</label>
                            <select id="applicantLocation" name="applicantLocation" required>
                                <option value="beirut" selected>Beirut, Lebanon</option>
                                <option value="other-lebanon">Other Location in Lebanon</option>
                                <option value="international">Outside Lebanon</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="application-step" data-step="2">
                        <h3>Resume & Documents</h3>
                        <div class="form-group">
                            <label>Resume</label>
                            <div class="file-upload">
                                <input type="file" id="resumeUpload" accept=".pdf,.doc,.docx">
                                <label for="resumeUpload" class="btn btn-outline">
                                    <i class="fas fa-upload"></i> Upload Resume
                                </label>
                                <span class="file-name">No file selected</span>
                            </div>
                            <p class="hint">PDF, DOC or DOCX, max 5MB</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Cover Letter</label>
                            <div class="file-upload">
                                <input type="file" id="coverLetterUpload" accept=".pdf,.doc,.docx">
                                <label for="coverLetterUpload" class="btn btn-outline">
                                    <i class="fas fa-upload"></i> Upload Cover Letter
                                </label>
                                <span class="file-name">No file selected</span>
                            </div>
                            <p class="hint">Optional - PDF, DOC or DOCX, max 5MB</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Portfolio or Website</label>
                            <input type="url" placeholder="https://yourportfolio.com">
                        </div>
                        
                        <div class="form-group">
                            <label>GitHub Profile</label>
                            <input type="url" placeholder="https://github.com/username">
                        </div>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="application-step" data-step="3">
                        <h3>Additional Questions</h3>
                        <div class="form-group">
                            <label for="yearsExperience">Years of React Experience</label>
                            <select id="yearsExperience" name="yearsExperience" required>
                                <option value="" disabled selected>Select</option>
                                <option value="0">Less than 1 year</option>
                                <option value="1" selected>1-2 years</option>
                                <option value="2">2-3 years</option>
                                <option value="3">3+ years</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="projectExample">Describe a React project you've worked on</label>
                            <textarea id="projectExample" name="projectExample" rows="4" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="availability">When can you start?</label>
                            <select id="availability" name="availability" required>
                                <option value="" disabled selected>Select</option>
                                <option value="immediately">Immediately</option>
                                <option value="1month">Within 1 month</option>
                                <option value="2months">Within 2 months</option>
                                <option value="3months">3+ months</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Step 4 -->
                    <div class="application-step" data-step="4">
                        <h3>Review Your Application</h3>
                        <div class="application-review">
                            <div class="review-section">
                                <h4>Contact Information</h4>
                                <div class="review-item">
                                    <span class="review-label">Name:</span>
                                    <span class="review-value">Fatima Alsayed</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Email:</span>
                                    <span class="review-value">Fatima.Alsayed@example.com</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Phone:</span>
                                    <span class="review-value">+961 71 123 456</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Location:</span>
                                    <span class="review-value">Beirut, Lebanon</span>
                                </div>
                            </div>
                            
                            <div class="review-section">
                                <h4>Documents</h4>
                                <div class="review-item">
                                    <span class="review-label">Resume:</span>
                                    <span class="review-value">Fatima_Alsayed_resume.pdf</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Cover Letter:</span>
                                    <span class="review-value">Not provided</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Portfolio:</span>
                                    <span class="review-value">FatimaAlsayed.dev</span>
                                </div>
                            </div>
                            
                            <div class="review-section">
                                <h4>Answers</h4>
                                <div class="review-item">
                                    <span class="review-label">React Experience:</span>
                                    <span class="review-value">1-2 years</span>
                                </div>
                                <div class="review-item">
                                    <span class="review-label">Project Example:</span>
                                    <span class="review-value">E-commerce dashboard with React and Redux...</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group terms-group">
                            <label class="checkbox-label">
                                <input type="checkbox" required>
                                <span>I confirm that the information provided is accurate</span>
                            </label>
                        </div>
                    </div>
                    
                    <div class="application-navigation">
                        <button type="button" class="btn btn-outline" id="prevStepBtn" disabled>Previous</button>
                        <button type="button" class="btn btn-primary" id="nextStepBtn">Next Step</button>
                        <button type="submit" class="btn btn-success" id="submitApplicationBtn" style="display: none;">Submit Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>