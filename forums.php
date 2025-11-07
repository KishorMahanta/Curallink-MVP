<?php
require_once 'config/database.php';
include 'includes/header.php';

$db = new Database();
$conn = $db->getConnection();

// Fetch all forum topics
$topics = $conn->query("SELECT * FROM forum_topics ORDER BY updated_at DESC");

$db->close();
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2><i class="fas fa-comments"></i> Community Forums</h2>
            <p>Connect with patients and researchers, share experiences, and ask questions</p>
        </div>
        
        <!-- Create Topic Button -->
        <div style="margin-bottom: 2rem; text-align: center;">
            <button class="btn btn-primary" style="padding: 1rem 2rem;">
                <i class="fas fa-plus-circle"></i> Create New Topic
            </button>
        </div>
        
        <!-- Forum Topics -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 50%;">Topic</th>
                        <th>Author</th>
                        <th style="text-align: center;">Replies</th>
                        <th style="text-align: center;">Views</th>
                        <th>Last Activity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($topic = $topics->fetch_assoc()): ?>
                    <tr style="cursor: pointer;" onclick="window.location.href='#topic-<?php echo $topic['id']; ?>'">
                        <td>
                            <div style="display: flex; align-items: start; gap: 1rem;">
                                <div style="width: 50px; height: 50px; background: var(--primary-black); color: var(--primary-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <i class="fas fa-<?php echo $topic['author_type'] == 'patient' ? 'user' : 'user-md'; ?>"></i>
                                </div>
                                <div>
                                    <h4 style="margin-bottom: 0.5rem;">
                                        <?php echo htmlspecialchars($topic['title']); ?>
                                    </h4>
                                    <p style="color: var(--accent-gray); font-size: 0.9rem;">
                                        <?php echo substr(htmlspecialchars($topic['content']), 0, 100); ?>...
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <strong><?php echo htmlspecialchars($topic['author_name']); ?></strong>
                            <br>
                            <small style="color: var(--accent-gray);">
                                <?php echo ucfirst($topic['author_type']); ?>
                            </small>
                        </td>
                        <td style="text-align: center;">
                            <strong style="font-size: 1.2rem;"><?php echo $topic['replies_count']; ?></strong>
                            <br>
                            <small style="color: var(--accent-gray);">replies</small>
                        </td>
                        <td style="text-align: center;">
                            <strong style="font-size: 1.2rem;"><?php echo $topic['views_count']; ?></strong>
                            <br>
                            <small style="color: var(--accent-gray);">views</small>
                        </td>
                        <td>
                            <?php 
                            $time_ago = time() - strtotime($topic['updated_at']);
                            if ($time_ago < 3600) {
                                echo floor($time_ago / 60) . ' minutes ago';
                            } elseif ($time_ago < 86400) {
                                echo floor($time_ago / 3600) . ' hours ago';
                            } else {
                                echo floor($time_ago / 86400) . ' days ago';
                            }
                            ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Forum Categories -->
        <div style="margin-top: 3rem;">
            <h3 style="margin-bottom: 1.5rem;">Browse by Category</h3>
            <div class="cards-grid">
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h3>General Questions</h3>
                    <p>Ask anything about clinical trials and research participation</p>
                    <span class="badge badge-info">245 Topics</span>
                </div>
                
                <div class="card">
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Support & Stories</h3>
<p>Share your journey and find support from the community</p>
<span class="badge badge-info">189 Topics</span>
</div>
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <h3>Trial Experiences</h3>
                <p>Discuss your clinical trial experiences and outcomes</p>
                <span class="badge badge-info">156 Topics</span>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-lightbulb"></i>
                </div>
                <h3>Research Updates</h3>
                <p>Latest news and breakthroughs in medical research</p>
                <span class="badge badge-info">98 Topics</span>
            </div>
        </div>
    </div>
</div>
</section>
<?php include 'includes/footer.php'; ?>