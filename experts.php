<?php
require_once 'config/database.php';
include 'includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Fetch all experts
$experts = $conn->query("SELECT * FROM experts ORDER BY name ASC");

$db->close();
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-user-md"></i> Medical Experts</h2>
            <p>Connect with leading researchers and medical professionals</p>
        </div>
        
        <!-- Search Bar -->
        <div style="max-width: 600px; margin: 0 auto 3rem;">
            <div style="position: relative;">
                <input type="text" id="expertSearch" placeholder="Search by name, specialization, or institution..." 
                       style="width: 100%; padding: 1rem 1rem 1rem 3rem; border: 2px solid var(--light-gray); border-radius: 50px; font-size: 1rem;">
                <i class="fas fa-search" style="position: absolute; left: 1.2rem; top: 50%; transform: translateY(-50%); color: var(--accent-gray);"></i>
            </div>
        </div>
        
        <!-- Experts Grid -->
        <div class="cards-grid">
            <?php while ($expert = $experts->fetch_assoc()): ?>
            <div class="card expert-card" style="text-align: center;">
                <div style="width: 120px; height: 120px; margin: 0 auto 1rem; border-radius: 50%; overflow: hidden; border: 4px solid var(--light-gray);">
                    <img src="<?php echo htmlspecialchars($expert['image_url']); ?>" 
                         alt="<?php echo htmlspecialchars($expert['name']); ?>"
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($expert['name']); ?></h3>
                <p style="color: var(--accent-gray); margin-bottom: 0.5rem; font-weight: 600;">
                    <?php echo htmlspecialchars($expert['title']); ?>
                </p>
                <p style="color: var(--accent-gray); font-size: 0.9rem; margin-bottom: 0.5rem;">
                    <i class="fas fa-stethoscope"></i> <?php echo htmlspecialchars($expert['specialization']); ?>
                </p>
                <p style="color: var(--accent-gray); font-size: 0.9rem; margin-bottom: 1rem;">
                    <i class="fas fa-university"></i> <?php echo htmlspecialchars($expert['institution']); ?>
                </p>
                
                <p style="color: var(--accent-gray); margin-bottom: 1.5rem; font-size: 0.95rem;">
                    <?php echo substr(htmlspecialchars($expert['bio']), 0, 100); ?>...
                </p>
                
                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                    <button class="btn btn-primary" style="padding: 0.6rem 1.2rem;">
                        <i class="fas fa-envelope"></i> Contact
                    </button>
                    <button class="favorite-btn btn btn-secondary" style="padding: 0.6rem 1rem; border: 2px solid var(--primary-black); color: var(--primary-black);" 
                            onclick="toggleFavorite('expert', <?php echo $expert['id']; ?>)">
                        <i class="far fa-star"></i>
                    </button>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<script>
// Search functionality
document.getElementById('expertSearch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const cards = document.querySelectorAll('.expert-card');
    
    cards.forEach(card => {
        const text = card.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>