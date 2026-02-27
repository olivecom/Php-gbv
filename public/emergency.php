<?php
$pageTitle = "Get Help / Emergency";
include '../includes/header.php';
?>

<div class="container">
    <div class="card slide-up" style="border-left: 10px solid #ff4757;">
        <h1 style="color: #ff4757;" data-i18n="emergency_title" data-tts="Get Help Now. Ɛmɛjɛnsi.">Get Help Now / Ɛmɛjɛnsi</h1>
        <p style="font-size: 1.2rem; font-weight: 500;" data-i18n="emergency_desc" data-tts="If you are in danger right now, find a safe place immediately.">If you are in danger right now, find a safe place immediately.</p>
        
        <div style="background: rgba(255, 71, 87, 0.05); padding: 30px; border-radius: var(--radius-md); margin: 30px 0; border: 1px solid rgba(255, 71, 87, 0.1);">
            <h2 style="margin-top: 0; color: var(--dark); text-align: center; margin-bottom: 2rem;" data-i18n="hotlines_title">24/7 National Hotlines</h2>
            <div class="grid">
                <div class="card" style="margin: 0; text-align: center; border-top: 5px solid #ff4757;" data-tts="Rainbo Initiative. Call 116. Free from any network.">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">📞</div>
                    <h3 style="margin-bottom: 0.5rem;" data-i18n="rainbo_title">Rainbo Initiative</h3>
                    <p style="font-size: 2.5rem; font-weight: 800; color: #ff4757; margin: 0.5rem 0;">116</p>
                    <p style="font-size: 0.9rem; color: var(--text-light);" data-i18n="rainbo_desc">Free call from any network</p>
                </div>
                <div class="card" style="margin: 0; text-align: center; border-top: 5px solid #007bff;" data-tts="Police Family Support Unit. Call 9 0 0.">
                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🚓</div>
                    <h3 style="margin-bottom: 0.5rem;" data-i18n="police_title">Police (FSU)</h3>
                    <p style="font-size: 2.5rem; font-weight: 800; color: #007bff; margin: 0.5rem 0;">900</p>
                    <p style="font-size: 0.9rem; color: var(--text-light);" data-i18n="police_desc">Family Support Unit</p>
                </div>
            </div>
        </div>

        <h2 data-i18n="contacts_title">Emergency Contact Numbers</h2>
        <ul>
            <li><strong>WhatsApp Support:</strong> <a href="https://wa.me/23278733386" target="_blank">078733386</a></li>
            <li><strong>Mental Health Coalition Sierra Leone:</strong> +232 78 522 787</li>
            <li><strong>L.A.W.Y.E.R.S:</strong> +232 79 162 527</li>
            <li><strong>National GBV Dashboard:</strong> 116</li>
        </ul>
    </div>

    <div class="card slide-up">
        <h2 data-i18n="safety_plan_title">Safety Planning Guidance</h2>
        <p data-i18n="safety_plan_desc">A safety plan is a personalized, practical plan that includes ways to remain safe while in a relationship, or while you are leaving.</p>
        
        <h3 data-i18n="step1_title">1. What to do NOW</h3>
        <ul>
            <li data-i18n="step1_desc1">Identify the safest room in the house (with exits and no weapons).</li>
            <li data-i18n="step1_desc2">Keep a charged phone with you at all times.</li>
            <li data-i18n="step1_desc3">Tell someone you trust about what is happening.</li>
        </ul>

        <h3 data-i18n="step2_title">2. Quick Exit Advice</h3>
        <p data-i18n="step2_desc">If you have to leave quickly, try to have these ready or memorized:</p>
        <ul>
            <li data-i18n="step2_desc1">A safe place to go (friend, family, or shelter).</li>
            <li data-i18n="step2_desc2">Emergency cash hidden in a safe place.</li>
            <li data-i18n="step2_desc3">Important documents (ID, birth certificates) or photos of them on your phone.</li>
        </ul>

        <div style="text-align: center; margin-top: 3rem;">
            <a href="report.php" class="btn" data-i18n="btn_secure_report">File a Secure Report</a>
        </div>
    </div>
</div>


<script src="js/tts-logic.js"></script>
<?php include '../includes/footer.php'; ?>
