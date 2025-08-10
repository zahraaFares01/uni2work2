<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Builder | Uni2Work+</title>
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
                <li><a href="profile-builder.html" class="active"><i class="fas fa-user-edit"></i> Profile</a></li>
                <li><a href="job-listings.html"><i class="fas fa-briefcase"></i> Jobs</a></li>
                <li><a href="career-roadmap.html"><i class="fas fa-road"></i> Roadmap</a></li>
                <li class="dropdown">
                    <a href="#" class="user-menu">
                        <img src="{{ asset('myprojectPic/FatimaImage.jpg') }}" alt="User profile" class="profile-pic">
                        <span>Fatima Als..</span>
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

    <!-- Profile Builder -->
    <div class="profile-builder-container">
        <!-- Sidebar -->
        <aside class="profile-sidebar">
            <div class="profile-completion-card">
                <h3>Profile Completion</h3>
                <div class="completion-progress">
                    <div class="circular-progress" data-progress="75">
                        <span>75%</span>
                    </div>
                </div>
                <p>Complete your profile to get better job matches</p>
                <button class="btn btn-primary btn-block">Update Profile</button>
            </div>
            
            <div class="profile-navigation">
                <ul>
                    <li class="active">
                        <a href="#personal-info">
                            <i class="fas fa-user"></i> Personal Information
                        </a>
                    </li>
                    <li>
                        <a href="#education">
                            <i class="fas fa-graduation-cap"></i> Education
                        </a>
                    </li>
                    <li>
                        <a href="#skills">
                            <i class="fas fa-code"></i> Skills
                        </a>
                    </li>
                    <li>
                        <a href="#career-goals">
                            <i class="fas fa-bullseye"></i> Career Goals
                        </a>
                    </li>
                    <li>
                        <a href="#experience">
                            <i class="fas fa-briefcase"></i> Experience
                        </a>
                    </li>
                    <li>
                        <a href="#portfolio">
                            <i class="fas fa-folder-open"></i> Portfolio
                        </a>
                    </li>
                    <li>
                        <a href="#preferences">
                            <i class="fas fa-sliders-h"></i> Preferences
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="profile-main">
            <div class="profile-header">
                <h1>Profile Builder</h1>
                <p>Complete your profile to unlock personalized job matches and career guidance</p>
            </div>
            
            <!-- Personal Information Section -->
            <section id="personal-info" class="profile-section active">
                <div class="section-header">
                    <h2><i class="fas fa-user"></i> Personal Information</h2>
                    <div class="section-status completed">
                        <i class="fas fa-check-circle"></i> Completed
                    </div>
                </div>
                
                <form class="profile-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name</label>
                            <input type="text" id="firstName" name="firstName" value="fatima" required>
                        </div>
                        <div class="form-group">
                            <label for="lastName">Last Name</label>
                            <input type="text" id="lastName" name="lastName" value="alsayed" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="fatima.alsayed@example.com" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="+961 71 123 456">
                        </div>
                        <div class="form-group">
                            <label for="location">Location</label>
                            <select id="location" name="location">
                                <option value="beirut" selected>Beirut</option>
                                <option value="tripoli">Sour</option>
                                <option value="saida">Saida</option>
                                <option value="tyre">Tyre</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="bio">Professional Bio</label>
                        <textarea id="bio" name="bio" rows="4">Recent Computer Science graduate with a passion for frontend development and user experience design. Completed internships in web development and looking to launch my career in tech.</textarea>
                        <p class="hint">Briefly describe your professional background and aspirations (max 200 words)</p>
                    </div>
                    
                    <div class="form-group">
                        <label>Profile Photo</label>
                        <div class="profile-photo-upload">
                            <div class="photo-preview">
                                <img src="{{ asset('myprojectPic/FatimaImage.jpg') }}" alt="Profile photo" id="profilePhotoPreview">
                            </div>
                            <div class="upload-controls">
                                <input type="file" id="profilePhoto" name="profilePhoto" accept="image/*">
                                <label for="profilePhoto" class="btn btn-outline">Change Photo</label>
                                <button type="button" class="btn btn-text">Remove</button>
                                <p class="hint">JPG or PNG, max 2MB</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </section>
            
            <!-- Education Section -->
            <section id="education" class="profile-section">
                <div class="section-header">
                    <h2><i class="fas fa-graduation-cap"></i> Education</h2>
                    <div class="section-status in-progress">
                        <i class="fas fa-exclamation-circle"></i> In Progress
                    </div>
                </div>
                
                <div class="education-list">
                    <div class="education-item">
                        <div class="education-header">
                            <h3>American University of Beirut</h3>
                            <div class="education-actions">
                                <button class="btn-icon"><i class="fas fa-edit"></i></button>
                                <button class="btn-icon"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                        <div class="education-details">
                            <p>Bachelor of Science in Computer Science</p>
                            <p class="education-date">2018 - 2022</p>
                            <p class="education-description">Specialized in Human-Computer Interaction and Web Development. GPA: 3.6/4.0</p>
                        </div>
                    </div>
                    
                    <div class="education-item">
                        <div class="education-header">
                            <h3>Udemy</h3>
                            <div class="education-actions">
                                <button class="btn-icon"><i class="fas fa-edit"></i></button>
                                <button class="btn-icon"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                        <div class="education-details">
                            <p>Modern React with Redux</p>
                            <p class="education-date">2021</p>
                            <p class="education-description">Completed 40-hour course on React fundamentals and state management</p>
                        </div>
                    </div>
                </div>
                
                <button class="btn btn-outline btn-block" id="addEducationBtn">
                    <i class="fas fa-plus"></i> Add Education
                </button>
                
                <!-- Add Education Form (hidden by default) -->
                <div id="addEducationForm" class="add-form" style="display: none;">
                    <form class="profile-form">
                        <div class="form-group">
                            <label for="institution">Institution Name</label>
                            <input type="text" id="institution" name="institution" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="degree">Degree/Certificate</label>
                            <input type="text" id="degree" name="degree" required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="startDate">Start Date</label>
                                <input type="month" id="startDate" name="startDate" required>
                            </div>
                            <div class="form-group">
                                <label for="endDate">End Date (or expected)</label>
                                <input type="month" id="endDate" name="endDate" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="educationDescription">Description</label>
                            <textarea id="educationDescription" name="educationDescription" rows="3"></textarea>
                            <p class="hint">Include relevant coursework, achievements, or GPA if applicable</p>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn btn-outline cancel-add-btn">Cancel</button>
                            <button type="submit" class="btn btn-primary">Add Education</button>
                        </div>
                    </form>
                </div>
            </section>
            
            <!-- Skills Section -->
            <section id="skills" class="profile-section">
                <div class="section-header">
                    <h2><i class="fas fa-code"></i> Skills</h2>
                    <div class="section-status in-progress">
                        <i class="fas fa-exclamation-circle"></i> In Progress
                    </div>
                </div>
                
                <div class="skills-section">
                    <div class="skills-categories">
                        <div class="skills-category">
                            <h3>Technical Skills</h3>
                            <div class="skills-list">
                                <div class="skill-item">
                                    <span class="skill-name">JavaScript</span>
                                    <div class="skill-level">
                                        <select class="skill-level-select">
                                            <option value="1">Beginner</option>
                                            <option value="2">Intermediate</option>
                                            <option value="3" selected>Advanced</option>
                                            <option value="4">Expert</option>
                                        </select>
                                    </div>
                                    <button class="btn-icon remove-skill"><i class="fas fa-times"></i></button>
                                </div>
                                <div class="skill-item">
                                    <span class="skill-name">React</span>
                                    <div class="skill-level">
                                        <select class="skill-level-select">
                                            <option value="1">Beginner</option>
                                            <option value="2" selected>Intermediate</option>
                                            <option value="3">Advanced</option>
                                            <option value="4">Expert</option>
                                        </select>
                                    </div>
                                    <button class="btn-icon remove-skill"><i class="fas fa-times"></i></button>
                                </div>
                                <div class="skill-item">
                                    <span class="skill-name">HTML/CSS</span>
                                    <div class="skill-level">
                                        <select class="skill-level-select">
                                            <option value="1">Beginner</option>
                                            <option value="2">Intermediate</option>
                                            <option value="3" selected>Advanced</option>
                                            <option value="4">Expert</option>
                                        </select>
                                    </div>
                                    <button class="btn-icon remove-skill"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                        <div class="skills-category">
                            <h3>Soft Skills</h3>
                            <div class="skills-list">
                                <div class="skill-item">
                                    <span class="skill-name">Communication</span>
                                    <div class="skill-level">
                                        <select class="skill-level-select">
                                            <option value="1">Beginner</option>
                                            <option value="2">Intermediate</option>
                                            <option value="3" selected>Advanced</option>
                                            <option value="4">Expert</option>
                                        </select>
                                    </div>
                                    <button class="btn-icon remove-skill"><i class="fas fa-times"></i></button>
                                </div>
                                <div class="skill-item">
                                    <span class="skill-name">Teamwork</span>
                                    <div class="skill-level">
                                        <select class="skill-level-select">
                                            <option value="1">Beginner</option>
                                            <option value="2" selected>Intermediate</option>
                                            <option value="3">Advanced</option>
                                            <option value="4">Expert</option>
                                        </select>
                                    </div>
                                    <button class="btn-icon remove-skill"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="add-skills">
                        <div class="form-group">
                            <label for="newSkill">Add New Skill</label>
                            <div class="skill-input-group">
                                <input type="text" id="newSkill" placeholder="e.g., Python, Project Management">
                                <select id="newSkillLevel">
                                    <option value="1">Beginner</option>
                                    <option value="2" selected>Intermediate</option>
                                    <option value="3">Advanced</option>
                                    <option value="4">Expert</option>
                                </select>
                                <select id="newSkillCategory">
                                    <option value="technical">Technical</option>
                                    <option value="soft">Soft Skill</option>
                                    <option value="language">Language</option>
                                </select>
                                <button class="btn btn-primary" id="addSkillBtn">Add</button>
                            </div>
                        </div>
                        
                        <div class="skill-suggestions">
                            <p>Popular skills for your career path:</p>
                            <div class="suggestion-tags">
                                <span class="tag">TypeScript</span>
                                <span class="tag">Redux</span>
                                <span class="tag">Figma</span>
                                <span class="tag">UX Design</span>
                                <span class="tag">Git</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-outline">Cancel</button>
                    <button type="button" class="btn btn-primary">Save Skills</button>
                </div>
            </section>
            
            <!-- Career Goals Section -->
            <section id="career-goals" class="profile-section">
                <div class="section-header">
                    <h2><i class="fas fa-bullseye"></i> Career Goals</h2>
                    <div class="section-status in-progress">
                        <i class="fas fa-exclamation-circle"></i> In Progress
                    </div>
                </div>
                
                <form class="profile-form">
                    <div class="form-group">
                        <label for="careerInterest">Primary Career Interest</label>
                        <select id="careerInterest" name="careerInterest" required>
                            <option value="" disabled selected>Select your primary interest</option>
                            <option value="frontend" selected>Frontend Development</option>
                            <option value="backend">Backend Development</option>
                            <option value="fullstack">Full Stack Development</option>
                            <option value="uiux">UI/UX Design</option>
                            <option value="data">Data Science</option>
                            <option value="cybersecurity">Cybersecurity</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="jobTitle">Desired Job Title</label>
                        <input type="text" id="jobTitle" name="jobTitle" value="Frontend Developer" required>
                        <p class="hint">What position are you aiming for? (e.g., Junior Frontend Developer)</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="industry">Preferred Industry</label>
                        <select id="industry" name="industry" required>
                            <option value="" disabled selected>Select industry</option>
                            <option value="tech" selected>Technology</option>
                            <option value="finance">Finance/Banking</option>
                            <option value="healthcare">Healthcare</option>
                            <option value="education">Education</option>
                            <option value="ecommerce">E-commerce</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="workType">Preferred Work Type</label>
                        <div class="checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="workType" value="fulltime" checked> Full-time
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="workType" value="parttime"> Part-time
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="workType" value="contract"> Contract
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="workType" value="internship"> Internship
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="workType" value="remote"> Remote
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="salaryExpectation">Salary Expectations (monthly)</label>
                        <div class="range-slider">
                            <input type="range" id="salaryExpectation" name="salaryExpectation" min="500" max="5000" step="100" value="1500">
                            <div class="range-values">
                                <span>$500</span>
                                <span id="salaryValue">$1,500</span>
                                <span>$5,000+</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="careerTimeline">Career Timeline</label>
                        <select id="careerTimeline" name="careerTimeline" required>
                            <option value="" disabled selected>Select your timeline</option>
                            <option value="immediate" selected>Immediately (0-1 month)</option>
                            <option value="shortterm">Short-term (1-3 months)</option>
                            <option value="mediumterm">Medium-term (3-6 months)</option>
                            <option value="longterm">Long-term (6+ months)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="careerObjectives">Career Objectives</label>
                        <textarea id="careerObjectives" name="careerObjectives" rows="4">My primary goal is to secure a frontend developer position where I can apply my React skills and continue learning modern web development practices. Long-term, I aim to become a senior developer or team lead specializing in user interface development.</textarea>
                        <p class="hint">Describe your short-term and long-term career objectives (max 300 words)</p>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-outline">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Goals</button>
                    </div>
                </form>
            </section>
        </main>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>