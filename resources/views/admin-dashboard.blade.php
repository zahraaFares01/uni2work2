<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Uni2Work+</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="logo">Uni2Work<span>+</span></a>
            <ul class="nav-links">
                <li><a href="admin-dashboard.html" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#"><i class="fas fa-users"></i> Users</a></li>
                <li><a href="#"><i class="fas fa-briefcase"></i> Jobs</a></li>
                <li><a href="#"><i class="fas fa-graduation-cap"></i> Courses</a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i> Analytics</a></li>
                <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                <li class="dropdown">
                    <a href="#" class="user-menu">
                        <img src="{{ asset('myprojectPic/Admin.jpg') }}" alt="User profile" class="profile-pic">
                        <span>Admin</span>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#"><i class="fas fa-user"></i> Profile</a></li>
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

    <!-- Admin Dashboard Content -->
    <div class="admin-dashboard-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="admin-profile">
                <img src="{{ asset('myprojectPic/Admin.jpg') }}" alt="Admin profile" class="profile-pic-lg">
                <h3>Admin User</h3>
                <p>Super Administrator</p>
                <div class="last-login">
                    <i class="fas fa-clock"></i> Last login: Today, 09:42 AM
                </div>
            </div>
            
            <nav class="admin-menu">
                <ul>
                    <li class="active">
                        <a href="admin-dashboard.html">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-users"></i> User Management
                        </a>
                        <ul class="submenu">
                            <li><a href="#">All Users</a></li>
                            <li><a href="#">Students</a></li>
                            <li><a href="#">Employers</a></li>
                            <li><a href="#">Universities</a></li>
                            <li><a href="#">Admins</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-briefcase"></i> Job Management
                        </a>
                        <ul class="submenu">
                            <li><a href="#">All Jobs</a></li>
                            <li><a href="#">Pending Approval</a></li>
                            <li><a href="#">Active Jobs</a></li>
                            <li><a href="#">Expired Jobs</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-graduation-cap"></i> Course Management
                        </a>
                        <ul class="submenu">
                            <li><a href="#">All Courses</a></li>
                            <li><a href="#">Add New Course</a></li>
                            <li><a href="#">Categories</a></li>
                            <li><a href="#">Providers</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-building"></i> University Partners
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-chart-line"></i> Analytics & Reports
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-cog"></i> System Settings
                        </a>
                        <ul class="submenu">
                            <li><a href="#">General</a></li>
                            <li><a href="#">Email Templates</a></li>
                            <li><a href="#">API Settings</a></li>
                            <li><a href="#">Job Fit Algorithm</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="#">
                            <i class="fas fa-tools"></i> Maintenance
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="system-status">
                <h3>System Status</h3>
                <div class="status-item">
                    <span class="status-label">Users Online:</span>
                    <span class="status-value">142</span>
                </div>
                <div class="status-item">
                    <span class="status-label">Server Load:</span>
                    <span class="status-value">32%</span>
                </div>
                <div class="status-item">
                    <span class="status-label">Last Backup:</span>
                    <span class="status-value">Today, 03:00 AM</span>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            <div class="dashboard-header">
                <h1>Admin Dashboard</h1>
                <p>System overview and quick management tools</p>
                <div class="dashboard-actions">
                    <button class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add User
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
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Total Users</h3>
                        <div class="stat-number">5,842</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 12% from last month
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Students</h3>
                        <div class="stat-number">4,215</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 8% from last month
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Employers</h3>
                        <div class="stat-number">1,327</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 5% from last month
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Universities</h3>
                        <div class="stat-number">42</div>
                        <div class="stat-trend neutral">
                            <i class="fas fa-minus"></i> No change
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Active Jobs</h3>
                        <div class="stat-number">1,856</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 15% from last month
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Courses</h3>
                        <div class="stat-number">328</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 7% from last month
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Activity -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Activity</h2>
                    <a href="#" class="view-all">View All</a>
                </div>
                
                <div class="activity-feed">
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>Fatima Alsayed</strong> registered as a new student</p>
                            <span class="activity-time">10 minutes ago</span>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>TechSolutions Inc.</strong> posted a new job: Frontend Developer</p>
                            <span class="activity-time">25 minutes ago</span>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>American University of Beirut</strong> uploaded student data</p>
                            <span class="activity-time">1 hour ago</span>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>Ali Jad</strong> completed "Advanced React" course</p>
                            <span class="activity-time">2 hours ago</span>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>DigitalAgency</strong> hired <strong>Hassan Bazzi</strong> for Frontend Developer position</p>
                            <span class="activity-time">3 hours ago</span>
                        </div>
                    </div>
                    
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="activity-content">
                            <p><strong>Job posting #4582</strong> was reported and is pending review</p>
                            <span class="activity-time">5 hours ago</span>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Quick Stats -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Quick Stats</h2>
                    <div class="timeframe-selector">
                        <button class="btn btn-outline btn-sm active">Today</button>
                        <button class="btn btn-outline btn-sm">Week</button>
                        <button class="btn btn-outline btn-sm">Month</button>
                        <button class="btn btn-outline btn-sm">Year</button>
                    </div>
                </div>
                
                <div class="quick-stats-grid">
                    <div class="stat-card">
                        <h3>New Users</h3>
                        <div class="stat-number">48</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 12% from yesterday
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Job Applications</h3>
                        <div class="stat-number">215</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 8% from yesterday
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>Course Completions</h3>
                        <div class="stat-number">37</div>
                        <div class="stat-trend down">
                            <i class="fas fa-arrow-down"></i> 5% from yesterday
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <h3>New Jobs Posted</h3>
                        <div class="stat-number">28</div>
                        <div class="stat-trend up">
                            <i class="fas fa-arrow-up"></i> 15% from yesterday
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Recent Users -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>Recent Users</h2>
                    <a href="#" class="view-all">View All</a>
                </div>
                
                <div class="users-table">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Type</th>
                                <th>Registration Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img src="{{ asset('myprojectPic/FatimaImage.jpg') }}" alt="User photo">
                                        <div>
                                            <h4>Fatima Alsayed</h4>
                                            <p>Fatima.Alsayed@example.com</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Student</td>
                                <td>Today, 09:15 AM</td>
                                <td>
                                    <span class="status-badge active">Active</span>
                                </td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-edit"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img src="{{ asset('myprojectPic/TechSolutionsHR.png') }}" alt="User photo">
                                        <div>
                                            <h4>TechSolutions HR</h4>
                                            <p>hr@techsolutions.com</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Employer</td>
                                <td>Yesterday, 02:30 PM</td>
                                <td>
                                    <span class="status-badge active">Active</span>
                                </td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-edit"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img src="{{ asset('myprojectPic/AUB.png') }}" alt="User photo">
                                        <div>
                                            <h4>AUB Career Center</h4>
                                            <p>career@aub.edu.lb</p>
                                        </div>
                                    </div>
                                </td>
                                <td>University</td>
                                <td>April 25, 2023</td>
                                <td>
                                    <span class="status-badge active">Active</span>
                                </td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-edit"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img src="{{ asset('myprojectPic/AliJad.jpg') }}" alt="User photo">
                                        <div>
                                            <h4>Ali Jad</h4>
                                            <p>Ali.Jad@example.com</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Student</td>
                                <td>April 24, 2023</td>
                                <td>
                                    <span class="status-badge pending">Pending</span>
                                </td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-edit"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                </td>
                            </tr>
                            
                            <tr>
                                <td>
                                    <div class="user-info">
                                        <img src="{{ asset('myprojectPic/DesignWorksTeam.png') }}" alt="User photo">
                                        <div>
                                            <h4>DesignWorks Team</h4>
                                            <p>jobs@designworks.com</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Employer</td>
                                <td>April 22, 2023</td>
                                <td>
                                    <span class="status-badge suspended">Suspended</span>
                                </td>
                                <td>
                                    <button class="btn-icon"><i class="fas fa-eye"></i></button>
                                    <button class="btn-icon"><i class="fas fa-edit"></i></button>
                                    <button class="btn-icon"><i class="fas fa-envelope"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            
            <!-- System Analytics -->
            <section class="dashboard-section">
                <div class="section-header">
                    <h2>System Analytics</h2>
                    <div class="timeframe-selector">
                        <button class="btn btn-outline btn-sm active">1M</button>
                        <button class="btn btn-outline btn-sm">3M</button>
                        <button class="btn btn-outline btn-sm">6M</button>
                        <button class="btn btn-outline btn-sm">1Y</button>
                    </div>
                </div>
                
                <div class="analytics-grid">
                    <div class="analytics-card large">
                        <h3>User Growth</h3>
                        <div class="chart-container">
                            <img src="{{ asset('myprojectPic/GrowthChart.jpg') }}" alt="User growth chart">
                        </div>
                    </div>
                    
                    <div class="analytics-card">
                        <h3>User Types</h3>
                        <div class="chart-container">
                            <img src="{{ asset('myprojectPic/Usertypeschart.jpg') }}" alt="User types chart">
                        </div>
                    </div>
                    
                    <div class="analytics-card">
                        <h3>Job Postings</h3>
                        <div class="chart-container">
                            <img src="{{ asset('myprojectPic/JobPostingschart.jpg') }}" alt="Job postings chart">
                        </div>
                    </div>
                    
                    <div class="analytics-card">
                        <h3>Course Engagement</h3>
                        <div class="chart-container">
                            <img src="{{ asset('myprojectPic/ob Postings.jpg') }}" alt="Course engagement chart">
                        </div>
                    </div>
                    
                    <div class="analytics-card">
                        <h3>Job Fit Scores</h3>
                        <div class="chart-container">
                            <img src="{{ asset('myprojectPic/JobFitScores.webp') }}" alt="Job fit scores chart">
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Quick Actions -->
            <section class="dashboard-section">
                <h2>Quick Actions</h2>
                <div class="quick-actions">
                    <button class="action-card">
                        <i class="fas fa-user-plus"></i>
                        <span>Add User</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-briefcase"></i>
                        <span>Approve Jobs</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-graduation-cap"></i>
                        <span>Add Course</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-envelope"></i>
                        <span>Send Announcement</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-file-export"></i>
                        <span>Generate Report</span>
                    </button>
                    <button class="action-card">
                        <i class="fas fa-cog"></i>
                        <span>System Settings</span>
                    </button>
                </div>
            </section>
        </main>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>