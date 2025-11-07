<?php
require_once 'config/database.php';
include 'includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Fetch all clinical trials
$trials = $conn->query("SELECT * FROM clinical_trials ORDER BY created_at DESC");

$db->close();
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-flask"></i> Clinical Trials</h2>
            <p>Find clinical trials that match your condition or research interests</p>
        </div>
        
        <!-- Filter Bar -->
        <div style="background: var(--primary-white); padding: 1.5rem; border-radius: 12px; border: 1px solid var(--light-gray); margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Search</label>
                    <input type="text" id="trialSearch" placeholder="Search trials..." 
                           style="width: 100%; padding: 0.6rem; border: 1px solid var(--light-gray); border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Status</label>
                    <select id="statusFilter" style="width: 100%; padding: 0.6rem; border: 1px solid var(--light-gray); border-radius: 8px;">
                        <option value="">All Status</option>
                        <option value="recruiting">Recruiting</option>
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Location</label>
                    <input type="text" id="locationFilter" placeholder="Enter city or state..." 
                           style="width: 100%; padding: 0.6rem; border: 1px solid var(--light-gray); border-radius: 8px;">
                </div>
            </div>
        </div>
        
        <!-- Trials List -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <?php while ($trial = $trials->fetch_assoc()): ?>
            <div class="card trial-card" id="trial-<?php echo $trial['id']; ?>" style="border-left: 4px solid var(--primary-black);">
                <div style="display: flex; justify-content: between; align-items: start; gap: 1rem; flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 300px;">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                            <h3 style="margin: 0;"><?php echo htmlspecialchars($trial['title']); ?></h3>
                            <?php
                            $badge_class = $trial['status'] == 'recruiting' ? 'badge-success' : 
                                          ($trial['status'] == 'active' ? 'badge-warning' : 'badge-info');
                            ?>
                            <span class="badge <?php echo $badge_class; ?>">
                                <?php echo ucfirst($trial['status']); ?>
                            </span>
                        </div>
                        
                        <p style="color: var(--accent-gray); margin-bottom: 1rem;">
                            <?php echo htmlspecialchars($trial['description']); ?>
                        </p>
                        
                        <div style="display: flex; gap: 2rem; flex-wrap: wrap; color: var(--accent-gray); font-size: 0.95rem;">
                            <div>
                                <i class="fas fa-map-marker-alt"></i>
                                <strong>Location:</strong> <?php echo htmlspecialchars($trial['location']); ?>
                            </div>
                            <div>
                                <i class="fas fa-calendar"></i>
                                <strong>Start:</strong> <?php echo date('M d, Y', strtotime($trial['start_date'])); ?>
                            </div>
                            <div>
                                <i class="fas fa-calendar-check"></i>
                                <strong>End:</strong> <?php echo date('M d, Y', strtotime($trial['end_date'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                        <button class="btn btn-primary">
                            <i class="fas fa-info-circle"></i> Learn More
                        </button>
                        <button class="btn btn-secondary" style="border: 2px solid var(--primary-black); color: var(--primary-black);">
                            <i class="fas fa-user-plus"></i> Enroll
                        </button>
                        <button class="favorite-btn btn btn-secondary" style="border: 2px solid var(--primary-black); color: var(--primary-black);" 
                                onclick="toggleFavorite('trial', <?php echo $trial['id']; ?>)">
                            <i class="far fa-star"></i> Save
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<script>
// Filter functionality
const searchInput = document.getElementById('trialSearch');
const statusFilter = document.getElementById('statusFilter');
const locationFilter = document.getElementById('locationFilter');
const trialCards = document.querySelectorAll('.trial-card');

function filterTrials() {
    const searchTerm = searchInput.value.toLowerCase();
    const statusValue = statusFilter.value.toLowerCase();
    const locationValue = locationFilter.value.toLowerCase();
    
    trialCards.forEach(card => {
        const text = card.textContent.toLowerCase();
        const matchesSearch = text.includes(searchTerm);
        const matchesStatus = !statusValue || text.includes(statusValue);
        const matchesLocation = !locationValue || text.includes(locationValue);
        
        if (matchesSearch && matchesStatus && matchesLocation) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

searchInput.addEventListener('input', filterTrials);
statusFilter.addEventListener('change', filterTrials);
locationFilter.addEventListener('input', filterTrials);
</script>

<?php include 'includes/footer.php'; ?>