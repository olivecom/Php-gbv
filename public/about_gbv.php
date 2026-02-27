<?php
$pageTitle = "About GBV";
include '../includes/header.php';
?>

<div class="container">
    <div class="hero fade-in">
        <h1 data-i18n="about_title">Understanding GBV</h1>
        <p data-i18n="about_desc">Gender-based violence (GBV) is a violation of fundamental human rights. It is rooted in gender inequality and power imbalances.</p>
    </div>

    <div class="grid">
        <div class="card scale-in">
            <h3 data-i18n="type_physical">Physical</h3>
            <p data-i18n="type_physical_desc">Hitting, slapping, choking, or any physical force.</p>
        </div>
        <div class="card scale-in" style="animation-delay: 0.1s;">
            <h3 data-i18n="type_sexual">Sexual</h3>
            <p data-i18n="type_sexual_desc">Non-consensual sexual acts or harassment.</p>
        </div>
        <div class="card scale-in" style="animation-delay: 0.2s;">
            <h3 data-i18n="type_emotional">Emotional</h3>
            <p data-i18n="type_emotional_desc">Insults, threats, or constant criticism.</p>
        </div>
        <div class="card scale-in" style="animation-delay: 0.3s;">
            <h3 data-i18n="type_economic">Economic</h3>
            <p data-i18n="type_economic_desc">Controlling money or preventing work.</p>
        </div>
    </div>

    <div class="card slide-up">
        <h2 data-i18n="signs_title">Signs and Warning Indicators</h2>
        <ul>
            <li>Your partner is excessively jealous or possessive.</li>
            <li>You feel like you are "walking on eggshells" to avoid an argument.</li>
            <li>Your partner controls where you go and who you talk to.</li>
            <li>Unexplained bruises or injuries.</li>
            <li>Sudden changes in personality or withdrawal from social activities.</li>
        </ul>
    </div>

    <div class="card slide-up" style="background: var(--dark); color: white;">
        <h2 data-i18n="myths_title">Myths vs Facts</h2>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <th style="padding: 10px; border-bottom: 1px solid #444; width: 50%;" data-i18n="th_myth">Myth</th>
                <th style="padding: 10px; border-bottom: 1px solid #444;" data-i18n="th_fact">Fact</th>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #444;" data-i18n="myth1">Violence only happens in poor families.</td>
                <td style="padding: 10px; border-bottom: 1px solid #444;" data-i18n="fact1">GBV happens across all economic, social, and cultural backgrounds.</td>
            </tr>
            <tr>
                <td style="padding: 10px; border-bottom: 1px solid #444;" data-i18n="myth2">It's the survivor's fault for staying.</td>
                <td style="padding: 10px; border-bottom: 1px solid #444;" data-i18n="fact2">Leaving is often the most dangerous time for a survivor. Barriers like fear, finances, and children make it hard.</td>
            </tr>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
