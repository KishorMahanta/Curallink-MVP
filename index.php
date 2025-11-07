<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Connecting Patients with <span class="typed-text"></span></h1>
            <p>Empowering patients to participate in groundbreaking medical research and clinical trials. Join our community of hope and innovation.</p>
            <div class="cta-buttons">
                <a href="patient-onboarding.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Join as Patient
                </a>
                <a href="researcher-onboarding.php" class="btn btn-secondary">
                    <i class="fas fa-microscope"></i> Join as Researcher
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>How CuraLink Helps You</h2>
            <p>Comprehensive platform connecting patients with cutting-edge medical research</p>
        </div>
        
        <div class="cards-grid">
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-flask"></i>
                </div>
                <h3>Clinical Trials</h3>
                <p>Access thousands of clinical trials and find opportunities that match your medical condition.</p>
                <a href="clinical-trials.php" class="btn btn-primary">Explore Trials</a>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-user-md"></i>
                </div>
                <h3>Expert Network</h3>
                <p>Connect with leading medical experts and researchers in your field of interest.</p>
                <a href="experts.php" class="btn btn-primary">Meet Experts</a>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3>Latest Research</h3>
                <p>Stay updated with the latest medical publications and breakthrough discoveries.</p>
                <a href="publications.php" class="btn btn-primary">Read Publications</a>
            </div>
            
            <div class="card">
                <div class="card-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3>Community Forums</h3>
                <p>Share experiences, ask questions, and connect with others on similar journeys.</p>
                <a href="forums.php" class="btn btn-primary">Join Discussion</a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="section" style="background: var(--secondary-white);">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Active Trials</h3>
                    <i class="fas fa-flask"></i>
                </div>
                <div class="stat-value">1,247</div>
                <p style="color: var(--accent-gray); margin-top: 0.5rem;">Recruiting now</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Medical Experts</h3>
                    <i class="fas fa-user-md"></i>
                </div>
                <div class="stat-value">543</div>
                <p style="color: var(--accent-gray); margin-top: 0.5rem;">Available to connect</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Publications</h3>
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-value">3,892</div>
                <p style="color: var(--accent-gray); margin-top: 0.5rem;">Research papers</p>
            </div>
            
            <div class="stat-card">
                <div class="stat-card-header">
                    <h3>Community Members</h3>
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value">12,456</div>
                <p style="color: var(--accent-gray); margin-top: 0.5rem;">And growing</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="section">
    <div class="container">
        <div class="card" style="text-align: center; padding: 3rem;">
            <h2 style="margin-bottom: 1rem;">Ready to Get Started?</h2>
            <p style="color: var(--accent-gray); margin-bottom: 2rem; font-size: 1.1rem;">
                Join thousands of patients and researchers working together to advance medical science.
            </p>
            <div class="cta-buttons">
                <a href="patient-onboarding.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Register as Patient
                </a>
                <a href="researcher-onboarding.php" class="btn btn-secondary" style="border: 2px solid var(--primary-black); color: var(--primary-black);">
                    <i class="fas fa-microscope"></i> Register as Researcher
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>