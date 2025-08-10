<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employer Dashboard | Uni2Work+</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="logo">Uni2Work<span>+</span></a>
            <ul class="nav-links">
                <li><a href="employer-dashboard.html" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="#"><i class="fas fa-briefcase"></i> Jobs</a></li>
                <li><a href="#"><i class="fas fa-users"></i> Candidates</a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li class="dropdown">
                    <a href="#" class="user-menu">
                        <img src="{{ asset('myprojectPic/TechSolutions HR.webp') }}" alt="User profile" class="profile-pic">
                        <span>TechSolutions HR</span>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#"><i class="fas fa-building"></i> Company Profile</a></li>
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

    <!-- Employer Dashboard Content -->
    <div class="employer-dashboard-container">
        <!-- Sidebar -->
        <aside class="employer-sidebar">
            <div class="company-card">
                <div class="company-logo">
                    <img src="{{ asset('myprojectPic/TechSolutionsInc..jpg') }}" alt="Company logo">
                </div>
                <div class="company-info">
                    <h3>TechSolutions Inc.</h3>
                    <p>Technology • 150 Employees</p>
                    <p>Beirut, Lebanon</p>
                </div>
                <button class="btn btn-outline btn-block">
                    <i class="fas fa-pencil-alt"></i> Edit Profile
                </button>
            </div>
            
            <nav class="employer-menu">
                <ul>
                    <li class="active">
                        <a href="employer-dashboard.html">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-briefcase"></i> Job Postings
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-users"></i> Candidates
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-envelope"></i> Messages
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-chart-line"></i> Analytics
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-building"></i> Company Profile
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-users-cog"></i> Team Members
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="upgrade-card">
                <h3>Upgrade Your Plan</h3>
                <p>Get access to premium features and more candidate matches</p>
                <button class="btn btn-primary btn-block">
                    <i class="fas fa-rocket"></i> Upgrade Now
                </button>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="employer-main">
            <div class="dashboard-header">
                <h1>Employer Dashboard</h1>
                <p>Welcome back! Here's what's happening with your hiring activities.</p>
                <div class="dashboard-actions">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Post New Job
                    </button>
                    <button class="btn btn-outline">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Active Jobs</h3>
                        <div class="stat-number">5</div>
                        <p>3 technical, 2 non-technical</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3>New Applicants</h3>
                        <div class="stat-number">24</div>
                        <p>This week</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Top Candidates</h3>
                        <div class="stat-number">8</div>
                        <p>80%+ Fit Score</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Interviews</h3>
                        <div class="stat-number">6</div>
                        <p>Scheduled this week</p>
                    </div>
                </div>
            </div>
            
            <!-- Recent Applications -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Applications</h2>
                    <a href="#" class="view-all">View All</a>
                </div>
                
                <div class="applications-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Candidate</th>
                                <th>Job Title</th>
                                <th>Fit Score</th>
                                <th>Status</th>
                                <th>Applied</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="candidate-info">
                                        <img src="{{ asset('myprojectPic/ayaA.jpg') }}" alt="Candidate photo">
                                        <div>
                                            <h4>Fatima Alsayed</h4>
                                            <p>Computer Science Graduate</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Frontend Developer</td>
                                <td>
                                    <div class="fit-score high">85%</div>
                                </td>
                                <td>
                                    <span class="status-badge interview">Interview</span>
                                </td>
                                <td>2 days ago</td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                    <button class="btn-icon"><i class="fas fa-download"></i></button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <div class="candidate-info">
                                        <img src="{{ asset('myprojectPic/AliJad.jpg') }}" alt="Candidate photo">
                                        <div>
                                            <h4>Ali Jad</h4>
                                            <p>UI/UX Designer</p>
                                        </div>
                                    </div>
                                </td>
                                <td>UI Designer</td>
                                <td>
                                    <div class="fit-score medium">72%</div>
                                </td>
                                <td>
                                    <span class="status-badge review">Review</span>
                                </td>
                                <td>5 days ago</td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                    <button class="btn-icon"><i class="fas fa-download"></i></button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <div class="candidate-info">
                                        <img src="{{ asset('myprojectPic/fahed.avif') }}" alt="Candidate photo">
                                        <div>
                                            <h4>Hassan Bazzi</h4>
                                            <p>Data Science Student</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Data Analyst</td>
                                <td>
                                    <div class="fit-score high">88%</div>
                                </td>
                                <td>
                                    <span class="status-badge new">New</span>
                                </td>
                                <td>1 day ago</td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                    <button class="btn-icon"><i class="fas fa-download"></i></button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <div class="candidate-info">
                                        <img src="{{ asset('myprojectPic/mohammad.jpg') }}" alt="Candidate photo">
                                        <div>
                                            <h4>Mohammad Amhaz</h4>
                                            <p>Full Stack Developer</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Backend Developer</td>
                                <td>
                                    <div class="fit-score low">65%</div>
                                </td>
                                <td>
                                    <span class="status-badge rejected">Rejected</span>
                                </td>
                                <td>1 week ago</td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                    <button class="btn-icon"><i class="fas fa-download"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            
            <!-- Active Job Postings -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Active Job Postings</h2>
                    <a href="#" class="view-all">View All</a>
                </div>
                
                <div class="jobs-grid">
                    <div class="job-posting-card">
                        <div class="job-header">
                            <h3>Frontend Developer (React)</h3>
                            <p>Posted: April 10, 2023</p>
                        </div>
                        <div class="job-stats">
                            <div class="stat">
                                <span class="stat-number">42</span>
                                <span class="stat-label">Applicants</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number">8</span>
                                <span class="stat-label">Interviews</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number">2</span>
                                <span class="stat-label">Hires</span>
                            </div>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline btn-sm">View Applicants</button>
                            <button class="btn btn-text btn-sm">Edit Posting</button>
                        </div>
                    </div>
                    
                    <div class="job-posting-card">
                        <div class="job-header">
                            <h3>UI/UX Designer</h3>
                            <p>Posted: April 5, 2023</p>
                        </div>
                        <div class="job-stats">
                            <div class="stat">
                                <span class="stat-number">28</span>
                                <span class="stat-label">Applicants</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number">5</span>
                                <span class="stat-label">Interviews</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number">0</span>
                                <span class="stat-label">Hires</span>
                            </div>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline btn-sm">View Applicants</button>
                            <button class="btn btn-text btn-sm">Edit Posting</button>
                        </div>
                    </div>
                    
                    <div class="job-posting-card">
                        <div class="job-header">
                            <h3>Data Analyst</h3>
                            <p>Posted: March 28, 2023</p>
                        </div>
                        <div class="job-stats">
                            <div class="stat">
                                <span class="stat-number">35</span>
                                <span class="stat-label">Applicants</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number">6</span>
                                <span class="stat-label">Interviews</span>
                            </div>
                            <div class="stat">
                                <span class="stat-number">1</span>
                                <span class="stat-label">Hires</span>
                            </div>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline btn-sm">View Applicants</button>
                            <button class="btn btn-text btn-sm">Edit Posting</button>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Hiring Analytics -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Hiring Analytics</h2>
                    <div class="timeframe-selector">
                        <button class="btn btn-outline btn-sm active">1M</button>
                        <button class="btn btn-outline btn-sm">3M</button>
                        <button class="btn btn-outline btn-sm">6M</button>
                        <button class="btn btn-outline btn-sm">1Y</button>
                    </div>
                </div>
                
                <div class="analytics-grid">
                    <div class="analytics-card">
                        <h3>Applications Over Time</h3>
                        <div class="chart-container">
                            <img src="{{ asset('myprojectPic/ApplicationsOverTime.png') }}" alt="Applications chart">
                        </div>
                    </div>
                    
                    <div class="analytics-card">
                        <h3>Candidate Sources</h3>
                        <div class="chart-container">
                            <img src="{{ asset('myprojectPic/CandidateSources.jpg') }}" alt="Sources chart">
                        </div>
                    </div>
                    
                    <div class="analytics-card">
                        <h3>Hiring Funnel</h3>
                        <div class="funnel-container">
                            <img src="{{ asset('myprojectPic/Recruitment-funnel.jpg') }}" alt="Hiring funnel">
                        </div>
                    </div>
                    
                    <div class="analytics-card">
                        <h3>Top Universities</h3>
                        <div class="universities-list">
                            <div class="university-item">
                                <span class="university-name">American University of Beirut</span>
                                <span class="university-count">12 candidates</span>
                            </div>
                            <div class="university-item">
                                <span class="university-name">Lebanese American University</span>
                                <span class="university-count">8 candidates</span>
                            </div>
                            <div class="university-item">
                                <span class="university-name">University of Balamand</span>
                                <span class="university-count">5 candidates</span>
                            </div>
                            <div class="university-item">
                                <span class="university-name">Beirut Arab University</span>
                                <span class="university-count">3 candidates</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Quick Actions -->
            <section class="dashboard-section">
                <h2>Quick Actions</h2>
                <div class="quick-actions">
                    <button class="action-card">
                        <i class="fas fa-plus"></i>
                        <span>Post New Job</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-search"></i>
                        <span>Search Candidates</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-file-alt"></i>
                        <span>Create Report</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-bell"></i>
                        <span>Manage Alerts</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-users"></i>
                        <span>Invite Team Member</span>
                    </button>
                </div>
            </section>
        </main>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>