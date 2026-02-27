(function () {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

    if (!SpeechRecognition) {
        console.warn("Speech Recognition not supported in this browser.");
        document.querySelectorAll('.voice-btn').forEach(btn => btn.style.display = 'none');
        return;
    }

    const recognition = new SpeechRecognition();
    recognition.continuous = false;
    recognition.interimResults = false;
    recognition.lang = 'en-US'; // Default, but can be updated based on user preference

    let activeTarget = null;
    let activeButton = null;

    recognition.onstart = function () {
        if (activeButton) {
            activeButton.classList.add('recording');
        }
    };

    recognition.onresult = function (event) {
        const transcript = event.results[0][0].transcript;
        if (activeTarget) {
            const currentVal = activeTarget.value;
            activeTarget.value = currentVal ? currentVal + " " + transcript : transcript;
            // Trigger input event to update any listeners (like translation/offline storage)
            activeTarget.dispatchEvent(new Event('input', { bubbles: true }));
        }
    };

    recognition.onerror = function (event) {
        console.error("Speech recognition error", event.error);
        stopRecording();
    };

    recognition.onend = function () {
        stopRecording();
    };

    function stopRecording() {
        if (activeButton) {
            activeButton.classList.remove('recording');
        }
        activeTarget = null;
        activeButton = null;
    }

    document.querySelectorAll('.voice-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            if (activeButton === this) {
                recognition.stop();
            } else {
                if (activeButton) recognition.stop();

                const targetId = this.getAttribute('data-target');
                activeTarget = document.getElementById(targetId);
                activeButton = this;

                try {
                    recognition.start();
                } catch (e) {
                    console.error("Restarting recognition", e);
                }
            }
        });
    });
})();
