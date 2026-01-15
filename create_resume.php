<?php
ob_start(); // Start output buffering

include("database.php");

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Initialize all fields with empty strings as fallback
    $full_name = $_POST["full_name"] ?? '';
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $address = $_POST["address"] ?? '';
    $job_title = $_POST["job_title"] ?? '';
    $education = $_POST["education"] ?? '';
    $experience = $_POST["experience"] ?? '';
    $skills = $_POST["skills"] ?? '';
    $hobbies = $_POST["hobbies"] ?? '';
    $internships = $_POST["internships"] ?? '';
    $projects = $_POST["projects"] ?? '';
    $languages_spoken = $_POST["languages_spoken"] ?? '';
    $linkedin_profile = $_POST["linkedin_profile"] ?? '';
    $profile_image = '';

    // Handle file upload
    if (!empty($_FILES["profile_image"]["name"])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $image_name = time() . "_" . basename($_FILES["profile_image"]["name"]);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $target_file)) {
            $profile_image = $image_name;
        } else {
            // Log upload error but don't stop execution
            error_log("File upload failed: " . $_FILES["profile_image"]["error"]);
        }
    }

    // Insert into database
    $stmt = $conn->prepare("INSERT INTO resumes (full_name, email, phone, address, job_title, education, experience, skills, hobbies, internships, projects, languages_spoken, linkedin_profile, profile_image) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }
    
    $stmt->bind_param("ssssssssssssss", 
        $full_name,
        $email,
        $phone,
        $address,
        $job_title,
        $education,
        $experience,
        $skills,
        $hobbies,
        $internships,
        $projects,
        $languages_spoken,
        $linkedin_profile,
        $profile_image
    );

    if ($stmt->execute()) {
        $resume_id = $stmt->insert_id;
        header("Location: generate_pdf.php?resume_id=" . $resume_id);
        exit();
    } else {
        die("Error saving resume: " . $stmt->error);
    }
}

// Now include navbar.php (AFTER PHP logic to avoid premature output)
include('navbar.php'); 

