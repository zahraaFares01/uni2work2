<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Recommendations | Uni2Work+</title>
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
                <li><a href="course-recommendations.html" class="active"><i class="fas fa-graduation-cap"></i> Courses</a></li>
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

    <!-- Course Recommendations Content -->
    <div class="courses-container">
        <div class="courses-header">
            <div class="header-content">
                <h1>Course Recommendations</h1>
                <p>Personalized learning paths to bridge your skill gaps and boost your Job Fit Score</p>
            </div>
            <div class="header-stats">
                <div class="stat-card">
                    <div class="stat-number">3</div>
                    <div class="stat-label">Courses in Progress</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">5</div>
                    <div class="stat-label">Courses Completed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">+22%</div>
                    <div class="stat-label">Job Fit Improvement</div>
                </div>
            </div>
        </div>
        
        <div class="courses-filters">
            <div class="filter-group">
                <label>Filter by:</label>
                <select id="courseFilter">
                    <option value="all">All Courses</option>
                    <option value="recommended">Recommended</option>
                    <option value="in-progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="skill">By Skill</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Sort by:</label>
                <select id="courseSort">
                    <option value="relevance">Relevance</option>
                    <option value="impact" selected>Job Fit Impact</option>
                    <option value="duration">Duration</option>
                    <option value="difficulty">Difficulty</option>
                </select>
            </div>
            
            <div class="filter-group">
                <label>Skill Area:</label>
                <select id="skillAreaFilter">
                    <option value="all">All Skills</option>
                    <option value="technical">Technical</option>
                    <option value="soft">Soft Skills</option>
                    <option value="tools">Tools</option>
                </select>
            </div>
            
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search courses...">
            </div>
        </div>
        
        <div class="courses-content">
            <!-- Skill Gap Analysis -->
            <section class="courses">