let timeLeft = 60;  // 1 minute per question (change for different time)
let videoStream;
let timerInterval;  // For clearing old timers

function startTimer() {
    // Clear any existing timer
    if (timerInterval) clearInterval(timerInterval);
    
    // Reset time for new question
    timeLeft = 60;
    
    timerInterval = setInterval(() => {
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            // Auto-save and move next (or submit if last)
            const form = document.getElementById('examForm');
            const directionInput = document.getElementById('directionInput');
            const selectedInput = document.getElementById('selectedAnswer');
            
            // Set direction based on current question (you'd need to pass total/current via PHP/JS var)
            const totalQuestions = totalQuestions;  // Assumes set in global scope from exam.php
            const currentQ = currentQ;  // Assumes set in global scope from exam.php
            if (currentQ < totalQuestions - 1) {
                directionInput.value = 'next';
                alert('Time up! Moving to next question.');
            } else {
                directionInput.value = 'submit';
                if (!confirm('Time up! Submitting exam now.')) return;  // Optional confirm for submit
                alert('Time up! Exam submitted.');
            }
            
            // Ensure answer is set if selected (but JS already handles this)
            form.submit();
            return;
        }
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        const timeStr = `${minutes}:${seconds.toString().padStart(2, '0')}`;
        document.getElementById('timer').innerText = `Time Left for this Question: ${timeStr}`;
        
        // Warning: Flash red below 10s
        const timerEl = document.getElementById('timer');
        if (timeLeft <= 10) {
            timerEl.style.color = 'red';
            timerEl.style.fontWeight = 'bold';
        } else {
            timerEl.style.color = '#e74c3c';
            timerEl.style.fontWeight = 'normal';
        }
        
        timeLeft--;
    }, 1000);
}

async function startWebcam() {
    try {
        videoStream = await navigator.mediaDevices.getUserMedia({ video: true });
        document.getElementById('webcam').srcObject = videoStream;
        logProctorEvent('webcam_start', 'Webcam activated');
    } catch (err) {
        console.error("Webcam access denied or error:", err);
        logProctorEvent('webcam_error', 'Webcam access denied: ' + err.message);
    }
}

function takeSnapshot() {
    const video = document.getElementById('webcam');
    if (!video.videoWidth) return;
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    const imageData = canvas.toDataURL('image/png');
    logProctorEvent('snapshot', 'Periodic snapshot', imageData);
}

function logProctorEvent(eventType, details = '', image = '') {
    const formData = new FormData();
    formData.append('event_type', eventType);
    formData.append('details', details);
    if (image) formData.append('image', image);

    fetch('index.php?action=log_proctor', {
        method: 'POST',
        body: formData
    }).then(response => response.json())
      .then(data => console.log('Proctor log:', data))
      .catch(err => console.error('Proctor log error:', err));
}

document.addEventListener('visibilitychange', () => {
    if (document.hidden) {
        logProctorEvent('tab_switch', 'User switched tabs or minimized window');
        alert('Warning: Tab switch detected. This may be considered cheating.');
    }
});

document.addEventListener('fullscreenchange', () => {
    if (!document.fullscreenElement) {
        logProctorEvent('fullscreen_exit', 'User exited fullscreen');
        alert('Please stay in fullscreen mode during the exam.');
        document.documentElement.requestFullscreen().catch(() => {});
    }
});

// Anti-cheating measures
document.addEventListener('contextmenu', e => e.preventDefault());
document.addEventListener('selectstart', e => e.preventDefault());
['copy', 'cut', 'paste'].forEach(event => {
    document.addEventListener(event, e => e.preventDefault());
});
document.addEventListener('keydown', e => {
    if (e.ctrlKey && (e.key === 'c' || e.key === 'v' || e.key === 'x' || e.key === 'a' || e.key === 'u' || e.key === 's')) {
        e.preventDefault();
    }
    if (e.key === 'F12') e.preventDefault();
});

window.onload = () => {
    startTimer();  // Start/reset timer on load (per question)
    startWebcam();
    setInterval(takeSnapshot, 30000); // Snapshot every 30 seconds
    document.documentElement.requestFullscreen().catch(err => {
        console.error('Fullscreen request failed:', err);
        logProctorEvent('fullscreen_error', 'Fullscreen request failed: ' + err.message);
    });
};

window.onbeforeunload = () => {
    if (videoStream) {
        videoStream.getTracks().forEach(track => track.stop());
    }
    logProctorEvent('page_unload', 'User left the exam page');
};