
<?php
require_once 'config/database.php';
include 'includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// In a real application, you would fetch based on logged-in user
// For this demo, we'll show empty state or sample data

$db->close();
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-star"></i> My Favorites</h2>
            <p>Your saved trials, publications, experts, and forum topics</p>
        </div>
        
        <!-- Tabs -->
        <div style="display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 2px solid var(--light-gray); flex-wrap: wrap;">
            <button class="tab-btn active" onclick="switchTab('trials')" style="padding: 1rem 1.5rem; background: none; border: none; border-bottom: 3px solid var(--primary-black); font-weight: 600; cursor: pointer;">
                <i class="fas fa-flask"></i> Clinical Trials
            </button>
            <button class="tab-btn" onclick="switchTab('experts')" style="padding: 1rem 1.5rem; background: none; border: none; border-bottom: 3px solid transparent; font-weight: 600; cursor: pointer; color: var(--accent-gray);">
                <i class="fas fa-user-md"></i> Experts
            </button>
            <button class="tab-btn" onclick="switchTab('publications')" style="padding: 1rem 1.5rem; background: none; border: none; border-bottom: 3px solid transparent; font-weight: 600; cursor: pointer; color: var(--accent-gray);">
                <i class="fas fa-book"></i> Publications
            </button>
            <button class="tab-btn" onclick="switchTab('forums')" style="padding: 1rem 1.5rem; background: none; border: none; border-bottom: 3px solid transparent; font-weight: 600; cursor: pointer; color: var(--accent-gray);">
                <i class="fas fa-comments"></i> Forum Topics
            </button>
        </div>
        
        <!-- Tab Content -->
        <div id="trials-tab" class="tab-content">
            <div class="card" style="text-align: center; padding: 3rem;">
                <div style="width: 100px; height: 100px; background: var(--secondary-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-star" style="font-size: 2.5rem; color: var(--accent-gray);"></i>
                </div>
                <h3 style="margin-bottom: 1rem;">No Saved Trials Yet</h3>
                <p style="color: var(--accent-gray); margin-bottom: 1.5rem;">
                    Start exploring clinical trials and save the ones that interest you
                </p>
                <a href="clinical-trials.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> Browse Clinical Trials
                </a>
            </div>
        </div>
        
        <div id="experts-tab" class="tab-content" style="display: none;">
            <div class="card" style="text-align: center; padding: 3rem;">
                <div style="width: 100px; height: 100px; background: var(--secondary-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-user-md" style="font-size: 2.5rem; color: var(--accent-gray);"></i>
                </div>
                <h3 style="margin-bottom: 1rem;">No Saved Experts Yet</h3>
                <p style="color: var(--accent-gray); margin-bottom: 1.5rem;">
                    Connect with medical experts and save them for future reference
                </p>
                <a href="experts.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> Browse Medical Experts
                </a>
            </div>
        </div>
        
        <div id="publications-tab" class="tab-content" style="display: none;">
            <div class="card" style="text-align: center; padding: 3rem;">
                <div style="width: 100px; height: 100px; background: var(--secondary-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-book" style="font-size: 2.5rem; color: var(--accent-gray);"></i>
                </div>
                <h3 style="margin-bottom: 1rem;">No Saved Publications Yet</h3>
                <p style="color: var(--accent-gray); margin-bottom: 1.5rem;">
                    Discover research papers and save them to your reading list
                </p>
                <a href="publications.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> Browse Publications
                </a>
            </div>
        </div>
        
        <div id="forums-tab" class="tab-content" style="display: none;">
            <div class="card" style="text-align: center; padding: 3rem;">
                <div style="width: 100px; height: 100px; background: var(--secondary-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                    <i class="fas fa-comments" style="font-size: 2.5rem; color: var(--accent-gray);"></i>
                </div>
                <h3 style="margin-bottom: 1rem;">No Saved Topics Yet</h3>
                <p style="color: var(--accent-gray); margin-bottom: 1.5rem;">
                    Follow interesting forum discussions to stay updated
                </p>
                <a href="forums.php" class="btn btn-primary">
                    <i class="fas fa-search"></i> Browse Forums
                </a>
            </div>
        </div>
    </div>
</section>

<script>
function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // Remove active class from all buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.style.borderBottomColor = 'transparent';
        btn.style.color = 'var(--accent-gray)';
        btn.classList.remove('active');
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').style.display = 'block';
    
    // Add active class to clicked button
    event.target.closest('.tab-btn').style.borderBottomColor = 'var(--primary-black)';
    event.target.closest('.tab-btn').style.color = 'var(--primary-black)';
    event.target.closest('.tab-btn').classList.add('active');
}
</script>

<?php include 'includes/footer.php'; ?>
