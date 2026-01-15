<?php include('navbar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Builder - Create Professional Resumes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
    :root {
        --primary-gradient: linear-gradient(to right, #00d2ff, #3a7bd5);
        --dark-gradient: linear-gradient(to bottom, #203A43, #2C5364);
    }
    
    body {
        background: var(--dark-gradient);
        color: white;
        min-height: 100vh;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
    }

    .navbar {
        background: #0F2027 !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Hero Section */
    .hero {
        text-align: center;
        padding: 120px 20px;
        position: relative;
        overflow: hidden;
    }
    
    .hero::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(58,123,213,0.1) 0%, rgba(0,0,0,0) 70%);
        z-index: 0;
        animation: pulse 15s infinite alternate;
    }
    
    @keyframes pulse {
        0% { transform: translate(0, 0); }
        100% { transform: translate(50px, 50px); }
    }
    
    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: fadeInUp 1s ease;
    }
    
    .hero p {
        font-size: 1.3rem;
        opacity: 0.9;
        margin-bottom: 30px;
        animation: fadeInUp 1s 0.2s ease both;
    }
    
    .btn-hero {
        background: var(--primary-gradient);
        border: none;
        padding: 15px 40px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 50px;
        color: white;
        box-shadow: 0 10px 20px rgba(0,210,255,0.3);
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
        animation: fadeInUp 1s 0.4s ease both;
    }
    
    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0,210,255,0.4);
    }
    
    .btn-hero::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, rgba(255,255,255,0.1), rgba(255,255,255,0));
        transform: translateX(-100%);
        transition: transform 0.5s ease;
    }
    
    .btn-hero:hover::after {
        transform: translateX(100%);
    }
    
    /* Features Section */
    .features {
        padding: 80px 0;
    }
    
    .feature-box {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 40px 30px;
        margin: 15px;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.4s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    
    .feature-box::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: var(--primary-gradient);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s ease;
    }
    
    .feature-box:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    
    .feature-box:hover::before {
        transform: scaleX(1);
    }
    
    .feature-icon {
        font-size: 2.5rem;
        margin-bottom: 20px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .feature-box h3 {
        font-weight: 700;
        margin-bottom: 15px;
    }
    
    /* Testimonials */
    .testimonials {
        padding: 60px 0;
        background: rgba(0,0,0,0.1);
    }
    
    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2.5rem;
        }
        .hero p {
            font-size: 1.1rem;
        }
    }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Craft Your Perfect Resume</h1>
            <p>Create a professional, recruiter-approved resume in minutes with our easy-to-use builder and templates.</p>
            <a href="create_resume.php" class="btn btn-hero">
                <i class="fas fa-rocket me-2"></i> Get Started - It's Free
            </a>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-magic"></i>
                        </div>
                        <h3>Easy to Use</h3>
                        <p>Our intuitive interface guides you through creating a professional resume quickly and easily.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-palette"></i>
                        </div>
                        <h3>No Signup Required</h3>
                        <p>Create resumes instantly without registration.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <h3>Instant PDF Download</h3>
                        <p>Save your resume in PDF format with one click, ready to share with employers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <h2 class="text-center mb-5">Trusted by Job Seekers Worldwide</h2>
            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"Landeda my dream job in 2 weeks after using Resume Builder!"</p>
                        <p class="text-muted">- Priya, Marketing Executive</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"The templates are so professional - got compliments from HR!"</p>
                        <p class="text-muted">- Rahul, Software Engineer</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"From blank page to interview-ready in 15 minutes. Amazing!"</p>
                        <p class="text-muted">- Anjali, Recent Graduate</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="feature-box">
                        <div class="feature-icon">
                            <i class="fas fa-quote-left"></i>
                        </div>
                        <p>"The ATS optimization helped me get past automated filters."</p>
                        <p class="text-muted">- Vikram, IT Professional</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Call to Action -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">Ready to Build Your Career?</h2>
            <a href="create_resume.php" class="btn btn-hero btn-lg">
                <i class="fas fa-file-alt me-2"></i> Create My Resume Now
            </a>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add smooth scrolling to all links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Animation on scroll
        function animateOnScroll() {
            const elements = document.querySelectorAll('.feature-box, .testimonials .feature-box');
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;
                
                if(elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        }
        
        // Set initial state
        document.querySelectorAll('.feature-box').forEach(box => {
            box.style.opacity = '0';
            box.style.transform = 'translateY(20px)';
            box.style.transition = 'all 0.6s ease';
        });
        
        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
    </script>
</body>
</html>