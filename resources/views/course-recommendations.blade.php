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
            <section class="courses-section">
                <h2>Your Skill Gap Analysis</h2>
                <div class="skill-gap-analysis">
                    <div class="gap-chart">
                        <img src="{{ asset('myprojectPic/Skillradar.jpg') }}" alt="Skill gap radar chart">
                    </div>
                    <div class="gap-details">
                        <div class="gap-item high-priority">
                            <h3>TypeScript</h3>
                            <p>Required by 65% of your target jobs</p>
                            <div class="gap-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 30%"></div>
                                </div>
                                <span>Your skill level: 30%</span>
                            </div>
                            <button class="btn btn-outline btn-sm">View Courses</button>
                        </div>
                        
                        <div class="gap-item medium-priority">
                            <h3>UX Design Principles</h3>
                            <p>Required by 45% of your target jobs</p>
                            <div class="gap-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 65%"></div>
                                </div>
                                <span>Your skill level: 65%</span>
                            </div>
                            <button class="btn btn-outline btn-sm">View Courses</button>
                        </div>
                        
                        <div class="gap-item low-priority">
                            <h3>Testing (Jest)</h3>
                            <p>Required by 30% of your target jobs</p>
                            <div class="gap-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 20%"></div>
                                </div>
                                <span>Your skill level: 20%</span>
                            </div>
                            <button class="btn btn-outline btn-sm">View Courses</button>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Recommended Courses -->
            <section class="courses-section">
                <div class="section-header">
                    <h2>Recommended For You</h2>
                    <p>Courses selected based on your skill gaps and career goals</p>
                </div>
                
                <div class="courses-grid">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/TypeScriptFundamentals.png') }}" alt="Course thumbnail">
                            <div class="course-badge">Highest Impact</div>
                        </div>
                        <div class="course-content">
                            <div class="course-header">
                                <h3>TypeScript Fundamentals</h3>
                                <div class="course-impact">
                                    <span class="impact-badge">+8% Job Fit</span>
                                </div>
                            </div>
                            <p class="course-provider">Frontend Masters • 12 hours</p>
                            <p class="course-description">Master TypeScript from scratch and learn how to apply it to your React projects for better code quality and maintainability.</p>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-star"></i> 4.8/5</span>
                                <span class="meta-item"><i class="fas fa-users"></i> 5,200+ students</span>
                                <span class="meta-item"><i class="fas fa-certificate"></i> Certificate</span>
                            </div>
                            <div class="course-skills">
                                <span class="skill-tag">TypeScript</span>
                                <span class="skill-tag">React</span>
                                <span class="skill-tag">JavaScript</span>
                            </div>
                            <button class="btn btn-primary btn-block">Start Course</button>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/Design for Developers.jpg') }}" alt="Course thumbnail">
                            <div class="course-badge">In Progress</div>
                        </div>
                        <div class="course-content">
                            <div class="course-header">
                                <h3>UI/UX Design for Developers</h3>
                                <div class="course-impact">
                                    <span class="impact-badge">+6% Job Fit</span>
                                </div>
                            </div>
                            <p class="course-provider">Udemy • 8 hours</p>
                            <p class="course-description">Learn essential UI/UX principles to create better interfaces and collaborate more effectively with designers.</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 65%"></div>
                                </div>
                                <span>65% complete</span>
                            </div>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-star"></i> 4.6/5</span>
                                <span class="meta-item"><i class="fas fa-users"></i> 3,700+ students</span>
                                <span class="meta-item"><i class="fas fa-certificate"></i> Certificate</span>
                            </div>
                            <div class="course-skills">
                                <span class="skill-tag">UI Design</span>
                                <span class="skill-tag">UX Principles</span>
                                <span class="skill-tag">Figma</span>
                            </div>
                            <button class="btn btn-primary btn-block">Continue</button>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/ReactJest.png') }}" alt="Course thumbnail">
                        </div>
                        <div class="course-content">
                            <div class="course-header">
                                <h3>React Testing with Jest</h3>
                                <div class="course-impact">
                                    <span class="impact-badge">+5% Job Fit</span>
                                </div>
                            </div>
                            <p class="course-provider">Pluralsight • 6 hours</p>
                            <p class="course-description">Learn how to write unit and integration tests for your React applications using Jest and React Testing Library.</p>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-star"></i> 4.7/5</span>
                                <span class="meta-item"><i class="fas fa-users"></i> 2,100+ students</span>
                                <span class="meta-item"><i class="fas fa-certificate"></i> Certificate</span>
                            </div>
                            <div class="course-skills">
                                <span class="skill-tag">Jest</span>
                                <span class="skill-tag">Testing</span>
                                <span class="skill-tag">React</span>
                            </div>
                            <button class="btn btn-outline btn-block">View Details</button>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- In Progress Courses -->
            <section class="courses-section">
                <div class="section-header">
                    <h2>Your Active Courses</h2>
                    <p>Continue learning to complete your skill development</p>
                </div>
                
                <div class="courses-grid">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/Developers.jpg') }}" alt="Course thumbnail">
                            <div class="course-progress-indicator">
                                <div class="circular-progress-sm" data-progress="65">
                                    <span>65%</span>
                                </div>
                            </div>
                        </div>
                        <div class="course-content">
                            <h3>UI/UX Design for Developers</h3>
                            <p class="course-provider">Udemy • 8 hours</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 65%"></div>
                                </div>
                                <span>5.2 of 8 hours completed</span>
                            </div>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-calendar"></i> Last active: 3 days ago</span>
                                <span class="meta-item"><i class="fas fa-flag"></i> Module 4 of 6</span>
                            </div>
                            <button class="btn btn-primary btn-block">Continue</button>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/AdvancedReactPatterns.png') }}" alt="Course thumbnail">
                            <div class="course-progress-indicator">
                                <div class="circular-progress-sm" data-progress="30">
                                    <span>30%</span>
                                </div>
                            </div>
                        </div>
                        <div class="course-content">
                            <h3>Advanced React Patterns</h3>
                            <p class="course-provider">Frontend Masters • 10 hours</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 30%"></div>
                                </div>
                                <span>3 of 10 hours completed</span>
                            </div>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-calendar"></i> Last active: 1 week ago</span>
                                <span class="meta-item"><i class="fas fa-flag"></i> Module 2 of 8</span>
                            </div>
                            <button class="btn btn-primary btn-block">Continue</button>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/ProfessionalCommunicationSkills.jpg') }}" alt="Course thumbnail">
                            <div class="course-progress-indicator">
                                <div class="circular-progress-sm" data-progress="15">
                                    <span>15%</span>
                                </div>
                            </div>
                        </div>
                        <div class="course-content">
                            <h3>Professional Communication Skills</h3>
                            <p class="course-provider">Coursera • 5 hours</p>
                            <div class="course-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 15%"></div>
                                </div>
                                <span>0.75 of 5 hours completed</span>
                            </div>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-calendar"></i> Last active: 2 days ago</span>
                                <span class="meta-item"><i class="fas fa-flag"></i> Module 1 of 4</span>
                            </div>
                            <button class="btn btn-primary btn-block">Continue</button>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Completed Courses -->
            <section class="courses-section">
                <div class="section-header">
                    <h2>Completed Courses</h2>
                    <p>Your achievements and certificates</p>
                </div>
                
                <div class="courses-grid">
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/ModernReactwithRedux.jpg') }}" alt="Course thumbnail">
                            <div class="course-badge completed">Completed</div>
                        </div>
                        <div class="course-content">
                            <h3>Modern React with Redux</h3>
                            <p class="course-provider">Udemy • 40 hours</p>
                            <div class="course-completion">
                                <span class="completion-date">Completed: March 28, 2023</span>
                                <span class="completion-grade">Grade: 94%</span>
                            </div>
                            <div class="course-impact">
                                <span class="impact-badge">+12% Job Fit</span>
                            </div>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-certificate"></i> Certificate earned</span>
                            </div>
                            <button class="btn btn-outline btn-block">View Certificate</button>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/js.png') }}" alt="Course thumbnail">
                            <div class="course-badge completed">Completed</div>
                        </div>
                        <div class="course-content">
                            <h3>JavaScript: The Advanced Concepts</h3>
                            <p class="course-provider">Udemy • 25 hours</p>
                            <div class="course-completion">
                                <span class="completion-date">Completed: February 15, 2023</span>
                                <span class="completion-grade">Grade: 89%</span>
                            </div>
                            <div class="course-impact">
                                <span class="impact-badge">+8% Job Fit</span>
                            </div>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-certificate"></i> Certificate earned</span>
                            </div>
                            <button class="btn btn-outline btn-block">View Certificate</button>
                        </div>
                    </div>
                    
                    <div class="course-card">
                        <div class="course-image">
                            <img src="{{ asset('myprojectPic/Git&GitHubMasterclass.jpg') }}" alt="Course thumbnail">
                            <div class="course-badge completed">Completed</div>
                        </div>
                        <div class="course-content">
                            <h3>Git & GitHub Masterclass</h3>
                            <p class="course-provider">Udemy • 6 hours</p>
                            <div class="course-completion">
                                <span class="completion-date">Completed: January 20, 2023</span>
                                <span class="completion-grade">Grade: 92%</span>
                            </div>
                            <div class="course-impact">
                                <span class="impact-badge">+4% Job Fit</span>
                            </div>
                            <div class="course-meta">
                                <span class="meta-item"><i class="fas fa-certificate"></i> Certificate earned</span>
                            </div>
                            <button class="btn btn-outline btn-block">View Certificate</button>
                        </div>
                    </div>
                </div>
                
                <div class="section-footer">
                    <button class="btn btn-outline">View All Completed Courses</button>
                </div>
            </section>
            
            <!-- Learning Paths -->
            <section class="courses-section">
                <div class="section-header">
                    <h2>Learning Paths</h2>
                    <p>Structured programs to master specific career tracks</p>
                </div>
                
                <div class="learning-paths">
                    <div class="path-card">
                        <div class="path-image">
                            <img src="{{ asset('myprojectPic/Frontend DeveloperCareer Path.png') }}" alt="Learning path thumbnail">
                        </div>
                        <div class="path-content">
                            <h3>Frontend Developer Career Path</h3>
                            <p class="path-description">Master all the skills needed to become a professional frontend developer, from HTML/CSS basics to advanced React concepts.</p>
                            <div class="path-stats">
                                <div class="stat">
                                    <i class="fas fa-book"></i>
                                    <span>12 Courses</span>
                                </div>
                                <div class="stat">
                                    <i class="fas fa-clock"></i>
                                    <span>120 Hours</span>
                                </div>
                                <div class="stat">
                                    <i class="fas fa-bullseye"></i>
                                    <span>+35% Job Fit</span>
                                </div>
                            </div>
                            <div class="path-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 45%"></div>
                                </div>
                                <span>45% complete</span>
                            </div>
                            <button class="btn btn-primary btn-block">Continue Path</button>
                        </div>
                    </div>
                    
                    <div class="path-card">
                        <div class="path-image">
                            <img src="{{ asset('myprojectPic/UIUXDesigner Path.jpg') }}" alt="Learning path thumbnail">
                        </div>
                        <div class="path-content">
                            <h3>UI/UX Designer Path</h3>
                            <p class="path-description">Learn design principles, tools like Figma, and user research methods to transition into UI/UX design roles.</p>
                            <div class="path-stats">
                                <div class="stat">
                                    <i class="fas fa-book"></i>
                                    <span>8 Courses</span>
                                </div>
                                <div class="stat">
                                    <i class="fas fa-clock"></i>
                                    <span>80 Hours</span>
                                </div>
                                <div class="stat">
                                    <i class="fas fa-bullseye"></i>
                                    <span>+28% Job Fit</span>
                                </div>
                            </div>
                            <div class="path-progress">
                                <div class="progress-bar">
                                    <div class="progress" style="width: 15%"></div>
                                </div>
                                <span>15% complete</span>
                            </div>
                            <button class="btn btn-outline btn-block">View Path</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>