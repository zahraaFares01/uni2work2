<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uni2Work+ | Bridging Graduates to Careers</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="logo">Uni2Work<span>+</span></a>
            <ul class="nav-links">
                <li><a href="index.html" class="active">Home</a></li>
                <li><a href="job-listings.html">Jobs</a></li>
                <li><a href="#features">Features</a></li>
                <li><a href="#testimonials">Success Stories</a></li>
                <li><a href="login.html" class="btn btn-outline">Login</a></li>
                <li><a href="register.html" class="btn btn-primary">Register</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>From Classroom to Career, <span>Seamlessly</span></h1>
                <p>Uni2Work+ bridges the gap between academic knowledge and real-world employment with AI-powered career guidance, personalized roadmaps, and direct access to employers.</p>
                <div class="hero-buttons">
                    <a href="register.html" class="btn btn-primary">Get Started</a>
                    <a href="#how-it-works" class="btn btn-outline">How It Works</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('myprojectPic/image6.jpg') }}" alt="Smiling graduate in cap and gown raising an offer letter in celebration on a university campus" class="main-img">
                <div class="stats-card">
                    <div class="stat-item">
                        <h3>85%</h3>
                        <p>Job Fit Improvement</p>
                    </div>
                    <div class="stat-item">
                        <h3>2.5x</h3>
                        <p>Faster Hiring Process</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <h2 class="section-title">Why Choose <span>Uni2Work+</span></h2>
            <p class="section-subtitle">Our platform provides everything you need to transition from student to professional</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Personalized Roadmaps</h3>
                    <p>Step-by-step guidance tailored to your career goals with milestones and actionable tasks.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Job Fit Scoring</h3>
                    <p>AI-powered analysis showing how well you match job requirements and where to improve.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Skill Gap Analysis</h3>
                    <p>Identify missing competencies and get recommended courses to bridge the gaps.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Local Job Network</h3>
                    <p>Connect with employers in your region who are actively seeking fresh graduates.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>Interview Prep</h3>
                    <p>Practice with common interview questions and get feedback on your responses.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3>University Insights</h3>
                    <p>Help your institution understand market needs and improve curriculum accordingly.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <h2 class="section-title">How <span>Uni2Work+</span> Works</h2>
            <p class="section-subtitle">Three simple steps to jumpstart your career</p>
            
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Build Your Profile</h3>
                    <p>Tell us about your skills, education, and career aspirations to create your personalized dashboard.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Get Your Roadmap</h3>
                    <p>Receive a customized career plan with skill-building recommendations and job targets.</p>
                </div>
                
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Land Your Dream Job</h3>
                    <p>Apply to matched positions, track your progress, and celebrate your success!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2 class="section-title">Success <span>Stories</span></h2>
            <p class="section-subtitle">Hear from graduates who found their path with Uni2Work+</p>
            
            <div class="testimonial-slider">
                <div class="testimonial active">
                    <div class="testimonial-content">
                        <p>"Uni2Work+ showed me exactly what skills I needed to become a frontend developer. The roadmap made it so clear, and within 3 months I had my first job offer!"</p>
                        <div class="testimonial-author">
                            <img src="{{ asset('myprojectPic/FatimaImage.jpg') }}" alt="Fatima K.">
                            <div>
                                <h4>Fatima K.</h4>
                                <p>Frontend Developer at TechSolutions</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial">
                    <div class="testimonial-content">
                        <p>"The Job Fit Score helped me understand why I wasn't getting callbacks. I focused on the recommended courses and my score went from 45% to 82% in two months!"</p>
                        <div class="testimonial-author">
                            <img src="{{ asset('myprojectPic/AliJad.jpg') }}" alt="Ali J.">
                            <div>
                                <h4>Ali J.</h4>
                                <p>Data Analyst at FinCorp</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial">
                    <div class="testimonial-content">
                        <p>"As an employer, Uni2Work+ saves us so much time. We get applicants who are actually prepared for our roles, not just mass-applying to everything."</p>
                        <div class="testimonial-author">
                            <img src="{{ asset('myprojectPic/ayaA.jpg') }}" alt="Aya A.">
                            <div>
                                <h4>Aya A.</h4>
                                <p>HR Director at DesignWorks</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="slider-controls">
                    <button class="prev"><i class="fas fa-chevron-left"></i></button>
                    <div class="dots">
                        <span class="dot active"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                    <button class="next"><i class="fas fa-chevron-right"></i></button>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Transform Your Career Journey?</h2>
            <p>Join thousands of students and employers already benefiting from Uni2Work+</p>
            <div class="cta-buttons">
                <a href="register.html" class="btn btn-primary">Sign Up as Student</a>
                <a href="register.html" class="btn btn-secondary">Register as Employer</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Uni2Work+</h3>
                    <p>Bridging the gap between academia and industry with smart, data-driven career solutions.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-col">
                    <h3>For Students</h3>
                    <ul>
                        <li><a href="profile-builder.html">Profile Builder</a></li>
                        <li><a href="job-listings.html">Job Listings</a></li>
                        <li><a href="career-roadmap.html">Career Roadmap</a></li>
                        <li><a href="course-recommendations.html">Course Recommendations</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3>For Employers</h3>
                    <ul>
                        <li><a href="#">Post Jobs</a></li>
                        <li><a href="#">Browse Candidates</a></li>
                        <li><a href="#">Pricing</a></li>
                        <li><a href="#">Success Stories</a></li>
                    </ul>
                </div>
                
                <div class="footer-col">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Contact</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Uni2Work+. All rights reserved.</p>
                <div class="footer-links">
                    <a href="#">Accessibility</a>
                    <a href="#">Cookies</a>
                    <a href="#">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>