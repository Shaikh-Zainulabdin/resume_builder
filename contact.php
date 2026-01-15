<?php include('navbar.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Resume Builder</title>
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

    
.navbar {
    background: #0F2027 !important; /* Fixed to your #0F2027 */
    backdrop-filter: blur(10px);
}

/* Footer (still matches gradient) */
footer {
    background: rgba(32, 58, 67, 0.9) !important; /* #203A43 */
    backdrop-filter: blur(10px);
}

    /* Hero Section */
    .contact-hero {
        padding: 60px 0 40px;
        text-align: center;
    }
    .contact-hero h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        background: linear-gradient(to right, #00d2ff, #3a7bd5);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        display: inline-block;
    }
    .contact-hero p {
        font-size: 1.1rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Contact Card */
    .contact-card {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 30px;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .contact-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }
    .contact-card h4 {
        color: #00d2ff;
        margin-bottom: 20px;
        font-weight: 600;
    }
    .contact-info p {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
    }
    .contact-info i {
        margin-right: 10px;
        color: #3a7bd5;
        font-size: 1.1rem;
    }

    /* Form Styling */
    .form-control {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        padding: 12px 15px;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .form-control:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: #00d2ff;
        box-shadow: 0 0 0 0.25rem rgba(0, 210, 255, 0.25);
        color: white;
    }
    .form-label {
        font-weight: 500;
        margin-bottom: 8px;
        color: #e0e0e0;
    }
    .btn-primary {
        background: linear-gradient(to right, #00d2ff, #3a7bd5);
        border: none;
        padding: 12px;
        font-weight: 600;
        border-radius: 8px;
        transition: all 0.3s;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4);
    }

    /* Footer */
    footer {
        padding: 20px 0;
        margin-top: 60px;
        font-size: 0.9rem;
        opacity: 0.8;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .contact-hero h2 { font-size: 2rem; }
        .contact-card { margin-bottom: 30px; }
    }
</style>

<body>

<!-- Hero Section -->
<section class="contact-hero">
    <div class="container">
        <h2>Get In Touch</h2>
        <p>Have questions or feedback? We'd love to hear from you! Reach out and we'll respond promptly.</p>
    </div>
</section>

<!-- Contact Content -->
<div class="container mt-4 mb-5">
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="contact-card h-100">
                <h4><i class="fas fa-map-marker-alt me-2"></i>Contact Information</h4>
                <div class="contact-info">
                    <p><i class="fas fa-envelope"></i> <strong>Email:</strong> build@resumecraft.in</p>
                    <p><i class="fas fa-phone"></i> <strong>Phone:</strong> +91-98765-43210</p>
                    <p><i class="fas fa-building"></i> <strong>Address:</strong> 201, Skyline Tower, Bandra West, Mumbai - 400050, India.</p>
                </div>
                <div class="mt-4">
                    <h4><i class="fas fa-clock me-2"></i>Working Hours</h4>
                    <p><i class="fas fa-calendar-day"></i> Monday - Friday: 9AM - 6PM</p>
                    <p><i class="fas fa-calendar-weekend"></i> Saturday: 10AM - 4PM</p>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="contact-card">
                <h4><i class="fas fa-paper-plane me-2"></i>Send Us a Message</h4>
                <form action="contact_form.php" method="POST">
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea class="form-control" id="message" name="message" rows="5" placeholder="How can we help you?" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i> Send Message
                    </button>
                </form>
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