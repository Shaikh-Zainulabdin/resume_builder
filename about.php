<?php include('navbar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Resume Builder</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<style>
    body {
        background: linear-gradient(to bottom, #203A43, #2C5364);
        color: white;
        min-height: 100vh;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Navbar (matches your #0F2027) */
    .navbar {
        background: #0F2027 !important;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Hero Section */
    .about-hero {
        padding: 60px 0 40px;
        text-align: center;
    }
    .about-hero h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        background: linear-gradient(to right, #00d2ff, #3a7bd5);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    .about-hero p {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 700px;
        margin: 0 auto;
    }

    /* Features List */
    .features {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 30px;
        margin: 30px auto;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .features li {
        margin-bottom: 10px;
        padding-left: 10px;
        list-style-type: none;
    }
    .features li:before {
        content: "✓";
        color: #00d2ff;
        font-weight: bold;
        margin-right: 10px;
    }

    /* Team Cards */
    .team-card {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 25px;
        margin: 15px 0;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
        text-align: center;
    }
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    .team-card img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #3a7bd5;
        margin-bottom: 15px;
    }
    .team-card h4 {
        color: #00d2ff;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .team-card p {
        opacity: 0.8;
        font-size: 0.9rem;
    }
    .team-social {
        margin-top: 15px;
    }
    .team-social a {
        color: white;
        margin: 0 5px;
        font-size: 1.1rem;
        transition: color 0.3s;
    }
    .team-social a:hover {
        color: #00d2ff;
    }

    /* Footer */
    footer {
        background: rgba(32, 58, 67, 0.9);
        padding: 20px 0;
        margin-top: 60px;
        font-size: 0.9rem;
        opacity: 0.8;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .about-hero h2 { font-size: 2rem; }
        .team-card { margin-bottom: 20px; }
    }
</style>

<body>

<!-- Hero Section -->
<section class="about-hero">
    <div class="container">
        <h2>Crafting Career Success</h2>
        <p>Resume Builder helps you create professional resumes in minutes. Perfect for students, graduates, and professionals alike.</p>
    </div>
</section>

<!-- Features -->
<div class="container">
    <div class="features">
        <h3 class="mb-4" style="color: #00d2ff;">Why Choose Us?</h3>
        <ul>
        <li>Modern and intuitive UI for effortless navigation</li>
<li>Instant PDF download for quick access</li>
<li>Simple and distraction-free resume creation process</li>
<li>Clean, professional layouts for a polished look</li>
<li>Responsive design for seamless use on any device</li>

        </ul>
    </div>
</div>

<!-- Team Section -->
<div class="container mt-5">
    <h3 class="text-center mb-4" style="color: #00d2ff;">Meet Our Team</h3>
    <div class="row">
        <!-- Team Member 1 -->
        <div class="col-md-3">
            <div class="team-card">
                <img src="https://ui-avatars.com/api/?name=Zainul+Shaikh&background=3a7bd5&color=fff" alt="Zainul Abdin Shaikh">
                <h4>Zainul Abdin Shaikh</h4>
                <p>Full Stack Developer</p>
               
                <div class="team-social">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                    <a href="#"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>

        <!-- Team Member 2 -->
        <div class="col-md-3">
            <div class="team-card">
                <img src="https://ui-avatars.com/api/?name=Rozina+Shaikh&background=3a7bd5&color=fff" alt="Rozina Shaikh">
                <h4>Rozina Shaikh</h4>
                <p>UI/UX Designer</p>
               
                <div class="team-social">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-dribbble"></i></a>
                    <a href="#"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>

        <!-- Team Member 3 -->
        <div class="col-md-3">
            <div class="team-card">
                <img src="https://ui-avatars.com/api/?name=Hassan+Shah&background=3a7bd5&color=fff" alt="Hassan Shah">
                <h4>Hassan Shah</h4>
                <p>Documentation Lead</p>
               
                <div class="team-social">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                    <a href="#"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>

        <!-- Team Member 4 -->
        <div class="col-md-3">
            <div class="team-card">
                <img src="https://ui-avatars.com/api/?name=Yuvraj+Singh&background=3a7bd5&color=fff" alt="Yuvraj Singh">
                <h4>Yuvraj Singh</h4>
               <p>Quality Assurance Tester</p>
                <div class="team-social">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-codepen"></i></a>
                    <a href="#"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center">
    <div class="container">
        <p>&copy; 2025 <strong>ResumeCraft</strong> | All Rights Reserved</p>
    </div>
</footer>

</body>
</html>