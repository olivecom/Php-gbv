/**
 * TTS Logic for GBV Platform
 * Uses Web Speech API speechSynthesis
 */
const TTS = {
    speaking: false,

    speak: function (text, lang = 'en-US') {
        if (this.speaking) {
            window.speechSynthesis.cancel();
            this.speaking = false;
            return;
        }

        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = lang;
        utterance.rate = 0.9; // Slightly slower for clarity

        utterance.onstart = () => { this.speaking = true; };
        utterance.onend = () => { this.speaking = false; };

        window.speechSynthesis.speak(utterance);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    // Look for all elements with data-tts and add a speaker icon
    const ttsElements = document.querySelectorAll('[data-tts]');

    ttsElements.forEach(el => {
        const btn = document.createElement('button');
        btn.innerHTML = '🔊';
        btn.type = 'button';
        btn.className = 'tts-btn';
        btn.title = 'Listen to this';
        btn.style.marginLeft = '10px';
        btn.style.background = 'none';
        btn.style.border = 'none';
        btn.style.cursor = 'pointer';
        btn.style.fontSize = '1.2rem';

        btn.onclick = (e) => {
            e.preventDefault();
            const textToSpeak = el.getAttribute('data-tts') || el.innerText;
            TTS.speak(textToSpeak);

            // Visual feedback
            btn.style.transform = 'scale(1.2)';
            setTimeout(() => { btn.style.transform = 'scale(1)'; }, 200);
        };

        // Append icon after the element or label
        if (el.tagName === 'LABEL') {
            el.appendChild(btn);
        } else {
            el.parentNode.insertBefore(btn, el.nextSibling);
        }
    });
});
