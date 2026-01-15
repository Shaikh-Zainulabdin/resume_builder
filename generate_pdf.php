<?php
ob_start(); // Start output buffering
session_start();

include("database.php");
require_once __DIR__ . "/TCPDF/tcpdf.php";

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['resume_id'])) {
    die("Invalid resume ID");
}

$resume_id = $_GET['resume_id'];

// Fetch resume details from the database
$stmt = $conn->prepare("SELECT * FROM resumes WHERE id = ?");
if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("i", $resume_id);
if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Resume not found.");
}

$resume = $result->fetch_assoc();

// Function to safely get values from the database
function safe_value($array, $key) {
    return isset($array[$key]) ? nl2br(htmlspecialchars($array[$key])) : "Not provided";
}

// Create new PDF instance
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor(safe_value($resume, 'full_name'));
$pdf->SetTitle("Resume - " . safe_value($resume, 'full_name'));
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();
$pdf->setImageScale(1.25);

// Set colors - darker blue scheme
$darkBlue = '#0F2027';  // Dark blue for headings
$mediumBlue = '#203A43'; // Medium blue for accents
$lightBg = '#f8f9fa';    // Light background

// Add resume details to PDF with new formatting
$html = '
<style>
    .header {
        color: '.$darkBlue.';
        text-align: center;
        margin-bottom: 15px;
    }
    .contact-info {
        margin-bottom: 20px;
    }
    .left-col {
        width: 50%;
        float: left;
    }
    .right-col {
        width: 50%;
        float: right;
        text-align: right;
    }
    .section {
        margin-bottom: 15px;
        clear: both;
    }
    .section-title {
        color: '.$darkBlue.';
        border-bottom: 1px solid '.$mediumBlue.';
        padding-bottom: 3px;
        margin-bottom: 5px;
    }
</style>

<h1 class="header">' . safe_value($resume, 'full_name') . '</h1>';

// Add profile image if it exists
if (!empty($resume['profile_image']) && file_exists("uploads/" . $resume['profile_image'])) {
    $html .= '<div style="text-align:center; margin-bottom: 20px;">
                <img src="uploads/' . $resume['profile_image'] . '" width="120" height="120" style="border-radius: 50%; border: 3px solid '.$mediumBlue.';">
              </div>';
}

// Contact info in two columns - properly aligned
$html .= '
<div style="width:100%; margin-bottom:20px;">
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <td style="width:50%; vertical-align:top; padding-right:20px;">
                <p><strong>Email:</strong> ' . safe_value($resume, 'email') . '</p>
                <p><strong>Phone:</strong> ' . safe_value($resume, 'phone') . '</p>
            </td>
            <td style="width:50%; vertical-align:top; text-align:right; padding-left:20px;">
                <p><strong>Job Title:</strong> ' . safe_value($resume, 'job_title') . '</p>
                <p><strong>Address:</strong> ' . nl2br(safe_value($resume, 'address')) . '</p>
            </td>
        </tr>
    </table>
</div>';

// Add sections in requested order
$sections = [
    'Education' => safe_value($resume, 'education'),
    'Skills' => safe_value($resume, 'skills'),
    'Experience' => safe_value($resume, 'experience'),
    'Internships' => safe_value($resume, 'internships'),
    'Projects' => safe_value($resume, 'projects'),
    'LinkedIn Profile' => safe_value($resume, 'linkedin_profile'),
    'Languages Spoken' => safe_value($resume, 'languages_spoken'),
    'Hobbies & Interests' => safe_value($resume, 'hobbies')
];

foreach ($sections as $title => $content) {
    if (!empty(trim(strip_tags($content)))) {
        $html .= '
        <div class="section">
            <h3 class="section-title">' . $title . '</h3>
            <div>' . $content . '</div>
        </div>';
    }
}

// Write content to PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Clean output buffer before sending PDF
ob_end_clean();

// Output PDF
$pdf->Output("resume_".$resume_id.".pdf", "D"); // Forces download
?>