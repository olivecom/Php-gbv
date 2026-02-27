<?php 
$pageTitle = "Home";
include '../includes/header.php'; 
?>


<div class="hero fade-in">
    <h1 data-i18n="hero_title">Speak Up against GBV</h1>
    <p data-i18n="hero_desc">Secure, anonymous, and easy reporting for gender-based violence in Sierra Leone. Your safety is our priority.</p>
    <div style="display: flex; gap: 1rem; justify-content: center;">
        <a href="report.php" class="btn btn-primary" data-i18n="btn_report">Report an Incident</a>
        <a href="emergency.php" class="btn btn-secondary" data-i18n="btn_emergency">I Need Help Now</a>
    </div>
</div>

<div class="container" style="margin-top: 4rem;">
    <h2 style="text-align: center; margin-bottom: 3rem;" data-i18n="section_explore">Explore Our Platform</h2>
    
    <div class="grid">
        <!-- Report Card -->
        <div class="card slide-up">
            <div style="font-size: 2rem; margin-bottom: 1rem;">📝</div>
            <h3 data-i18n="home_card_report">Submit Report</h3>
            <p data-i18n="home_card_report_desc">Secure and anonymous reporting of incidents.</p>
            <a href="report.php" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;" data-i18n="btn_learn_more">Learn More</a>
        </div>

        <!-- Emergency Card -->
        <div class="card slide-up" style="animation-delay: 0.1s;">
            <div style="font-size: 2rem; margin-bottom: 1rem;">🚨</div>
            <h3 data-i18n="home_card_emergency">Emergency Help</h3>
            <p data-i18n="home_card_emergency_desc">Immediate hotlines and survival safety plans.</p>
            <a href="emergency.php" class="btn btn-secondary" style="margin-top: 1rem; display: inline-block;" data-i18n="btn_learn_more">Learn More</a>
        </div>

        <!-- About Card -->
        <div class="card slide-up" style="animation-delay: 0.2s;">
            <div style="font-size: 2rem; margin-bottom: 1rem;">📖</div>
            <h3 data-i18n="home_card_about">Learn about GBV</h3>
            <p data-i18n="home_card_about_desc">Understand what GBV is and its different forms.</p>
            <a href="about_gbv.php" class="btn" style="margin-top: 1rem; display: inline-block; background: #eee;" data-i18n="btn_learn_more">Learn More</a>
        </div>

        <!-- Services Card -->
        <div class="card slide-up" style="animation-delay: 0.3s;">
            <div style="font-size: 2rem; margin-bottom: 1rem;">🏥</div>
            <h3 data-i18n="home_card_services">Our Services</h3>
            <p data-i18n="home_card_services_desc">Medical, legal, and counseling support details.</p>
            <a href="support_services.php" class="btn" style="margin-top: 1rem; display: inline-block; background: #eee;" data-i18n="btn_learn_more">Learn More</a>
        </div>

        <!-- Legal Card -->
        <div class="card slide-up" style="animation-delay: 0.4s;">
            <div style="font-size: 2rem; margin-bottom: 1rem;">⚖️</div>
            <h3 data-i18n="home_card_legal">Legal Rights</h3>
            <p data-i18n="home_card_legal_desc">Protective laws and your rights as a survivor.</p>
            <a href="legal_info.php" class="btn" style="margin-top: 1rem; display: inline-block; background: #eee;" data-i18n="btn_learn_more">Learn More</a>
        </div>

        <!-- Contact/Resources Card -->
        <div class="card slide-up" style="animation-delay: 0.5s;">
            <div style="font-size: 2rem; margin-bottom: 1rem;">📞</div>
            <h3 data-i18n="home_card_contact">Contact & Resources</h3>
            <p data-i18n="home_card_contact_desc">Get in touch or download support materials.</p>
            <a href="contact.php" class="btn" style="margin-top: 1rem; display: inline-block; background: #eee;" data-i18n="btn_learn_more">Learn More</a>
        </div>
    </div>

    <!-- Original Feature Highlights -->
    <div style="margin-top: 6rem; border-top: 1px solid #eee; padding-top: 4rem;">
        <div class="grid">
            <div class="card scale-in" style="background: rgba(108, 99, 255, 0.03); border: none;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🛡️</div>
                <h2 data-i18n="card_secure">Secure & Private</h2>
                <p data-i18n="card_secure_desc">Every report is encrypted and handled with the highest level of confidentiality. You can choose to remain fully anonymous.</p>
            </div>
            
            <div class="card scale-in" style="animation-delay: 0.2s; background: rgba(108, 99, 255, 0.03); border: none;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">📶</div>
                <h2 data-i18n="card_offline">Offline Ready</h2>
                <p data-i18n="card_offline_desc">No internet? No problem. Our platform saves your report locally and synchronizes automatically whenever you're back online.</p>
            </div>

            <div class="card scale-in" style="animation-delay: 0.4s; background: rgba(108, 99, 255, 0.03); border: none;">
                <div style="font-size: 2.5rem; margin-bottom: 1rem;">🤝</div>
                <h2 data-i18n="card_support">Professional Support</h2>
                <p data-i18n="card_support_desc">Access a network of medical, legal, and counseling professionals dedicated to supporting survivors across Sierra Leone.</p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
</body>
</html>
