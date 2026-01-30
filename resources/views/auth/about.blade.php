<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Our Story</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1552664730-d307ca884978');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 30px;
        }
        .card-hover {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .team-member {
            text-align: center;
            padding: 30px;
        }
        .team-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid #f8f9fa;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .footer {
            background: #2c3e50;
            color: white;
            padding: 50px 0;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-rocket me-2"></i>MyApp
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/registration">Register</a>
                <a class="nav-link" href="/login">Login</a>
                <a class="nav-link active" href="/about">About</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">About Our Platform</h1>
            <p class="lead mb-4">Building the future of web applications with cutting-edge technology and user-centric design.</p>
            <a href="/registration" class="btn btn-light btn-lg">Join Us Today</a>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5">
                    <h2 class="fw-bold mb-4">Our Mission</h2>
                    <p class="lead mb-4">To empower developers and businesses with intuitive, scalable, and secure web solutions that drive growth and innovation.</p>
                    <p>Founded in 2023, we've been dedicated to simplifying web development while maintaining the highest standards of quality and performance.</p>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1551650975-87deedd944c3" class="img-fluid rounded" alt="Our Team">
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Why Choose Us</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card card-hover h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h4 class="fw-bold">Security First</h4>
                            <p>Enterprise-grade security with encryption and regular audits to protect your data.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card card-hover h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-bolt"></i>
                            </div>
                            <h4 class="fw-bold">High Performance</h4>
                            <p>Optimized for speed and scalability to handle millions of requests effortlessly.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card card-hover h-100">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h4 class="fw-bold">24/7 Support</h4>
                            <p>Round-the-clock customer support to ensure your success at every step.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Meet Our Team</h2>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="team-member">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="team-img" alt="Team Member">
                        <h5>Alex Johnson</h5>
                        <p class="text-muted">Lead Developer</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="team-member">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="team-img" alt="Team Member">
                        <h5>Sarah Williams</h5>
                        <p class="text-muted">UI/UX Designer</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="team-member">
                        <img src="https://randomuser.me/api/portraits/men/67.jpg" class="team-img" alt="Team Member">
                        <h5>Michael Chen</h5>
                        <p class="text-muted">DevOps Engineer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h4>MyApp</h4>
                    <p>Building amazing web experiences since 2023.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h4>Quick Links</h4>
                    <ul class="list-unstyled">
                        <li><a href="/registration" class="text-white text-decoration-none">Register</a></li>
                        <li><a href="/login" class="text-white text-decoration-none">Login</a></li>
                        <li><a href="/about" class="text-white text-decoration-none">About</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h4>Contact</h4>
                    <p><i class="fas fa-envelope me-2"></i> contact@myapp.com</p>
                    <p><i class="fas fa-phone me-2"></i> +1 (555) 123-4567</p>
                </div>
            </div>
            <hr class="bg-white">
            <p class="text-center mb-0">© 2023 MyApp. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>