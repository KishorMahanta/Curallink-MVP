<?php
require_once 'config/database.php';
include 'includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Fetch stats
$trials_query = "SELECT COUNT(*) as count FROM clinical_trials WHERE status = 'recruiting'";
$publications_query = "SELECT COUNT(*) as count FROM publications";
$experts_query = "SELECT COUNT(*) as count FROM experts";

$trials_count = $conn->query($trials_query)->fetch_assoc()['count'];
$publications_count = $conn->query($publications_query)->fetch_assoc()['count'];
$experts_count = $conn->query($experts_query)->fetch_assoc()['count'];

// Fetch recent trials
$recent_trials = $conn->query("SELECT * FROM clinical_trials ORDER BY created_at DESC LIMIT 5");

$db->close();
?>

<div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-user-circle"></i> Patient Portal</h2>
            <p style="color: var(--accent-gray); font-size: 0.9rem;">Welcome back!</p>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="patient-dashboard.php" class="active">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="clinical-trials.php">
                    <i class="fas fa-flask"></i> Clinical Trials
                </a>
            </li>
            <li>
                <a href="experts.php">
                    <i class="fas fa-user-md"></i> Medical Experts
                </a>
            </li>
            <li>
                <a href="publications.php">
                    <i class="fas fa-book"></i> Publications
                </a>
            </li>
            <li>
                <a href="forums.php">
                    <i class="fas fa-comments"></i> Forums
                </a>
            </li>
            <li>
                <a href="favorites.php">
                    <i class="fas fa-star"></i> My Favorites
                </a>
            </li>
            <li>
                <a href="#" style="color: #dc3545;">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </aside>
    
    <!-- Main Content -->
    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Patient Dashboard</h1>
            <p style="color: var(--accent-gray);">Your personalized medical research hub</p>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Available Trials</h3>
                    <i class="fas fa-flask"></i>
                </div>
                <div class="stat-value"><?php echo $trials_count; ?></div>
                <a href="clinical-trials.php" style="color: var(--accent-gray); font-size: 0.9rem; text-decoration: underline;">View all</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Medical Experts</h3>
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="stat-value"><?php echo $experts_count; ?></div>
                <a href="experts.php" style="color: var(--accent-gray); font-size: 0.9rem; text-decoration: underline;">Connect now</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>New Publications</h3>
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-value"><?php echo $publications_count; ?></div>
                <a href="publications.php" style="color: var(--accent-gray); font-size: 0.9rem; text-decoration: underline;">Read more</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>My Favorites</h3>
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-value">0</div>
                <a href="favorites.php" style="color: var(--accent-gray); font-size: 0.9rem; text-decoration: underline;">Manage</a>
            </div>
        </div>
        
        <!-- Recent Trials -->
        <div class="table-container">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--light-gray);">
                <h3><i class="fas fa-flask"></i> Recent Clinical Trials</h3>
                <p style="color: var(--accent-gray); font-size: 0.9rem; margin-top: 0.5rem;">Latest opportunities matching your interests</p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Trial Name</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Start Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($trial = $recent_trials->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($trial['title']); ?></strong>
                            <br>
                            <small style="color: var(--accent-gray);">
                                <?php echo substr(htmlspecialchars($trial['description']), 0, 80); ?>...
                            </small>
                        </td>
                        <td><?php echo htmlspecialchars($trial['location']); ?></td>
                        <td>
                            <span class="badge badge-success">
                                <?php echo ucfirst($trial['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($trial['start_date'])); ?></td>
                        <td>
                            <a href="clinical-trials.php#trial-<?php echo $trial['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                                <i class="fas fa-info-circle"></i> Details
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>