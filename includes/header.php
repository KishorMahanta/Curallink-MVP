<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CuraLink - Connecting Patients with Medical Research">
    <title>CuraLink - Medical Research Platform</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🏥</text></svg>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="index.php" class="logo">
                    <i class="fas fa-heartbeat"></i>
                    <span>CuraLink</span>
                </a>
                
                <button class="mobile-toggle" id="mobileToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="nav-menu" id="navMenu">
                    <a href="index.php" class="nav-link <?php echo $current_page == 'index' ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="experts.php" class="nav-link <?php echo $current_page == 'experts' ? 'active' : ''; ?>">
                        <i class="fas fa-user-md"></i> Experts
                    </a>
                    <a href="clinical-trials.php" class="nav-link <?php echo $current_page == 'clinical-trials' ? 'active' : ''; ?>">
                        <i class="fas fa-flask"></i> Clinical Trials
                    </a>
                    <a href="publications.php" class="nav-link <?php echo $current_page == 'publications' ? 'active' : ''; ?>">
                        <i class="fas fa-book"></i> Publications
                    </a>
                    <a href="forums.php" class="nav-link <?php echo $current_page == 'forums' ? 'active' : ''; ?>">
                        <i class="fas fa-comments"></i> Forums
                    </a>
                    <a href="favorites.php" class="nav-link <?php echo $current_page == 'favorites' ? 'active' : ''; ?>">
                        <i class="fas fa-star"></i> Favorites
                    </a>
                </div>
            </div>
        </div>
    </nav>