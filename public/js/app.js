// public/js/app.js

// 1. Register Service Worker
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('serviceWorker.js')
            .then(reg => console.log('SW Registered!', reg))
            .catch(err => console.log('SW Registration Failed', err));
    });
}

// 2. Offline Status Indicator
function updateOnlineStatus() {
    const indicator = document.getElementById('offline-indicator');
    if (indicator) {
        if (!navigator.onLine) {
            indicator.style.display = 'block';
        } else {
            indicator.style.display = 'none';
            syncReports(); // Try syncing when back online
        }
    }
}
window.addEventListener('online', updateOnlineStatus);
window.addEventListener('offline', updateOnlineStatus);
document.addEventListener('DOMContentLoaded', updateOnlineStatus);


// 3. IndexedDB Logic (gbv_reports_db)
const dbName = "gbv_db";
const storeName = "offline_reports";

function openDB() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(dbName, 1);
        request.onupgradeneeded = (event) => {
            const db = event.target.result;
            if (!db.objectStoreNames.contains(storeName)) {
                db.createObjectStore(storeName, { autoIncrement: true });
            }
        };
        request.onsuccess = (event) => resolve(event.target.result);
        request.onerror = (event) => reject(event.target.error);
    });
}

async function saveToIndexedDB(data) {
    const db = await openDB();
    const tx = db.transaction(storeName, "readwrite");
    const store = tx.objectStore(storeName);
    store.add(data);
    return tx.complete;
}

// 4. Form Handling
const reportForm = document.getElementById('reportForm');
if (reportForm) {
    reportForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = reportForm.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = typeof t === 'function' ? t('msg_processing') : 'Processing...';

        const formData = new FormData(reportForm);

        // Convert FormData to plain object for potential IDB storage
        // Note: Files are stored as Blob/File objects which IDB supports
        const reportData = {};
        for (let [key, value] of formData.entries()) {
            if (reportData[key]) {
                if (!Array.isArray(reportData[key])) {
                    reportData[key] = [reportData[key]];
                }
                reportData[key].push(value);
            } else {
                reportData[key] = value;
            }
        }

        if (navigator.onLine) {
            try {
                const response = await fetch('submit_report.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.status === 'success') {
                    // Hide form and show success card
                    reportForm.style.display = 'none';
                    const successCard = document.getElementById('successMessage');
                    const codeDisplay = document.getElementById('displayTrackingCode');

                    if (successCard && codeDisplay) {
                        codeDisplay.textContent = result.tracking_code;
                        successCard.style.display = 'block';
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    } else {
                        // Fallback to alert if UI elements missing
                        alert((typeof t === 'function' ? t('msg_success_code') : 'Report Submitted! Your Tracking Code is: ') + result.tracking_code);
                    }
                    reportForm.reset();
                } else {
                    throw new Error(result.message);
                }
            } catch (err) {
                console.log("Online submit failed, saving offline:", err);
                await saveToIndexedDB(reportData);
                alert(typeof t === 'function' ? t('msg_sync_error') : 'Connection lost. Report saved offline and will auto-submit when online.');
                reportForm.reset();
            }
        } else {
            await saveToIndexedDB(reportData);
            alert(typeof t === 'function' ? t('msg_offline_saved') : 'You are offline. Report saved and will be sent automatically when you reconnect.');
            reportForm.reset();
        }

        submitBtn.disabled = false;
        submitBtn.textContent = typeof t === 'function' ? t('btn_submit') : 'Submit Report';
    });
}

// 5. Sync Logic
async function syncReports() {
    const db = await openDB();
    const tx = db.transaction(storeName, "readonly");
    const store = tx.objectStore(storeName);
    const getAll = store.getAll();
    const getAllKeys = store.getAllKeys();

    getAll.onsuccess = async () => {
        const reports = getAll.result;
        const keys = getAllKeys.result;

        if (reports.length === 0) return;

        console.log(`Syncing ${reports.length} reports...`);

        for (let i = 0; i < reports.length; i++) {
            const report = reports[i];
            const key = keys[i];

            // Reconstruct FormData
            const formData = new FormData();
            for (const field in report) {
                // Handle files (arrays of Files in some logic, but simple key-value usually)
                // If we implemented 'attachments[]', our simple parser above might have kept only the last one or strict array
                // For simplicity in this demo, we assume the structure fits.
                // In production, robust FormData serialization is needed.
                if (report[field] instanceof FileList || Array.isArray(report[field])) {
                    // If it was file input multiple, it might be an array of files? 
                    // Our simple loop above: reportData[key] = value.
                    // On multiple files with same name, we did check and make array.
                    if (Array.isArray(report[field])) {
                        report[field].forEach(f => formData.append(field, f));
                    } else {
                        formData.append(field, report[field]);
                    }
                } else {
                    formData.append(field, report[field]);
                }
            }

            try {
                const res = await fetch('submit_report.php', {
                    method: 'POST',
                    body: formData
                });
                if (res.ok) {
                    // Delete from IDB on success
                    const delTx = db.transaction(storeName, "readwrite");
                    delTx.objectStore(storeName).delete(key);
                }
            } catch (err) {
                console.error("Sync failed for report", key, err);
            }
        }
    };
}
