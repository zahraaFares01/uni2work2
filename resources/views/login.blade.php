<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Uni2Work+</title>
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
                <li><a href="register.html">Register</a></li>
            </ul>
        </div>
    </nav>

    <!-- Login Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-card">
                <div class="auth-header">
                    <h1>Welcome Back!</h1>
                    <p>Sign in to access your personalized career dashboard</p>
                </div>
                
                <form id="loginForm" class="auth-form">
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
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                            <button type="button" class="toggle-password" aria-label="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" name="remember"> Remember me
                            </label>
                            <a href="#" class="forgot-password">Forgot password?</a>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                    
                    <div class="auth-divider">
                        <span>or continue with</span>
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
                        Don't have an account? <a href="register.html">Register here</a>
                    </div>
                </form>
            </div>
            
            <div class="auth-hero">
                <img src="{{ asset('myprojectPic/PersonalizedRoadmap.png') }}" alt="Student accessing career dashboard">
                <div class="auth-features">
                    <div class="feature">
                        <i class="fas fa-bullseye"></i>
                        <h3>Personalized Roadmap</h3>
                        <p>Get back to your customized career plan</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-bell"></i>
                        <h3>New Job Matches</h3>
                        <p>Check your latest job recommendations</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-chart-line"></i>
                        <h3>Track Progress</h3>
                        <p>See how your Job Fit Score has improved</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>