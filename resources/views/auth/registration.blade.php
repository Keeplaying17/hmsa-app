<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Our Clothing brand Community | Registration</title>
    
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('registrationcss/css/style.css') }}">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f0c29;
            background: linear-gradient(to right, #24243e, #302b63, #0f0c29);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        
        .registration-wrapper {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
        }
        
        .registration-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 75px rgba(0, 0, 0, 0.5);
            display: flex;
            min-height: 700px;
        }
        
        .left-section {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .left-section::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }
        
        .right-section {
            flex: 1.5;
            padding: 60px;
            background: white;
        }
        
        .welcome-title {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .welcome-text {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 40px;
        }
        
        .features-list {
            list-style: none;
            padding: 0;
        }
        
        .features-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .features-list i {
            margin-right: 12px;
            color: #ffd700;
            font-size: 1.2rem;
        }
        
        .form-title {
            color: #2d3436;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .form-subtitle {
            color: #636e72;
            margin-bottom: 40px;
            font-size: 1.1rem;
        }
        
        .input-group-custom {
            margin-bottom: 25px;
        }
        
        .input-group-custom label {
            color: #2d3436;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
            font-size: 0.95rem;
        }
        
        .input-with-icon {
            position: relative;
        }
        
        .input-with-icon i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            z-index: 2;
        }
        
        .input-with-icon input,
        .input-with-icon select,
        .input-with-icon textarea {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .input-with-icon input:focus,
        .input-with-icon select:focus,
        .input-with-icon textarea:focus {
            border-color: #667eea;
            background: white;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        
        .submit-btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 18px 40px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 30px;
            letter-spacing: 0.5px;
        }
        
        .submit-btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(102, 126, 234, 0.4);
        }
        
        .login-link-custom {
            text-align: center;
            margin-top: 30px;
            color: #636e72;
            font-size: 0.95rem;
        }
        
        .login-link-custom a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
        }
        
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 30px 0;
            color: #b2bec3;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dfe6e9;
        }
        
        .divider span {
            padding: 0 15px;
        }
        
        .social-login {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #dfe6e9;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .social-btn.google:hover {
            border-color: #dd4b39;
            color: #dd4b39;
        }
        
        .social-btn.facebook:hover {
            border-color: #3b5998;
            color: #3b5998;
        }
        
        .avatar-group {
            display: flex;
            align-items: center;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.3);
            margin-left: -10px;
        }
        
        .avatar:first-child {
            margin-left: 0;
        }
        
        .avatar-count {
            margin-left: 15px;
            font-weight: 600;
            color: rgba(255,255,255,0.9);
        }
        
        @media (max-width: 992px) {
            .registration-card {
                flex-direction: column;
            }
            .left-section, .right-section {
                padding: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="registration-wrapper">
        <div class="registration-card">
            <div class="left-section">
                <h1 class="welcome-title">Join Our Clothing brand Growing Community</h1>
                <p class="welcome-text">
                    Create an account to unlock exclusive features, connect with like-minded people, 
                    and access premium content tailored just for you.
                </p>
                <ul class="features-list">
                    <li><i class="fas fa-check-circle"></i> Access to premium content</li>
                    <li><i class="fas fa-check-circle"></i> Connect with community members</li>
                    <li><i class="fas fa-check-circle"></i> Personalized recommendations</li>
                    <li><i class="fas fa-check-circle"></i> 24/7 customer support</li>
                    <li><i class="fas fa-check-circle"></i> No hidden fees, ever</li>
                </ul>
                <div class="mt-5">
                    <div class="d-flex align-items-center">
                        <div class="avatar-group me-3">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" class="avatar" alt="User">
                            <img src="https://randomuser.me/api/portraits/men/54.jpg" class="avatar" alt="User">
                            <img src="https://randomuser.me/api/portraits/women/67.jpg" class="avatar" alt="User">
                            <span class="avatar-count">+2.5K joined</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="right-section">
                <h2 class="form-title">Create Account</h2>
                <p class="form-subtitle">Fill in your details to get started</p>
                
                <form action="#" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group-custom">
                                <label for="full_name">Full Name *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="full_name" name="full_name" placeholder="John Doe" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group-custom">
                                <label for="username">Username *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-at"></i>
                                    <input type="text" id="username" name="username" placeholder="johndoe" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="input-group-custom">
                        <label for="email">Email Address *</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" placeholder="hello@example.com" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="input-group-custom">
                                <label for="password">Password *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group-custom">
                                <label for="confirm_password">Confirm Password *</label>
                                <div class="input-with-icon">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="input-group-custom">
                        <label for="occupation">Occupation</label>
                        <div class="input-with-icon">
                            <i class="fas fa-briefcase"></i>
                            <select id="occupation" name="occupation">
                                <option value="">Select your occupation</option>
                                <option value="student">Student</option>
                                <option value="developer">Developer</option>
                                <option value="designer">Designer</option>
                                <option value="manager">Manager</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="input-group-custom">
                        <label for="bio">Short Bio</label>
                        <div class="input-with-icon">
                            <i class="fas fa-pen"></i>
                            <textarea id="bio" name="bio" rows="3" placeholder="Tell us a little about yourself..."></textarea>
                        </div>
                    </div>
                    
                    <div class="input-group-custom">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn-custom">
                        <i class="fas fa-rocket me-2"></i> Launch My Account
                    </button>
                    
                    <div class="divider">
                        <span>Or continue with</span>
                    </div>
                    
                    <div class="social-login">
                        <button type="button" class="social-btn google">
                            <i class="fab fa-google"></i> Google
                        </button>
                        <button type="button" class="social-btn facebook">
                            <i class="fab fa-facebook-f"></i> Facebook
                        </button>
                    </div>
                    
                    <div class="login-link-custom">
                        Already have an account?
                        <a href="/login">Sign in here</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match. Please check and try again.');
                return false;
            }
            
            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters long.');
                return false;
            }
            
            if (!document.getElementById('terms').checked) {
                e.preventDefault();
                alert('Please accept the Terms of Service and Privacy Policy.');
                return false;
            }
            
            alert('Account created successfully! Welcome to our community.')
        });
    </script>
</body>
</html>