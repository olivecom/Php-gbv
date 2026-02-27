<?php 
$pageTitle = "Report Incident";
include '../includes/header.php'; 
?>

<div class="container">
    <div class="card slide-up">
        <h2 data-i18n="form_title">Incident Report Form</h2>
        <form id="reportForm" enctype="multipart/form-data">
            
            <div class="form-group">
                <label data-i18n="lbl_type" data-tts="Incident Type. Please select the category of the incident.">Incident Type</label>
                <select name="incident_type" required>
                    <option value="Physical Violence">Physical Violence</option>
                    <option value="Sexual Violence">Sexual Violence</option>
                    <option value="Emotional Abuse">Emotional Abuse</option>
                    <option value="Economic Abuse">Economic Abuse</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="form-group">
                <label data-i18n="lbl_desc" data-tts="Description. Please use the box below or click the microphone to describe what happened.">Description</label>
                <div style="position: relative;">
                    <textarea name="description" id="desc-textarea" rows="5" required></textarea>
                    <button type="button" class="voice-btn" data-target="desc-textarea" title="Record Voice">🎤</button>
                </div>
            </div>

            <div class="form-group">
                <label data-i18n="lbl_loc" data-tts="Location. Please enter where this happened or use the GPS button below.">📍 Location</label>
                <div style="position: relative; display: flex; gap: 5px;">
                    <input type="text" name="location" id="locationInput" placeholder="Enter location name" data-i18n="placeholder_loc" required style="flex: 1;">
                    <button type="button" class="voice-btn" data-target="locationInput" title="Record Voice" style="width: 45px; flex-shrink: 0;">🎤</button>
                </div>
                <button type="button" id="btn-gps" class="btn btn-secondary" style="margin-top: 10px; font-size: 0.8rem; padding: 0.5rem 1rem;" data-i18n="btn_gps">🛰️ Use My GPS Location</button>
                <input type="hidden" name="gps_lat" id="gps_lat">
                <input type="hidden" name="gps_long" id="gps_long">
                <span id="gps-status" style="font-size: 0.8rem; margin-left: 10px;"></span>
            </div>

            <div class="form-group">
                <label data-i18n="lbl_date">📅 Date & Time</label>
                <input type="datetime-local" name="incident_date" required>
            </div>

            <div class="form-group">
                <label data-i18n="lbl_attach" data-tts="Attachments. You can upload images, audio files, or documents here.">📎 Attachments (Image, Audio, PDF)</label>
                <input type="file" name="attachments[]" multiple accept="image/*,audio/*,.pdf">
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_anonymous" id="anonCheck" style="width: auto;">
                    <span data-i18n="lbl_anon">Report Anonymously</span>
                </label>
            </div>

            <div class="form-group" id="contactGroup">
                <label data-i18n="lbl_contact">📞 Survivor Contact Info (Optional)</label>
                <input type="text" name="survivor_contact" placeholder="Phone number or email" data-i18n="placeholder_contact">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;" data-i18n="btn_submit">Submit Report</button>
        </form>

        <div id="successMessage" class="success-card" style="display: none; text-align: center; padding: 2rem 1rem;">
            <div style="font-size: 4rem; margin-bottom: 1rem;">✅</div>
            <h2 data-i18n="track_success_title">Report Submitted!</h2>
            <p data-i18n="track_success_desc">Your report has been securely received. Please save the following code to track its progress:</p>
            
            <div id="displayTrackingCode" style="font-size: 2.5rem; font-weight: 800; color: var(--primary); background: #f0f7ff; padding: 1rem; border-radius: 12px; margin: 1.5rem 0; border: 2px dashed var(--primary); letter-spacing: 5px;">
                ------
            </div>

            <p style="font-size: 0.9rem; color: #666;" data-i18n="track_success_note">* For your safety, we do not store your name. This code is the ONLY way to check your status.</p>
            
            <div style="margin-top: 2rem; display: flex; gap: 10px; justify-content: center;">
                <a href="track_report.php" class="btn btn-primary" data-i18n="track_case">Track Now</a>
                <a href="index.php" class="btn btn-secondary" data-i18n="home">Back to Home</a>
            </div>
        </div>
    </div>
</div>


<script>
    // GPS Logic with Reverse Geocoding
    document.getElementById('btn-gps').addEventListener('click', () => {
        const status = document.getElementById('gps-status');
        const locationInput = document.getElementById('locationInput');
        
        if(!navigator.geolocation) {
            status.textContent = typeof t === 'function' ? t('gps_unsupported') : "GPS not supported";
        } else {
            status.textContent = typeof t === 'function' ? t('gps_locating') : "Locating coordinates...";
            
            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude;
                const lon = position.coords.longitude;
                
                // Set hidden fields
                document.getElementById('gps_lat').value = lat;
                document.getElementById('gps_long').value = lon;
                
                status.textContent = typeof t === 'function' ? t('gps_addressing') : "Fetching address...";
                
                // Reverse Geocoding using Nominatim (OpenStreetMap)
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`, {
                    headers: {
                        'Accept-Language': 'en'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data && data.display_name) {
                        locationInput.value = data.display_name;
                        status.textContent = typeof t === 'function' ? t('gps_success') : "Location found!";
                        // Trigger input event for any listeners
                        locationInput.dispatchEvent(new Event('input', { bubbles: true }));
                    } else {
                        status.textContent = "Coordinate locked, but address not found.";
                    }
                })
                .catch(err => {
                    console.error("Geocoding error:", err);
                    status.textContent = "Coordinate locked. Address lookup failed.";
                });

            }, () => {
                status.textContent = typeof t === 'function' ? t('gps_error') : "Unable to retrieve location";
            });
        }
    });

    // Toggle Anonymous
    document.getElementById('anonCheck').addEventListener('change', function() {
        const contactGroup = document.getElementById('contactGroup');
        contactGroup.style.display = this.checked ? 'none' : 'block';
    });
</script>
<script src="js/voice-logic.js"></script>
<script src="js/tts-logic.js"></script>
<style>
    .voice-btn {
        position: absolute;
        right: 10px;
        top: 10px;
        background: #f8f9fa;
        border: 1px solid #ddd;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: all 0.3s;
        z-index: 5;
    }
    .voice-btn:hover { background: #e2e6ea; border-color: #adb5bd; }
    .voice-btn.recording {
        background: #dc3545;
        color: white;
        animation: pulse 1.5s infinite;
        border-color: #bd2130;
    }
    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4); }
        70% { transform: scale(1.1); box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    #locationInput { padding-right: 50px; }
    #desc-textarea { padding-right: 50px; width: 100%; border: 1px solid #ddd; border-radius: 4px; padding: 0.75rem; box-sizing: border-box; }
</style>
<?php include '../includes/footer.php'; ?>
