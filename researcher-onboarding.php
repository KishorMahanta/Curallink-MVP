<?php
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    
    $full_name = $db->escape($_POST['full_name']);
    $email = $db->escape($_POST['email']);
    $institution = $db->escape($_POST['institution']);
    $specialization = $db->escape($_POST['specialization']);
    $bio = $db->escape($_POST['bio']);
    
    // Check if email exists
    $check_query = "SELECT id FROM researchers WHERE email = '$email'";
    $result = $conn->query($check_query);
    
    if ($result->num_rows > 0) {
        $error = 'Email already registered. Please use a different email.';
    } else {
        $insert_query = "INSERT INTO researchers (full_name, email, institution, specialization, bio) 
                        VALUES ('$full_name', '$email', '$institution', '$specialization', '$bio')";
        
        if ($conn->query($insert_query)) {
            $success = 'Registration successful! Redirecting to dashboard...';
            $researcher_id = $conn->insert_id;
            echo "<script>
                    setTimeout(function() {
                        window.location.href = 'researcher-dashboard.php?id=$researcher_id';
                    }, 2000);
                  </script>";
        } else {
            $error = 'Registration failed. Please try again.';
        }
    }
    
    $db->close();
}

include 'includes/header.php';
?>

<section class="section" style="padding: 40px 0;">
    <div class="container">
        <div class="form-container">
            <h2 style="text-align: center; margin-bottom: 0.5rem;">
                <i class="fas fa-microscope"></i> Researcher Registration
            </h2>
            <p style="text-align: center; color: var(--accent-gray); margin-bottom: 2rem;">
                Join our network of medical research professionals
            </p>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="researcherForm">
                <div class="form-group">
                    <label for="full_name">
                        <i class="fas fa-user"></i> Full Name *
                    </label>
                    <input type="text" id="full_name" name="full_name" required 
                           placeholder="Dr. John Smith">
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Professional Email *
                    </label>
                    <input type="email" id="email" name="email" required 
                           placeholder="researcher@institution.edu">
                </div>
                
                <div class="form-group">
                    <label for="institution">
                        <i class="fas fa-university"></i> Institution/Organization *
                    </label>
                    <input type="text" id="institution" name="institution" required 
                           placeholder="Johns Hopkins University">
                </div>
                
                <div class="form-group">
                    <label for="specialization">
                        <i class="fas fa-stethoscope"></i> Specialization *
                    </label>
                    <select id="specialization" name="specialization" required>
                        <option value="">Select your specialization</option>
                        <option value="Oncology">Oncology</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Neurology">Neurology</option>
                        <option value="Immunology">Immunology</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Endocrinology">Endocrinology</option>
                        <option value="Genetics">Genetics</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="bio">
                        <i class="fas fa-info-circle"></i> Professional Bio
                    </label>
                    <textarea id="bio" name="bio" 
                              placeholder="Share your research interests, experience, and areas of expertise..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-check"></i> Complete Registration
                </button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem; color: var(--accent-gray);">
                Already registered? <a href="researcher-dashboard.php" style="color: var(--primary-black); font-weight: 600;">Access Dashboard</a>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>