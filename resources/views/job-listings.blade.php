<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Listings | Uni2Work+</title>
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
                <li><a href="job-listings.html" class="active"><i class="fas fa-briefcase"></i> Jobs</a></li>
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

    <!-- Job Listings Content -->
    <div class="jobs-container">
        <!-- Sidebar Filters -->
        <aside class="jobs-sidebar">
            <div class="sidebar-header">
                <h2>Filters</h2>
                <button class="btn btn-text" id="resetFilters">Reset All</button>
            </div>
            
            <div class="filter-section">
                <h3>Job Fit Score</h3>
                <div class="range-slider">
                    <input type="range" id="fitScoreRange" min="0" max="100" value="60">
                    <div class="range-values">
                        <span>0%</span>
                        <span id="fitScoreValue">60%+</span>
                        <span>100%</span>
                    </div>
                </div>
            </div>
            
            <div class="filter-section">
                <h3>Job Type</h3>
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="jobType" value="fulltime" checked> Full-time
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="jobType" value="parttime"> Part-time
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="jobType" value="contract"> Contract
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="jobType" value="internship" checked> Internship
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="jobType" value="remote"> Remote
                    </label>
                </div>
            </div>
            
            <div class="filter-section">
                <h3>Location</h3>
                <div class="checkbox-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="location" value="beirut" checked> Beirut
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="location" value="other-lebanon"> Other Lebanon
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="location" value="remote"> Remote
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="location" value="middleeast"> Middle East
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="location" value="international"> International
                    </label>
                </div>
            </div>
            
            <div class="filter-section">
                <h3>Salary Range</h3>
                <div class="range-slider">
                    <input type="range" id="salaryRange" min="500" max="5000" step="100" value="1500">
                    <div class="range-values">
                        <span>$500</span>
                        <span id="salaryRangeValue">$1,500+</span>
                        <span>$5,000+</span>
                    </div>
                </div>
            </div>
            
            <div class="filter-section">
                <h3>Industry</h3>
                <select id="industryFilter" multiple class="multiselect">
                    <option value="tech" selected>Technology</option>
                    <option value="finance">Finance/Banking</option>
                    <option value="healthcare">Healthcare</option>
                    <option value="education">Education</option>
                    <option value="ecommerce">E-commerce</option>
                    <option value="marketing">Marketing/Advertising</option>
                </select>
            </div>
            
            <div class="filter-section">
                <h3>Required Skills</h3>
                <div class="skills-filter">
                    <div class="selected-skills">
                        <span class="skill-tag">React <i class="fas fa-times"></i></span>
                        <span class="skill-tag">JavaScript <i class="fas fa-times"></i></span>
                    </div>
                    <input type="text" placeholder="Add skill..." id="skillInput">
                    <div class="skill-suggestions">
                        <span class="suggestion">HTML</span>
                        <span class="suggestion">CSS</span>
                        <span class="suggestion">TypeScript</span>
                        <span class="suggestion">Redux</span>
                    </div>
                </div>
            </div>
            
            <div class="filter-actions">
                <button class="btn btn-primary btn-block" id="applyFilters">Apply Filters</button>
            </div>
        </aside>

        <!-- Main Job Listings -->
        <main class="jobs-main">
            <div class="jobs-header">
                <h1>Job Listings</h1>
                <div class="jobs-search">
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search jobs, companies, or keywords">
                        <button class="btn btn-primary">Search</button>
                    </div>
                    <div class="sort-options">
                        <label>Sort by:</label>
                        <select id="sortJobs">
                            <option value="relevance">Relevance</option>
                            <option value="fitScore" selected>Job Fit Score</option>
                            <option value="newest">Newest</option>
                            <option value="salary">Salary</option>
                            <option value="deadline">Application Deadline</option>
                        </select>
                    </div>
                </div>
                <p class="jobs-count">Showing 24 jobs matching your profile</p>
            </div>
            
            <div class="jobs-list">
                <!-- Job Card 1 -->
                <div class="job-card featured">
                    <div class="job-badge">Featured</div>
                    <div class="job-header">
                        <img src="{{ asset('myprojectPic/TechSolutions Inclogo.png') }}" alt="Company logo" class="company-logo">
                        <div class="job-title">
                            <h3>Frontend Developer (React)</h3>
                            <p>TechSolutions Inc. • Beirut • 2 days ago</p>
                        </div>
                        <div class="job-fit">
                            <div class="fit-badge high-fit">85% Fit</div>
                            <button class="btn-icon save-job"><i class="far fa-bookmark"></i></button>
                        </div>
                    </div>
                    <div class="job-details">
                        <p>We're looking for a junior frontend developer with React experience to join our growing team. You'll work on building responsive user interfaces for our enterprise clients.</p>
                        <div class="job-skills">
                            <span class="skill-tag">React</span>
                            <span class="skill-tag">JavaScript</span>
                            <span class="skill-tag">CSS</span>
                            <span class="skill-tag">Redux</span>
                        </div>
                    </div>
                    <div class="job-footer">
                        <div class="job-meta">
                            <span class="job-type fulltime">Full-time</span>
                            <span class="job-salary">$1,800 - $2,200/month</span>
                            <span class="job-deadline">Apply by: May 15, 2023</span>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline">View Details</button>
                            <button class="btn btn-primary">Apply Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Job Card 2 -->
                <div class="job-card">
                    <div class="job-header">
                        <img src="{{ asset('myprojectPic/UIUX DesignerLogo.webp') }}" alt="Company logo" class="company-logo">
                        <div class="job-title">
                            <h3>UI/UX Designer</h3>
                            <p>DesignWorks • Remote • 1 week ago</p>
                        </div>
                        <div class="job-fit">
                            <div class="fit-badge medium-fit">72% Fit</div>
                            <button class="btn-icon save-job"><i class="far fa-bookmark"></i></button>
                        </div>
                    </div>
                    <div class="job-details">
                        <p>Join our design team to create beautiful, user-friendly interfaces for global clients. This is a contract position with potential for full-time conversion.</p>
                        <div class="job-skills">
                            <span class="skill-tag">Figma</span>
                            <span class="skill-tag">UI Design</span>
                            <span class="skill-tag">Prototyping</span>
                            <span class="skill-tag">User Research</span>
                        </div>
                    </div>
                    <div class="job-footer">
                        <div class="job-meta">
                            <span class="job-type contract">Contract</span>
                            <span class="job-salary">$25 - $35/hour</span>
                            <span class="job-deadline">Apply by: May 20, 2023</span>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline">View Details</button>
                            <button class="btn btn-primary">Apply Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Job Card 3 -->
                <div class="job-card">
                    <div class="job-header">
                        <img src="{{ asset('myprojectPic/AnalyticsPro.png') }}" alt="Company logo" class="company-logo">
                        <div class="job-title">
                            <h3>Junior Data Analyst</h3>
                            <p>AnalyticsPro • Beirut • 3 days ago</p>
                        </div>
                        <div class="job-fit">
                            <div class="fit-badge medium-fit">68% Fit</div>
                            <button class="btn-icon save-job"><i class="far fa-bookmark"></i></button>
                        </div>
                    </div>
                    <div class="job-details">
                        <p>Entry-level position for recent graduates interested in data science and business intelligence. Training will be provided on our proprietary tools.</p>
                        <div class="job-skills">
                            <span class="skill-tag">Python</span>
                            <span class="skill-tag">SQL</span>
                            <span class="skill-tag">Excel</span>
                            <span class="skill-tag">Data Visualization</span>
                        </div>
                    </div>
                    <div class="job-footer">
                        <div class="job-meta">
                            <span class="job-type fulltime">Full-time</span>
                            <span class="job-salary">$1,500 - $1,800/month</span>
                            <span class="job-deadline">Apply by: May 10, 2023</span>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline">View Details</button>
                            <button class="btn btn-primary">Apply Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Job Card 4 -->
                <div class="job-card">
                    <div class="job-header">
                        <img src="{{ asset('myprojectPic/DigitalAgency.avif') }}" alt="Company logo" class="company-logo">
                        <div class="job-title">
                            <h3>Web Development Intern</h3>
                            <p>DigitalAgency • Beirut • 1 day ago</p>
                        </div>
                        <div class="job-fit">
                            <div class="fit-badge high-fit">82% Fit</div>
                            <button class="btn-icon save-job"><i class="far fa-bookmark"></i></button>
                        </div>
                    </div>
                    <div class="job-details">
                        <p>3-month internship program for computer science students. You'll work on real client projects under mentorship of senior developers.</p>
                        <div class="job-skills">
                            <span class="skill-tag">HTML</span>
                            <span class="skill-tag">CSS</span>
                            <span class="skill-tag">JavaScript</span>
                            <span class="skill-tag">WordPress</span>
                        </div>
                    </div>
                    <div class="job-footer">
                        <div class="job-meta">
                            <span class="job-type internship">Internship</span>
                            <span class="job-salary">$800/month</span>
                            <span class="job-deadline">Apply by: May 5, 2023</span>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline">View Details</button>
                            <button class="btn btn-primary">Apply Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Job Card 5 -->
                <div class="job-card">
                    <div class="job-header">
                        <img src="{{ asset('myprojectPic/CodeCrafters.jpg') }}" alt="Company logo" class="company-logo">
                        <div class="job-title">
                            <h3>Junior Full Stack Developer</h3>
                            <p>CodeCrafters • Remote • 1 week ago</p>
                        </div>
                        <div class="job-fit">
                            <div class="fit-badge medium-fit">65% Fit</div>
                            <button class="btn-icon save-job"><i class="far fa-bookmark"></i></button>
                        </div>
                    </div>
                    <div class="job-details">
                        <p>We're building a team of passionate developers to work on innovative SaaS products. This is a fully remote position with flexible hours.</p>
                        <div class="job-skills">
                            <span class="skill-tag">JavaScript</span>
                            <span class="skill-tag">Node.js</span>
                            <span class="skill-tag">React</span>
                            <span class="skill-tag">MongoDB</span>
                        </div>
                    </div>
                    <div class="job-footer">
                        <div class="job-meta">
                            <span class="job-type fulltime">Full-time</span>
                            <span class="job-salary">$2,000 - $2,500/month</span>
                            <span class="job-deadline">Apply by: May 25, 2023</span>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline">View Details</button>
                            <button class="btn btn-primary">Apply Now</button>
                        </div>
                    </div>
                </div>
                
                <!-- Job Card 6 -->
                <div class="job-card">
                    <div class="job-header">
                        <img src="{{ asset('myprojectPic/UserInsights.png') }}" alt="Company logo" class="company-logo">
                        <div class="job-title">
                            <h3>UX Research Assistant</h3>
                            <p>UserInsights • Beirut • 2 weeks ago</p>
                        </div>
                        <div class="job-fit">
                            <div class="fit-badge low-fit">58% Fit</div>
                            <button class="btn-icon save-job"><i class="far fa-bookmark"></i></button>
                        </div>
                    </div>
                    <div class="job-details">
                        <p>Support our UX research team in conducting user studies, analyzing data, and creating reports. No prior experience required - training provided.</p>
                        <div class="job-skills">
                            <span class="skill-tag">User Research</span>
                            <span class="skill-tag">Data Analysis</span>
                            <span class="skill-tag">Communication</span>
                        </div>
                    </div>
                    <div class="job-footer">
                        <div class="job-meta">
                            <span class="job-type parttime">Part-time</span>
                            <span class="job-salary">$15/hour</span>
                            <span class="job-deadline">Apply by: May 8, 2023</span>
                        </div>
                        <div class="job-actions">
                            <button class="btn btn-outline">View Details</button>
                            <button class="btn btn-primary">Apply Now</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="jobs-pagination">
                <button class="btn btn-outline" disabled>
                    <i class="fas fa-chevron-left"></i> Previous
                </button>
                <div class="page-numbers">
                    <span class="active">1</span>
                    <span>2</span>
                    <span>3</span>
                    <span>4</span>
                    <span>...</span>
                    <span>8</span>
                </div>
                <button class="btn btn-outline">
                    Next <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </main>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>