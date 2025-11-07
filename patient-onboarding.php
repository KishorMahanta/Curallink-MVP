<?php
require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = new Database();
    $conn = $db->getConnection();
    
    $full_name = $db->escape($_POST['full_name']);
    $email = $db->escape($_POST['email']);
    $phone = $db->escape($_POST['phone']);
    $date_of_birth = $db->escape($_POST['date_of_birth']);
    $medical_condition = $db->escape($_POST['medical_condition']);
    
    // Check if email exists
    $check_query = "SELECT id FROM patients WHERE email = '$email'";
    $result = $conn->query($check_query);
    
    if ($result->num_rows > 0) {
        $error = 'Email already registered. Please use a different email.';
    } else {
        $insert_query = "INSERT INTO patients (full_name, email, phone, date_of_birth, medical_condition) 
                        VALUES ('$full_name', '$email', '$phone', '$date_of_birth', '$medical_condition')";
        
        if ($conn->query($insert_query)) {
            $success = 'Registration successful! Redirecting to dashboard...';
            $patient_id = $conn->insert_id;
            // In a real app, you would set a session here
            echo "<script>
                    setTimeout(function() {
                        window.location.href = 'patient-dashboard.php?id=$patient_id';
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
                <i class="fas fa-user-plus"></i> Patient Registration
            </h2>
            <p style="text-align: center; color: var(--accent-gray); margin-bottom: 2rem;">
                Join our community and access clinical trials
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
            
            <form method="POST" action="" id="patientForm">
                <div class="form-group">
                    <label for="full_name">
                        <i class="fas fa-user"></i> Full Name *
                    </label>
                    <input type="text" id="full_name" name="full_name" required 
                           placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i> Email Address *
                    </label>
                    <input type="email" id="email" name="email" required 
                           placeholder="your.email@example.com">
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i> Phone Number
                    </label>
                    <input type="tel" id="phone" name="phone" 
                           placeholder="+1 (555) 123-4567">
                </div>
                
                <div class="form-group">
                    <label for="date_of_birth">
                        <i class="fas fa-calendar"></i> Date of Birth *
                    </label>
                    <input type="date" id="date_of_birth" name="date_of_birth" required>
                </div>
                
                <div class="form-group">
                    <label for="medical_condition">
                        <i class="fas fa-notes-medical"></i> Medical Condition/Interest
                    </label>
                    <textarea id="medical_condition" name="medical_condition" 
                              placeholder="Briefly describe your medical condition or research interests..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-check"></i> Complete Registration
                </button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem; color: var(--accent-gray);">
                Already registered? <a href="patient-dashboard.php" style="color: var(--primary-black); font-weight: 600;">Access Dashboard</a>
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>