ob_end_flush(); // Flush output buffer
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Your Professional Resume</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
        --primary-gradient: linear-gradient(to right, #00d2ff, #3a7bd5);
        --dark-gradient: linear-gradient(to bottom, #203A43, #2C5364);
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
    }
    
    body {
        background: var(--dark-gradient);
        color: white;
        min-height: 100vh;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    /* Hero Section */
    .create-hero {
        text-align: center;
        padding: 60px 20px;
        position: relative;
    }
    
    .create-hero h1 {
        font-size: 2.8rem;
        font-weight: 700;
        margin-bottom: 20px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .create-hero p {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 700px;
        margin: 0 auto 30px;
    }
    
    /* Form Container */
    .form-container {
        background: var(--glass-bg);
        backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        padding: 40px;
        margin: 0 auto 60px;
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
        max-width: 900px;
    }
    
    /* Form Elements */
    .form-label {
        font-weight: 600;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }
    
    .form-label i {
        margin-right: 10px;
        color: #00d2ff;
        font-size: 1.1rem;
    }
    
    .form-control, .form-select, .form-file {
        background: rgba(255,255,255,0.1);
        border: 1px solid var(--glass-border);
        color: white;
        padding: 12px 15px;
        border-radius: 8px;
        transition: all 0.3s;
    }
    
    .form-control:focus, .form-select:focus {
        background: rgba(255,255,255,0.2);
        border-color: #00d2ff;
        box-shadow: 0 0 0 0.25rem rgba(0, 210, 255, 0.25);
        color: white;
    }
    
    .form-control::placeholder {
        color: rgba(255,255,255,0.5);
    }
    
    /* File Upload Customization */
    .form-file {
        position: relative;
        overflow: hidden;
    }
    
    .form-file-input {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }
    
    .form-file-label {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        background: rgba(0,0,0,0.2);
        border-radius: 8px;
        transition: all 0.3s;
    }
    
    .form-file-label:hover {
        background: rgba(0,0,0,0.3);
    }
    
    /* Submit Button */
    .btn-create {
        background: var(--primary-gradient);
        border: none;
        padding: 15px;
        font-size: 1.1rem;
        font-weight: 600;
        border-radius: 8px;
        color: white;
        margin-top: 20px;
        transition: all 0.3s;
        width: 100%;
    }
    
    .btn-create:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,210,255,0.3);
    }
    
    /* Form Sections */
    .form-section {
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .form-section h3 {
        color: #00d2ff;
        margin-bottom: 25px;
        padding-bottom: 10px;
        border-bottom: 2px solid rgba(0,210,255,0.3);
        display: flex;
        align-items: center;
    }
    
    .form-section h3 i {
        margin-right: 10px;
    }
    
    /* Character Counter */
    .char-counter {
        font-size: 0.8rem;
        text-align: right;
        margin-top: 5px;
        opacity: 0.7;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .create-hero h1 { font-size: 2.2rem; }
        .form-container { padding: 25px; }
    }
    </style>
</head>
<body>

<!-- Hero Section -->
<section class="create-hero">
    <div class="container">
        <h1>Craft Your Perfect Resume</h1>
        <p>Fill in your details below and we'll create a professional, recruiter-approved resume for you</p>
    </div>
</section>

<!-- Main Form -->
<div class="container">
    <form method="post" enctype="multipart/form-data" class="form-container">
        <!-- Personal Information Section -->
        <div class="form-section">
            <h3><i class="fas fa-user"></i> Personal Information</h3>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label"><i class="fas fa-signature"></i> Full Name</label>
                    <input type="text" name="full_name" class="form-control" placeholder="John Doe" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label"><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" class="form-control" placeholder="john@example.com" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <label class="form-label"><i class="fas fa-phone"></i> Phone</label>
                    <input type="text" name="phone" class="form-control" placeholder="+91 9876543210" required>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label"><i class="fas fa-briefcase"></i> Job Title</label>
                    <input type="text" name="job_title" class="form-control" placeholder="Software Developer">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-map-marker-alt"></i> Address</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Your full address"></textarea>
            </div>
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-image"></i> Profile Photo</label>
                <div class="form-file">
                    <input type="file" name="profile_image" id="profile_image" class="form-file-input">
                    <label for="profile_image" class="form-file-label">
                        <i class="fas fa-cloud-upload-alt me-2"></i>
                        <span id="file-name">Choose a professional photo (optional)</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Professional Information Section -->
        <div class="form-section">
            <h3><i class="fas fa-graduation-cap"></i> Education</h3>
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-university"></i> Education Details</label>
                <textarea name="education" class="form-control" rows="4" placeholder="Example:&#10;B.Tech in Computer Science - MIT (2018-2022)&#10;CGPA: 9.5/10" required></textarea>
                <div class="char-counter"><span id="education-count">0</span>/500 characters</div>
            </div>
            
            <h3><i class="fas fa-briefcase"></i> Work Experience</h3>
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-building"></i> Professional Experience</label>
                <textarea name="experience" class="form-control" rows="4" placeholder="Example:&#10;Software Developer at ABC Corp (2022-Present)&#10;- Developed web applications using PHP and MySQL&#10;- Led a team of 3 junior developers" required></textarea>
                <div class="char-counter"><span id="experience-count">0</span>/1000 characters</div>
            </div>
            
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-laptop-code"></i> Internships</label>
                <textarea name="internships" class="form-control" rows="3" placeholder="Example:&#10;Summer Intern at XYZ Tech (Jun-Aug 2021)&#10;- Worked on frontend development using React"></textarea>
                <div class="char-counter"><span id="internships-count">0</span>/500 characters</div>
            </div>
        </div>

        <!-- Skills & Projects Section -->
        <div class="form-section">
            <h3><i class="fas fa-code"></i> Skills & Projects</h3>
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-tools"></i> Key Skills</label>
                <textarea name="skills" class="form-control" rows="3" placeholder="Example:&#10;- PHP, MySQL, JavaScript&#10;- React, Node.js&#10;- Project Management" required></textarea>
                <div class="char-counter"><span id="skills-count">0</span>/500 characters</div>
            </div>
            
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-project-diagram"></i> Projects</label>
                <textarea name="projects" class="form-control" rows="4" placeholder="Example:&#10;E-commerce Website (2023)&#10;- Built using MERN stack&#10;- Implemented payment gateway integration"></textarea>
                <div class="char-counter"><span id="projects-count">0</span>/800 characters</div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="form-section">
            <h3><i class="fas fa-plus-circle"></i> Additional Information</h3>
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-language"></i> Languages Spoken</label>
                <textarea name="languages_spoken" class="form-control" rows="2" placeholder="Example: English (Fluent), Hindi (Native), Spanish (Basic)"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label"><i class="fas fa-heart"></i> Hobbies & Interests</label>
                <textarea name="hobbies" class="form-control" rows="2" placeholder="Example: Photography, Chess, Open Source Contributions"></textarea>
            </div>
            
            <div class="mb-4">
                <label class="form-label"><i class="fab fa-linkedin"></i> LinkedIn Profile</label>
                <input type="text" name="linkedin_profile" class="form-control" placeholder="https://linkedin.com/in/yourprofile">
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-create">
            <i class="fas fa-file-alt me-2"></i> Generate My Professional Resume
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // File input display
    document.getElementById('profile_image').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Choose a professional photo (optional)';
        document.getElementById('file-name').textContent = fileName;
    });

    // Character counters
    function setupCounter(textareaId, counterId, maxLength) {
        const textarea = document.querySelector(`textarea[name="${textareaId}"]`);
        const counter = document.getElementById(counterId);
        
        textarea.addEventListener('input', function() {
            const count = this.value.length;
            counter.textContent = count;
            
            if (count > maxLength * 0.9) {
                counter.style.color = '#ff6b6b';
            } else {
                counter.style.color = '';
            }
        });
    }

    // Initialize counters
    setupCounter('education', 'education-count', 500);
    setupCounter('experience', 'experience-count', 1000);
    setupCounter('internships', 'internships-count', 500);
    setupCounter('skills', 'skills-count', 500);
    setupCounter('projects', 'projects-count', 800);

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.style.borderColor = '#ff6b6b';
                isValid = false;
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields marked in red.');
        }
    });

    // Reset field borders when user starts typing
    document.querySelectorAll('[required]').forEach(field => {
        field.addEventListener('input', function() {
            this.style.borderColor = '';
        });
    });
</script>
</body>
</html>