<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Uni2Work+</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="logo">Uni2Work<span>+</span></a>
            <ul class="nav-links">
                <li><a href="student-dashboard.html" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="profile-builder.html"><i class="fas fa-user-edit"></i> Profile</a></li>
                <li><a href="job-listings.html"><i class="fas fa-briefcase"></i> Jobs</a></li>
                <li><a href="career-roadmap.html"><i class="fas fa-road"></i> Roadmap</a></li>
                <li><a href="course-recommendations.html"><i class="fas fa-graduation-cap"></i> Courses</a></li>
                <li class="dropdown">
                    <a href="#" class="user-menu">
                        <img src="{{ asset('myprojectPic/FatimaImage.jpg') }}" alt="User profile" class="profile-pic">
                        <span>Fatima Als.</span>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                        <li><a href="#"><i class="fas fa-question-circle"></i> Help</a></li>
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

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="dashboard-sidebar">
            <div class="sidebar-header">
                <div class="user-profile">
                    <img src="{{ asset('myprojectPic/FatimaImage.jpg') }}" alt="User profile" class="profile-pic-lg">
                    <h3>Fatima Alsayed</h3>
                    <p>Computer Science Graduate</p>
                    <div class="profile-completion">
                        <div class="progress-bar">
                            <div class="progress" style="width: 75%"></div>
                        </div>
                        <span>75% profile complete</span>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="active">
                        <a href="student-dashboard.html">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="profile-builder.html">
                            <i class="fas fa-user-edit"></i> Profile Builder
                        </a>
                    </li>
                    <li>
                        <a href="job-listings.html">
                            <i class="fas fa-briefcase"></i> Job Listings
                        </a>
                    </li>
                    <li>
                        <a href="application-tracker.html">
                            <i class="fas fa-clipboard-list"></i> Application Tracker
                        </a>
                    </li>
                    <li>
                        <a href="career-roadmap.html">
                            <i class="fas fa-road"></i> Career Roadmap
                        </a>
                    </li>
                    <li>
                        <a href="course-recommendations.html">
                            <i class="fas fa-graduation-cap"></i> Course Recommendations
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-comments"></i> Interview Prep
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-bell"></i> Notifications
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="dashboard-header">
                <h1>Welcome Back, Fatima!</h1>
                <p>Here's what's happening with your career journey today</p>
                <div class="dashboard-actions">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> New Application
                    </button>
                    <button class="btn btn-outline">
                        <i class="fas fa-sync-alt"></i> Refresh Matches
                    </button>
                </div>
            </div>
            
            <!-- Dashboard Stats -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Job Fit Score</h3>
                        <div class="fit-score">
                            <div class="circular-progress" data-progress="72">
                                <span>72%</span>
                            </div>
                            <p>Up 5% from last week</p>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Job Matches</h3>
                        <div class="stat-number">14</div>
                        <p>New opportunities this week</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Applications</h3>
                        <div class="stat-number">8</div>
                        <p>Active applications</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Courses</h3>
                        <div class="stat-number">3</div>
                        <p>In progress</p>
                    </div>
                </div>
            </div>
            
            <!-- Dashboard Sections -->
            <div class="dashboard-sections">
                <!-- Recommended Jobs -->
                <section class="dashboard-section">
                    <div class="section-header">
                        <h2>Recommended Jobs</h2>
                        <a href="job-listings.html" class="view-all">View All</a>
                    </div>
                    <div class="jobs-grid">
                        <div class="job-card">
                            <div class="job-header">
                                <img src="{{ asset('myprojectPic/Frontend Developer.jpg') }}" alt="Company logo" class="company-logo">
                                <div class="job-title">
                                    <h3>Frontend Developer</h3>
                                    <p>TechSolutions Inc. • Beirut</p>
                                </div>
                                <div class="job-fit">
                                    <div class="fit-badge high-fit">85% Fit</div>
                                </div>
                            </div>
                            <div class="job-details">
                                <p>We're looking for a junior frontend developer with React experience to join our growing team...</p>
                                <div class="job-skills">
                                    <span class="skill-tag">React</span>
                                    <span class="skill-tag">JavaScript</span>
                                    <span class="skill-tag">CSS</span>
                                </div>
                            </div>
                            <div class="job-footer">
                                <span class="job-type">Full-time</span>
                                <span class="job-salary">$1,800 - $2,200/month</span>
                                <div class="job-actions">
                                    <button class="btn btn-outline btn-sm">Save</button>
                                    <button class="btn btn-primary btn-sm">Apply</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="job-card">
                            <div class="job-header">
                                <img src="{{ asset('myprojectPic/UI.jpg') }}" alt="Company logo" class="company-logo">
                                <div class="job-title">
                                    <h3>UI/UX Designer</h3>
                                    <p>DesignWorks • Remote</p>
                                </div>
                                <div class="job-fit">
                                    <div class="fit-badge medium-fit">72% Fit</div>
                                </div>
                            </div>
                            <div class="job-details">
                                <p>Join our design team to create beautiful, user-friendly interfaces for global clients...</p>
                                <div class="job-skills">
                                    <span class="skill-tag">Figma</span>
                                    <span class="skill-tag">UI Design</span>
                                    <span class="skill-tag">Prototyping</span>
                                </div>
                            </div>
                            <div class="job-footer">
                                <span class="job-type">Contract</span>
                                <span class="job-salary">$25 - $35/hour</span>
                                <div class="job-actions">
                                    <button class="btn btn-outline btn-sm">Save</button>
                                    <button class="btn btn-primary btn-sm">Apply</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="job-card">
                            <div class="job-header">
                                <img src="{{ asset('myprojectPic/Junior Data Analyst.jpg') }}" alt="Company logo" class="company-logo">
                                <div class="job-title">
                                    <h3>Junior Data Analyst</h3>
                                    <p>AnalyticsPro • Beirut</p>
                                </div>
                                <div class="job-fit">
                                    <div class="fit-badge medium-fit">68% Fit</div>
                                </div>
                            </div>
                            <div class="job-details">
                                <p>Entry-level position for recent graduates interested in data science and business intelligence...</p>
                                <div class="job-skills">
                                    <span class="skill-tag">Python</span>
                                    <span class="skill-tag">SQL</span>
                                    <span class="skill-tag">Excel</span>
                                </div>
                            </div>
                            <div class="job-footer">
                                <span class="job-type">Full-time</span>
                                <span class="job-salary">$1,500 - $1,800/month</span>
                                <div class="job-actions">
                                    <button class="btn btn-outline btn-sm">Save</button>
                                    <button class="btn btn-primary btn-sm">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Roadmap Progress -->
                <section class="dashboard-section">
                    <div class="section-header">
                        <h2>Your Career Roadmap</h2>
                        <a href="career-roadmap.html" class="view-all">View Full Roadmap</a>
                    </div>
                    <div class="roadmap-progress">
                        <div class="roadmap-steps">
                            <div class="roadmap-step completed">
                                <div class="step-marker">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="step-content">
                                    <h3>Profile Completion</h3>
                                    <p>Completed your profile and skills assessment</p>
                                </div>
                            </div>
                            
                            <div class="roadmap-step completed">
                                <div class="step-marker">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="step-content">
                                    <h3>Initial Job Fit Analysis</h3>
                                    <p>Received your first Job Fit Score (65%)</p>
                                </div>
                            </div>
                            
                            <div class="roadmap-step active">
                                <div class="step-marker">
                                    <span>3</span>
                                </div>
                                <div class="step-content">
                                    <h3>Skill Development</h3>
                                    <p>Complete 3 recommended courses to improve your score</p>
                                    <div class="step-progress">
                                        <div class="progress-bar">
                                            <div class="progress" style="width: 66%"></div>
                                        </div>
                                        <span>2 of 3 completed</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="roadmap-step">
                                <div class="step-marker">
                                    <span>4</span>
                                </div>
                                <div class="step-content">
                                    <h3>Portfolio Projects</h3>
                                    <p>Build 2 real-world projects for your portfolio</p>
                                </div>
                            </div>
                            
                            <div class="roadmap-step">
                                <div class="step-marker">
                                    <span>5</span>
                                </div>
                                <div class="step-content">
                                    <h3>Job Applications</h3>
                                    <p>Apply to 10+ matched positions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Course Recommendations -->
                <section class="dashboard-section">
                    <div class="section-header">
                        <h2>Recommended Courses</h2>
                        <a href="course-recommendations.html" class="view-all">View All</a>
                    </div>
                    <div class="courses-grid">
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ asset('myprojectPic/React Patterns.jpg') }}" alt="Course thumbnail">
                                <div class="course-progress">
                                    <div class="progress-bar">
                                        <div class="progress" style="width: 75%"></div>
                                    </div>
                                    <span>75% complete</span>
                                </div>
                            </div>
                            <div class="course-content">
                                <h3>Advanced React Patterns</h3>
                                <p class="course-provider">Udemy • 12 hours</p>
                                <p class="course-description">Master advanced React concepts like hooks, context API, and performance optimization.</p>
                                <div class="course-impact">
                                    <span class="impact-badge">+8% Job Fit</span>
                                </div>
                                <button class="btn btn-primary btn-block">Continue</button>
                            </div>
                        </div>
                        
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ asset('myprojectPic/UFundamentals.jpg') }}" alt="Course thumbnail">
                                <div class="course-progress">
                                    <div class="progress-bar">
                                        <div class="progress" style="width: 30%"></div>
                                    </div>
                                    <span>30% complete</span>
                                </div>
                            </div>
                            <div class="course-content">
                                <h3>UI/UX Fundamentals</h3>
                                <p class="course-provider">Coursera • 8 hours</p>
                                <p class="course-description">Learn the basics of user interface design and user experience principles.</p>
                                <div class="course-impact">
                                    <span class="impact-badge">+5% Job Fit</span>
                                </div>
                                <button class="btn btn-primary btn-block">Continue</button>
                            </div>
                        </div>
                        
                        <div class="course-card">
                            <div class="course-image">
                                <img src="{{ asset('myprojectPic/Python.jpg') }}" alt="Course thumbnail">
                                <div class="course-progress">
                                    <div class="progress-bar">
                                        <div class="progress" style="width: 0%"></div>
                                    </div>
                                    <span>Not started</span>
                                </div>
                            </div>
                            <div class="course-content">
                                <h3>Python for Data Analysis</h3>
                                <p class="course-provider">edX • 10 hours</p>
                                <p class="course-description">Essential Python skills for data manipulation and analysis with Pandas.</p>
                                <div class="course-impact">
                                    <span class="impact-badge">+6% Job Fit</span>
                                </div>
                                <button class="btn btn-outline btn-block">Start Course</button>
                            </div>
                        </div>
                    </div>
                </section>
                
                <!-- Application Tracker -->
                <section class="dashboard-section">
                    <div class="section-header">
                        <h2>Application Tracker</h2>
                        <a href="application-tracker.html" class="view-all">View All</a>
                    </div>
                    <div class="applications-tracker">
                        <div class="tracker-header">
                            <div class="tracker-stats">
                                <div class="stat">
                                    <span class="stat-number">3</span>
                                    <span class="stat-label">Applied</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-number">1</span>
                                    <span class="stat-label">Interview</span>
                                </div>
                                <div class="stat">
                                    <span class="stat-number">0</span>
                                    <span class="stat-label">Offers</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="applications-list">
                            <div class="application-item">
                                <div class="application-info">
                                    <h3>Frontend Developer</h3>
                                    <p>TechSolutions Inc. • Applied 5 days ago</p>
                                </div>
                                <div class="application-status">
                                    <span class="status-badge under-review">Under Review</span>
                                </div>
                            </div>
                            
                            <div class="application-item">
                                <div class="application-info">
                                    <h3>UI/UX Designer</h3>
                                    <p>CreativeMinds • Applied 2 weeks ago</p>
                                </div>
                                <div class="application-status">
                                    <span class="status-badge interview">Interview Scheduled</span>
                                </div>
                            </div>
                            
                            <div class="application-item">
                                <div class="application-info">
                                    <h3>Junior Web Developer</h3>
                                    <p>DigitalAgency • Applied 1 week ago</p>
                                </div>
                                <div class="application-status">
                                    <span class="status-badge rejected">Rejected</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>