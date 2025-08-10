<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Roadmap | Uni2Work+</title>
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
                <li><a href="career-roadmap.html" class="active"><i class="fas fa-road"></i> Roadmap</a></li>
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

    <!-- Career Roadmap Content -->
    <div class="roadmap-container">
        <div class="roadmap-header">
            <div class="roadmap-title">
                <h1>Your Career Roadmap</h1>
                <p>Personalized step-by-step plan to achieve your career goals</p>
            </div>
            <div class="roadmap-progress-summary">
                <div class="progress-summary">
                    <div class="progress-circle">
                        <div class="circular-progress" data-progress="45">
                            <span>45%</span>
                        </div>
                    </div>
                    <div class="progress-details">
                        <h3>Overall Progress</h3>
                        <p>You've completed 5 of 11 milestones</p>
                    </div>
                </div>
                <div class="progress-summary">
                    <div class="progress-circle">
                        <div class="circular-progress" data-progress="72">
                            <span>72%</span>
                        </div>
                    </div>
                    <div class="progress-details">
                        <h3>Current Job Fit Score</h3>
                        <p>Up from 65% when you started</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="roadmap-content">
            <!-- Roadmap Phases -->
            <div class="roadmap-phases">
                <!-- Phase 1 -->
                <div class="roadmap-phase active">
                    <div class="phase-header">
                        <div class="phase-number">1</div>
                        <div class="phase-title">
                            <h2>Foundation Building</h2>
                            <p>Establish your base profile and skills</p>
                        </div>
                        <div class="phase-status completed">
                            <i class="fas fa-check-circle"></i> Completed
                        </div>
                    </div>
                    
                    <div class="phase-milestones">
                        <div class="milestone completed">
                            <div class="milestone-checkbox">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="milestone-content">
                                <h3>Complete Profile Setup</h3>
                                <p>Fill out all sections of your profile to 100% completion</p>
                                <div class="milestone-meta">
                                    <span class="milestone-date">Completed: March 10, 2023</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="milestone completed">
                            <div class="milestone-checkbox">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="milestone-content">
                                <h3>Initial Skills Assessment</h3>
                                <p>Complete the skills evaluation to establish your baseline</p>
                                <div class="milestone-meta">
                                    <span class="milestone-date">Completed: March 12, 2023</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="milestone completed">
                            <div class="milestone-checkbox">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="milestone-content">
                                <h3>Define Career Goals</h3>
                                <p>Set your target job titles, industries, and preferences</p>
                                <div class="milestone-meta">
                                    <span class="milestone-date">Completed: March 15, 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Phase 2 -->
                <div class="roadmap-phase active">
                    <div class="phase-header">
                        <div class="phase-number">2</div>
                        <div class="phase-title">
                            <h2>Skill Development</h2>
                            <p>Close gaps in your knowledge and abilities</p>
                        </div>
                        <div class="phase-status in-progress">
                            <i class="fas fa-spinner"></i> In Progress
                        </div>
                    </div>
                    
                    <div class="phase-milestones">
                        <div class="milestone completed">
                            <div class="milestone-checkbox">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="milestone-content">
                                <h3>Complete React Fundamentals Course</h3>
                                <p>Build core React skills through our recommended learning path</p>
                                <div class="milestone-meta">
                                    <span class="milestone-date">Completed: April 5, 2023</span>
                                    <span class="milestone-impact">+8% Job Fit</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="milestone completed">
                            <div class="milestone-checkbox">
                                <i class="fas fa-check"></i>
                            </div>
                            <div class="milestone-content">
                                <h3>Learn Redux State Management</h3>
                                <p>Understand how to manage application state effectively</p>
                                <div class="milestone-meta">
                                    <span class="milestone-date">Completed: April 20, 2023</span>
                                    <span class="milestone-impact">+5% Job Fit</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="milestone current">
                            <div class="milestone-checkbox">
                                <span>3</span>
                            </div>
                            <div class="milestone-content">
                                <h3>UI/UX Design Principles</h3>
                                <p>Develop basic design skills to complement your development work</p>
                                <div class="milestone-progress">
                                    <div class="progress-bar">
                                        <div class="progress" style="width: 65%"></div>
                                    </div>
                                    <span>65% complete</span>
                                </div>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: May 15, 2023</span>
                                    <span class="milestone-impact">+6% Job Fit</span>
                                </div>
                                <button class="btn btn-outline btn-sm">Continue Course</button>
                            </div>
                        </div>
                        
                        <div class="milestone">
                            <div class="milestone-checkbox">
                                <span>4</span>
                            </div>
                            <div class="milestone-content">
                                <h3>TypeScript Fundamentals</h3>
                                <p>Learn TypeScript to improve code quality and maintainability</p>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: June 1, 2023</span>
                                    <span class="milestone-impact">+7% Job Fit</span>
                                </div>
                                <button class="btn btn-outline btn-sm">Start Course</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Phase 3 -->
                <div class="roadmap-phase">
                    <div class="phase-header">
                        <div class="phase-number">3</div>
                        <div class="phase-title">
                            <h2>Portfolio Development</h2>
                            <p>Build projects to showcase your skills</p>
                        </div>
                        <div class="phase-status not-started">
                            <i class="fas fa-clock"></i> Upcoming
                        </div>
                    </div>
                    
                    <div class="phase-milestones">
                        <div class="milestone">
                            <div class="milestone-checkbox">
                                <span>1</span>
                            </div>
                            <div class="milestone-content">
                                <h3>Personal Portfolio Website</h3>
                                <p>Create a responsive portfolio site to showcase your work</p>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: June 15, 2023</span>
                                    <span class="milestone-impact">+5% Job Fit</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="milestone">
                            <div class="milestone-checkbox">
                                <span>2</span>
                            </div>
                            <div class="milestone-content">
                                <h3>E-commerce Dashboard Project</h3>
                                <p>Build a complete React application with shopping functionality</p>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: July 1, 2023</span>
                                    <span class="milestone-impact">+8% Job Fit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Phase 4 -->
                <div class="roadmap-phase">
                    <div class="phase-header">
                        <div class="phase-number">4</div>
                        <div class="phase-title">
                            <h2>Job Search Preparation</h2>
                            <p>Get ready for applications and interviews</p>
                        </div>
                        <div class="phase-status not-started">
                            <i class="fas fa-clock"></i> Upcoming
                        </div>
                    </div>
                    
                    <div class="phase-milestones">
                        <div class="milestone">
                            <div class="milestone-checkbox">
                                <span>1</span>
                            </div>
                            <div class="milestone-content">
                                <h3>Resume and Cover Letter Workshop</h3>
                                <p>Create polished application documents tailored to your target roles</p>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: July 10, 2023</span>
                                    <span class="milestone-impact">+4% Job Fit</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="milestone">
                            <div class="milestone-checkbox">
                                <span>2</span>
                            </div>
                            <div class="milestone-content">
                                <h3>Technical Interview Practice</h3>
                                <p>Complete 10+ coding challenges and mock interviews</p>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: July 20, 2023</span>
                                    <span class="milestone-impact">+6% Job Fit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Phase 5 -->
                <div class="roadmap-phase">
                    <div class="phase-header">
                        <div class="phase-number">5</div>
                        <div class="phase-title">
                            <h2>Active Job Search</h2>
                            <p>Apply to positions and secure your role</p>
                        </div>
                        <div class="phase-status not-started">
                            <i class="fas fa-clock"></i> Upcoming
                        </div>
                    </div>
                    
                    <div class="phase-milestones">
                        <div class="milestone">
                            <div class="milestone-checkbox">
                                <span>1</span>
                            </div>
                            <div class="milestone-content">
                                <h3>Apply to 10+ Targeted Positions</h3>
                                <p>Submit quality applications to well-matched opportunities</p>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: August 1, 2023</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="milestone">
                            <div class="milestone-checkbox">
                                <span>2</span>
                            </div>
                            <div class="milestone-content">
                                <h3>Accept Job Offer</h3>
                                <p>Secure a position that matches your goals and skills</p>
                                <div class="milestone-meta">
                                    <span class="milestone-deadline">Target completion: September 1, 2023</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Roadmap Sidebar -->
            <div class="roadmap-sidebar">
                <div class="sidebar-card">
                    <h3>Roadmap Progress</h3>
                    <div class="progress-stats">
                        <div class="progress-stat">
                            <span class="stat-number">5</span>
                            <span class="stat-label">Completed Milestones</span>
                        </div>
                        <div class="progress-stat">
                            <span class="stat-number">1</span>
                            <span class="stat-label">Current Milestone</span>
                        </div>
                        <div class="progress-stat">
                            <span class="stat-number">5</span>
                            <span class="stat-label">Remaining Milestones</span>
                        </div>
                    </div>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-date">March 2023</div>
                            <div class="timeline-content">Started Roadmap</div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-date">Current</div>
                            <div class="timeline-content">Skill Development Phase</div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-date">September 2023</div>
                            <div class="timeline-content">Target Completion</div>
                        </div>
                    </div>
                </div>
                
                <div class="sidebar-card">
                    <h3>Estimated Job Fit Growth</h3>
                    <div class="fit-projection">
                        <img src="{{ asset('myprojectPic/Jobfit projection.jpg') }}" alt="Job fit projection chart">
                    </div>
                    <p>Based on your current progress, your Job Fit Score could reach 90% by completion</p>
                </div>
                
                <div class="sidebar-card">
                    <h3>Recommended Actions</h3>
                    <div class="recommended-action">
                        <i class="fas fa-graduation-cap"></i>
                        <div>
                            <h4>Continue UI/UX Course</h4>
                            <p>You're 65% through the recommended design course</p>
                            <button class="btn btn-primary btn-sm">Resume Course</button>
                        </div>
                    </div>
                    <div class="recommended-action">
                        <i class="fas fa-project-diagram"></i>
                        <div>
                            <h4>Start Portfolio Project</h4>
                            <p>Begin planning your e-commerce dashboard project</p>
                            <button class="btn btn-outline btn-sm">View Template</button>
                        </div>
                    </div>
                </div>
                
                <div class="sidebar-card">
                    <h3>Roadmap Options</h3>
                    <button class="btn btn-outline btn-block">
                        <i class="fas fa-download"></i> Export Roadmap
                    </button>
                    <button class="btn btn-outline btn-block">
                        <i class="fas fa-sync-alt"></i> Regenerate Roadmap
                    </button>
                    <button class="btn btn-outline btn-block">
                        <i class="fas fa-share-alt"></i> Share Progress
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>