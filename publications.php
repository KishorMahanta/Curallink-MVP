<?php
require_once 'config/database.php';
include 'includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Fetch all publications
$publications = $conn->query("SELECT * FROM publications ORDER BY publication_date DESC");

$db->close();
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-book"></i> Medical Publications</h2>
            <p>Explore the latest research papers and medical findings</p>
        </div>
        
        <!-- Search Bar -->
        <div style="max-width: 600px; margin: 0 auto 3rem;">
            <div style="position: relative;">
                <input type="text" id="pubSearch" placeholder="Search by title, authors, or journal..." 
                       style="width: 100%; padding: 1rem 1rem 1rem 3rem; border: 2px solid var(--light-gray); border-radius: 50px; font-size: 1rem;">
                <i class="fas fa-search" style="position: absolute; left: 1.2rem; top: 50%; transform: translateY(-50%); color: var(--accent-gray);"></i>
            </div>
        </div>
        
        <!-- Publications List -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            <?php while ($pub = $publications->fetch_assoc()): ?>
            <div class="card pub-card" id="pub-<?php echo $pub['id']; ?>">
                <div style="display: flex; gap: 1.5rem; align-items: start;">
                    <div class="card-icon" style="flex-shrink: 0;">
                        <i class="fas fa-file-medical"></i>
                    </div>
                    
                    <div style="flex: 1;">
                        <h3 style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($pub['title']); ?></h3>
                        
                        <p style="color: var(--accent-gray); margin-bottom: 0.5rem;">
                            <i class="fas fa-users"></i> <strong>Authors:</strong> <?php echo htmlspecialchars($pub['authors']); ?>
                        </p>
                        
                        <p style="color: var(--accent-gray); margin-bottom: 0.5rem;">
                            <i class="fas fa-book-open"></i> <strong>Journal:</strong> <?php echo htmlspecialchars($pub['journal']); ?>
                        </p>
                        
                        <p style="color: var(--accent-gray); margin-bottom: 1rem;">
                            <i class="fas fa-calendar"></i> <strong>Published:</strong> <?php echo date('F d, Y', strtotime($pub['publication_date'])); ?>
                            <span style="margin-left: 1rem;">
                                <i class="fas fa-link"></i> <strong>DOI:</strong> <?php echo htmlspecialchars($pub['doi']); ?>
                            </span>
                        </p>
                        
                        <p style="color: var(--accent-gray); margin-bottom: 1.5rem; line-height: 1.6;">
                            <?php echo htmlspecialchars($pub['abstract']); ?>
                        </p>
                        
                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                            <button class="btn btn-primary">
                                <i class="fas fa-external-link-alt"></i> Read Full Paper
                            </button>
                            <button class="btn btn-secondary" style="border: 2px solid var(--primary-black); color: var(--primary-black);">
                                <i class="fas fa-download"></i> Download PDF
                            </button>
                            <button class="favorite-btn btn btn-secondary" style="border: 2px solid var(--primary-black); color: var(--primary-black);" 
                                    onclick="toggleFavorite('publication', <?php echo $pub['id']; ?>)">
                                <i class="far fa-star"></i> Save
                            </button>
                            <button class="btn btn-secondary" style="border: 2px solid var(--primary-black); color: var(--primary-black);">
                                <i class="fas fa-share"></i> Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<script>
// Search functionality
document.getElementById('pubSearch').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const cards = document.querySelectorAll('.pub-card');
    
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