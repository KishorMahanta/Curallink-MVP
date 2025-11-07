<?php
require_once 'config/database.php';
include 'includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Fetch stats
$patients_query = "SELECT COUNT(*) as count FROM patients";
$trials_query = "SELECT COUNT(*) as count FROM clinical_trials";
$publications_query = "SELECT COUNT(*) as count FROM publications";

$patients_count = $conn->query($patients_query)->fetch_assoc()['count'];
$trials_count = $conn->query($trials_query)->fetch_assoc()['count'];
$publications_count = $conn->query($publications_query)->fetch_assoc()['count'];

// Fetch recent publications
$recent_publications = $conn->query("SELECT * FROM publications ORDER BY publication_date DESC LIMIT 5");

$db->close();
?>

<div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-microscope"></i> Researcher Portal</h2>
            <p style="color: var(--accent-gray); font-size: 0.9rem;">Welcome back!</p>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="researcher-dashboard.php" class="active">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="clinical-trials.php">
                    <i class="fas fa-flask"></i> Manage Trials
                </a>
            </li>
            <li>
                <a href="publications.php">
                    <i class="fas fa-book"></i> Publications
                </a>
            </li>
            <li>
                <a href="experts.php">
                    <i class="fas fa-users"></i> Collaborators
                </a>
            </li>
            <li>
                <a href="forums.php">
                    <i class="fas fa-comments"></i> Forums
                </a>
            </li>
            <li>
                <a href="#" style="margin-top: 2rem; background: var(--primary-black); color: var(--primary-white);">
                    <i class="fas fa-plus"></i> Create New Trial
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
            <h1>Researcher Dashboard</h1>
            <p style="color: var(--accent-gray);">Manage your research activities and connect with patients</p>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Registered Patients</h3>
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo $patients_count; ?></div>
                <p style="color: #28a745; font-size: 0.9rem; margin-top: 0.5rem;">
                    <i class="fas fa-arrow-up"></i> +12% this month
                </p>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Active Trials</h3>
                    <i class="fas fa-flask"></i>
                </div>
                <div class="stat-value"><?php echo $trials_count; ?></div>
                <a href="clinical-trials.php" style="color: var(--accent-gray); font-size: 0.9rem; text-decoration: underline;">Manage trials</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Publications</h3>
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-value"><?php echo $publications_count; ?></div>
                <a href="publications.php" style="color: var(--accent-gray); font-size: 0.9rem; text-decoration: underline;">View all</a>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Collaborations</h3>
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="stat-value">24</div>
                <p style="color: var(--accent-gray); font-size: 0.9rem; margin-top: 0.5rem;">Active connections</p>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="cards-grid" style="margin-bottom: 2rem;">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-plus-circle"></i>
                </div>
                <h3>Create Clinical Trial</h3>
                <p>Launch a new clinical trial and start recruiting participants.</p>
                <a href="#" class="btn btn-primary">Get Started</a>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-upload"></i>
                </div>
                <h3>Publish Research</h3>
                <p>Share your latest findings with the medical community.</p>
                <a href="#" class="btn btn-primary">Upload Paper</a>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>View Analytics</h3>
                <p>Track engagement and reach of your research activities.</p>
                <a href="#" class="btn btn-primary">View Reports</a>
            </div>
        </div>
        
        <!-- Recent Publications -->
        <div class="table-container">
            <div style="padding: 1.5rem; border-bottom: 1px solid var(--light-gray);">
                <h3><i class="fas fa-book"></i> Recent Publications</h3>
                <p style="color: var(--accent-gray); font-size: 0.9rem; margin-top: 0.5rem;">Latest research papers and findings</p>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Authors</th>
                        <th>Journal</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($pub = $recent_publications->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($pub['title']); ?></strong>
                            <br>
                            <small style="color: var(--accent-gray);">
                                DOI: <?php echo htmlspecialchars($pub['doi']); ?>
                            </small>
                        </td>
                        <td><?php echo htmlspecialchars($pub['authors']); ?></td>
                        <td><?php echo htmlspecialchars($pub['journal']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($pub['publication_date'])); ?></td>
                        <td>
                            <a href="publications.php#pub-<?php echo $pub['id']; ?>" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">
                                <i class="fas fa-eye"></i> View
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