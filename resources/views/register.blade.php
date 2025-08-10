<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Uni2Work+</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <a href="index.html" class="logo">Uni2Work<span>+</span></a>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="login.html">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Register Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-header">
                    <h1>Create Your Account</h1>
                    <p>Join Uni2Work+ to start your career journey</p>
                </div>
                
                <form id="registerForm" class="auth-form">
                    <div class="form-group">
                        <label for="fullName">Full Name</label>
                        <div class="input-with-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Create a password" required>
                            <button type="button" class="toggle-password" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <span class="strength-bar"></span>
                            <span class="strength-bar"></span>
                            <span class="strength-bar"></span>
                            <span class="strength-text">Password strength</span>
                        </div>
                        <ul class="password-requirements">
                            <li data-requirement="length">At least 8 characters</li>
                            <li data-requirement="uppercase">1 uppercase letter</li>
                            <li data-requirement="number">1 number</li>
                            <li data-requirement="special">1 special character</li>
                        </ul>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword">Confirm Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>I am registering as:</label>
                        <div class="role-selector">
                            <input type="radio" id="studentRole" name="role" value="student" checked>
                            <label for="studentRole" class="role-card">
                                <i class="fas fa-user-graduate"></i>
                                <h3>Student</h3>
                                <p>Looking for jobs and career guidance</p>
                            </label>
                            
                            <input type="radio" id="employerRole" name="role" value="employer">
                            <label for="employerRole" class="role-card">
                                <i class="fas fa-briefcase"></i>
                                <h3>Employer</h3>
                                <p>Hiring graduates for my organization</p>
                            </label>
                            
                            <input type="radio" id="universityRole" name="role" value="university">
                            <label for="universityRole" class="role-card">
                                <i class="fas fa-university"></i>
                                <h3>University</h3>
                                <p>Supporting students' career development</p>
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group terms-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="terms" required>
                            <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                    
                    <div class="auth-divider">
                        <span>or sign up with</span>
                    </div>
                    
                    <div class="social-login">
                        <button type="button" class="btn btn-google">
                            <img src="{{ asset('myprojectPic/Googlelogo.webp') }}" alt="Google logo"> Google
                        </button>
                        <button type="button" class="btn btn-linkedin">
                            <img src="{{ asset('myprojectPic/LinkedInLogo.png') }}" alt="LinkedIn logo"> LinkedIn
                        </button>
                    </div>
                    
                    <div class="auth-footer">
                        Already have an account? <a href="login.html">Login here</a>
                    </div>
                </form>
            </div>
            
            <div class="auth-hero">
                <img src="{{ asset('myprojectPic/PersonalizedRoadmap.png') }}" alt="Graduates celebrating">
                <div class="auth-features">
                    <div class="feature">
                        <i class="fas fa-road"></i>
                        <h3>Personalized Roadmap</h3>
                        <p>Get step-by-step guidance to your dream career</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-bullseye"></i>
                        <h3>Job Fit Scoring</h3>
                        <p>See how well you match potential opportunities</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-network-wired"></i>
                        <h3>Employer Network</h3>
                        <p>Connect directly with companies seeking graduates</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>