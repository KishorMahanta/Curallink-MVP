

<?php include 'includes/header.php'; ?>

<section class="section" style="min-height: 60vh; display: flex; align-items: center;">
    <div class="container">
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <div style="width: 150px; height: 150px; background: var(--secondary-white); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 2rem;">
                <i class="fas fa-exclamation-triangle" style="font-size: 4rem; color: var(--accent-gray);"></i>
            </div>
            
            <h1 style="font-size: 4rem; margin-bottom: 1rem;">404</h1>
            <h2 style="margin-bottom: 1rem;">Page Not Found</h2>
            <p style="color: var(--accent-gray); margin-bottom: 2rem; font-size: 1.1rem;">
                The page you're looking for doesn't exist or has been moved.
            </p>
            
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Go Home
                </a>
                <a href="clinical-trials.php" class="btn btn-secondary" style="border: 2px solid var(--primary-black); color: var(--primary-black);">
                    <i class="fas fa-flask"></i> Browse Trials
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
