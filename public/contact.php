<?php
$pageTitle = "Contact Us";
include '../includes/header.php';
?>

<div class="container">
    <div class="card slide-up">
        <h1 data-i18n="contact_title">Contact Us</h1>
        <p data-i18n="contact_desc">For general inquiries or to learn more about our work, please get in touch. <strong>If you are in immediate danger, please use the <a href="emergency.php" data-i18n="emergency">Emergency Page</a> instead.</strong></p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        
        <div class="card slide-up" style="margin: 0;">
            <h2 data-i18n="form_msg_title">Send us a Message</h2>
            <form action="#" method="POST">
                <div class="form-group">
                    <label data-i18n="lbl_name">Your Name</label>
                    <input type="text" name="name" placeholder="Optional for your safety" data-i18n="placeholder_name">
                </div>
                <div class="form-group">
                    <label data-i18n="lbl_contact_info">Email or Phone</label>
                    <input type="text" name="contact" required>
                </div>
                <div class="form-group">
                    <label data-i18n="lbl_message">Message</label>
                    <textarea name="message" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn" data-i18n="btn_send">Send Inquiry</button>
            </form>
            <p style="font-size: 0.8rem; color: #666; margin-top: 1rem;">Note: This form is for non-emergencies. We will respond within 24-48 hours. Your data is protected under our Privacy Policy.</p>
        </div>

        <div class="card slide-up" style="margin: 0;">
            <h2 data-i18n="office_title">Our Office</h2>
            <p><strong>GBV Support Secretariat</strong></p>
            <p>Tower Hill, Freetown</p>
            <p>Sierra Leone</p>
            
            <h3 style="margin-top: 2rem;">Help Line Support</h3>
            <p>Email: group2dissertation@gmail.com</p>
            <p>WhatsApp: <a href="https://wa.me/23278733386" target="_blank" style="color: #25D366; font-weight: bold; text-decoration: none;">078733386</a></p>
        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>
